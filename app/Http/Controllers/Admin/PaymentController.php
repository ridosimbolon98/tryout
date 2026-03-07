<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController
{
    public function index()
    {
        $payments = Payment::with(['user', 'package'])->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran tidak dapat disetujui');
        }

        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        $payment->user->userPackages()->updateOrCreate(
            ['package_id' => $payment->package_id],
            [
                'payment_id' => $payment->id,
                'purchased_at' => now(),
                'expires_at' => now()->addDays($payment->package->duration_days),
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Pembayaran berhasil disetujui');
    }

    public function reject(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'failed',
        ]);

        return back()->with('success', 'Pembayaran ditolak');
    }
}
