<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Transaction;

class CartController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        // Setup Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
    }

    public function index()
    {
        $cartItems = auth()->user()->carts()->with('package')->get();
        $total = $cartItems->sum('price');

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function add(Package $package)
    {
        $user = auth()->user();

        // Check if already has this package
        if ($user->hasPackage($package->id)) {
            return back()->with('error', 'Anda sudah membeli paket ini');
        }

        if ((float) $package->price <= 0) {
            $this->activateFreePackage($user, $package);
            Cart::where('user_id', $user->id)->where('package_id', $package->id)->delete();

            return redirect()->route('my-packages')
                ->with('success', 'Paket gratis berhasil ditambahkan ke Paket Saya.');
        }

        // Check if already in cart
        $existing = Cart::where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->first();

        if (!$existing) {
            Cart::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'price' => $package->price,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Paket ditambahkan ke keranjang');
    }

    public function remove(Cart $cartItem)
    {
        $this->authorize('delete', $cartItem);
        $cartItem->delete();

        return back()->with('success', 'Paket dihapus dari keranjang');
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();
        $cartItems = $user->carts()->with('package')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong');
        }

        try {
            $totalAmount = $cartItems->sum('price');

            if ((float) $totalAmount <= 0) {
                DB::transaction(function () use ($user, $cartItems) {
                    foreach ($cartItems as $cartItem) {
                        $this->activateFreePackage($user, $cartItem->package);
                        Cart::where('user_id', $user->id)->where('package_id', $cartItem->package_id)->delete();
                    }
                });

                return redirect()->route('my-packages')->with(
                    'success',
                    'Semua paket gratis berhasil diaktifkan. Anda bisa langsung mulai tryout.'
                );
            }

            $orderId = 'ORD-' . date('YmdHis') . '-' . $user->id . '-' . Str::upper(Str::random(6));

            // Create payment records for each item
            foreach ($cartItems as $cartItem) {
                $invoiceNumber = 'INV-' . date('YmdHis') . '-' . Str::random(4);

                $payment = Payment::create([
                    'user_id' => $user->id,
                    'package_id' => $cartItem->package_id,
                    'invoice_number' => $invoiceNumber,
                    'midtrans_order_id' => $orderId,
                    'total_amount' => $cartItem->price,
                    'payment_method' => $request->payment_method ?? 'bank_transfer',
                    'status' => 'pending',
                    'expired_at' => Carbon::now()->addDays(1),
                ]);
            }

            // Prepare Midtrans transaction
            $midtransItems = [];
            foreach ($cartItems as $cartItem) {
                $midtransItems[] = [
                    'id' => 'PACKAGE-' . $cartItem->package_id,
                    'price' => (int)$cartItem->price,
                    'quantity' => 1,
                    'name' => $cartItem->package->name,
                ];
            }

            $transactionDetails = [
                'order_id' => $orderId,
                'gross_amount' => (int)$totalAmount,
            ];

            $customerDetails = [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ];

            $transactionData = [
                'transaction_details' => $transactionDetails,
                'item_details' => $midtransItems,
                'customer_details' => $customerDetails,
                'callbacks' => [
                    'finish' => route('payment.finish'),
                    'error' => route('payment.error'),
                    'unfinish' => route('payment.unfinish'),
                ],
            ];

            // Create Midtrans transaction and get official redirect URL
            $transaction = Snap::createTransaction($transactionData);
            $snapToken = $transaction->token ?? null;
            $redirectUrl = $transaction->redirect_url ?? null;

            if (!$redirectUrl) {
                throw new \RuntimeException('Redirect URL Midtrans tidak tersedia');
            }

            // Delete cart items
            Cart::whereIn('id', $cartItems->pluck('id'))->delete();

            // Redirect to official Midtrans hosted payment page
            return redirect()->away($redirectUrl)->with('snap_token', $snapToken);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    public function handleCallback(Request $request)
    {
        try {
            $serverKey = config('midtrans.server_key');
            $order_id = $request->order_id;
            $status_code = $request->status_code;
            $gross_amount = $request->gross_amount;

            $signature_key = $request->signature_key;
            $my_signature = hash('sha512', $order_id . $status_code . $gross_amount . $serverKey);

            if ($my_signature == $signature_key) {
                $transaction_status = $request->transaction_status;
                $fraud_status = $request->fraud_status;

                if (
                    $transaction_status == 'settlement' ||
                    ($transaction_status == 'capture' && $fraud_status !== 'challenge')
                ) {
                    $this->markPaymentsCompletedByOrderId($order_id);

                    return response()->json(['status' => 'success']);

                } else if ($transaction_status == 'pending') {
                    // Payment pending
                    return response()->json(['status' => 'pending']);

                } else if ($transaction_status == 'deny' || $transaction_status == 'expire' || $transaction_status == 'cancel' || $transaction_status == 'failure') {
                    $this->markPaymentsFailedByOrderId($order_id);

                    return response()->json(['status' => 'failed']);
                }
            }

            return response()->json(['status' => 'invalid'], 403);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function finishPayment(Request $request)
    {
        $orderId = $request->query('order_id');

        if (!$orderId) {
            return redirect()->route('my-packages')->with(
                'info',
                'Pembayaran sedang diproses. Paket akan aktif otomatis setelah konfirmasi.'
            );
        }

        try {
            $statusResponse = Transaction::status($orderId);
            $transactionStatus = data_get($statusResponse, 'transaction_status');
            $fraudStatus = data_get($statusResponse, 'fraud_status');

            if (
                $transactionStatus === 'settlement' ||
                ($transactionStatus === 'capture' && $fraudStatus !== 'challenge')
            ) {
                $this->markPaymentsCompletedByOrderId($orderId);
                return redirect()->route('my-packages')->with('success', 'Pembayaran berhasil. Paket Anda sudah aktif.');
            }

            if (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
                $this->markPaymentsFailedByOrderId($orderId);
                return redirect()->route('cart.index')->with('error', 'Pembayaran gagal atau dibatalkan.');
            }

            return redirect()->route('my-packages')->with(
                'info',
                'Pembayaran masih pending. Paket akan aktif otomatis setelah settlement.'
            );
        } catch (\Exception $e) {
            return redirect()->route('my-packages')->with(
                'info',
                'Pembayaran sedang diproses. Silakan cek kembali beberapa saat.'
            );
        }
    }

    private function markPaymentsCompletedByOrderId(string $orderId): void
    {
        DB::transaction(function () use ($orderId) {
            $payments = Payment::with(['user', 'package'])
                ->where('midtrans_order_id', $orderId)
                ->get();

            foreach ($payments as $payment) {
                if ($payment->status !== 'completed') {
                    $payment->update([
                        'status' => 'completed',
                        'paid_at' => $payment->paid_at ?? Carbon::now(),
                    ]);
                }

                $payment->user->userPackages()->updateOrCreate(
                    ['package_id' => $payment->package_id],
                    [
                        'payment_id' => $payment->id,
                        'purchased_at' => $payment->paid_at ?? Carbon::now(),
                        'expires_at' => Carbon::now()->addDays($payment->package->duration_days),
                        'is_active' => true,
                    ]
                );
            }
        });
    }

    private function markPaymentsFailedByOrderId(string $orderId): void
    {
        Payment::where('midtrans_order_id', $orderId)
            ->where('status', 'pending')
            ->update(['status' => 'failed']);
    }

    private function activateFreePackage($user, Package $package): void
    {
        DB::transaction(function () use ($user, $package) {
            $payment = Payment::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'invoice_number' => 'INV-FREE-' . date('YmdHis') . '-' . Str::upper(Str::random(6)),
                'midtrans_order_id' => 'FREE-' . date('YmdHis') . '-' . $user->id . '-' . Str::upper(Str::random(4)),
                'total_amount' => 0,
                'payment_method' => 'bank_transfer',
                'status' => 'completed',
                'paid_at' => Carbon::now(),
                'expired_at' => Carbon::now()->addDays(1),
            ]);

            $expiresAt = Carbon::now()->addDays(max(1, (int) $package->duration_days));

            $user->userPackages()->updateOrCreate(
                ['package_id' => $package->id],
                [
                    'payment_id' => $payment->id,
                    'purchased_at' => Carbon::now(),
                    'expires_at' => $expiresAt,
                    'is_active' => true,
                ]
            );
        });
    }
}
