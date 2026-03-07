@extends('layouts.admin')

@section('title', 'Detail Pembayaran - ' . $payment->invoice_number)

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-3xl">
      <!-- Header -->
      <div class="mb-8 flex items-center justify-between">
        <div>
          <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
            ← Kembali ke Daftar Pembayaran
          </a>
          <h1 class="mt-4 text-3xl font-bold text-gray-900">{{ $payment->invoice_number }}</h1>
          <p class="mt-2 text-sm text-gray-600">{{ $payment->created_at->format('d M Y H:i') }}</p>
        </div>
        <span
          class="{{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }} inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold">
          {{ ucfirst($payment->status) }}
        </span>
      </div>

      <!-- Main Content -->
      <div class="grid grid-cols-3 gap-8">
        <!-- Payment Details -->
        <div class="col-span-2 space-y-6">
          <!-- Invoice Card -->
          <div class="rounded-lg bg-white p-8 shadow-md">
            <div class="mb-6 flex items-start justify-between border-b border-gray-200 pb-6">
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Rp{{ number_format($payment->total_amount, 0, ',', '.') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">{{ $payment->package->name }}</p>
              </div>
              <div class="text-right">
                <p class="text-xs uppercase text-gray-600">Invoice</p>
                <p class="text-sm font-bold text-gray-900">{{ $payment->invoice_number }}</p>
              </div>
            </div>

            <!-- Payment Info -->
            <div class="mb-6 grid grid-cols-2 gap-6">
              <!-- Payer Info -->
              <div>
                <p class="mb-3 text-xs font-semibold uppercase text-gray-600">From (Pembayar)</p>
                <p class="text-sm font-bold text-gray-900">{{ $payment->user->name }}</p>
                <p class="text-sm text-gray-600">{{ $payment->user->email }}</p>
                @if ($payment->user->phone)
                  <p class="text-sm text-gray-600">{{ $payment->user->phone }}</p>
                @endif
              </div>

              <!-- Service Info -->
              <div>
                <p class="mb-3 text-xs font-semibold uppercase text-gray-600">Untuk (Service)</p>
                <p class="text-sm font-bold text-gray-900">{{ $payment->package->name }}</p>
                <p class="text-sm text-gray-600">{{ $payment->package->total_questions }} Soal</p>
                <p class="text-sm text-gray-600">{{ $payment->package->time_limit_minutes }} Menit</p>
              </div>
            </div>

            <!-- Items -->
            <div class="mb-6 border-b border-gray-200 pb-6">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-gray-200 text-xs font-semibold uppercase text-gray-600">
                    <th class="py-2 text-left">Deskripsi</th>
                    <th class="py-2 text-right">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="text-sm">
                    <td class="py-3">{{ $payment->package->name }}</td>
                    <td class="text-right font-semibold text-gray-900">
                      Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Total -->
            <div class="flex items-center justify-between">
              <p class="text-sm font-bold text-gray-900">TOTAL</p>
              <p class="text-xl font-bold text-gray-900">Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</p>
            </div>
          </div>

          <!-- Payment Details -->
          <div class="rounded-lg bg-white p-8 shadow-md">
            <h3 class="mb-6 text-lg font-bold text-gray-900">Detail Pembayaran</h3>
            <div class="space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="text-xs uppercase text-gray-600">Metode Pembayaran</p>
                  <p class="mt-1 text-sm font-semibold text-gray-900">
                    @switch($payment->payment_method)
                      @case('bank_transfer')
                        Transfer Bank
                      @break

                      @case('credit_card')
                        Kartu Kredit
                      @break

                      @case('ewallet')
                        E-Wallet
                      @break

                      @default
                        {{ ucfirst($payment->payment_method) }}
                    @endswitch
                  </p>
                </div>
                <div>
                  <p class="text-xs uppercase text-gray-600">Status Pembayaran</p>
                  <p class="mt-1 text-sm font-semibold text-gray-900">
                    <span
                      class="{{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : ($payment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }} inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium">
                      {{ ucfirst($payment->status) }}
                    </span>
                  </p>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="text-xs uppercase text-gray-600">Tanggal Transaksi</p>
                  <p class="mt-1 text-sm font-semibold text-gray-900">{{ $payment->created_at->format('d M Y H:i') }}</p>
                </div>
                @if ($payment->paid_at)
                  <div>
                    <p class="text-xs uppercase text-gray-600">Tanggal Pembayaran</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $payment->paid_at->format('d M Y H:i') }}</p>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="col-span-1">
          <!-- Quick Actions -->
          @if ($payment->status === 'pending')
            <div class="mb-6 rounded-lg bg-white p-6 shadow-md">
              <h3 class="mb-4 text-sm font-bold text-gray-900">Tindakan</h3>
              <div class="space-y-3">
                <form action="{{ route('admin.payments.approve', $payment) }}" method="POST">
                  @csrf
                  <button type="submit"
                    class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                    ✓ Setujui Pembayaran
                  </button>
                </form>
                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST">
                  @csrf
                  <button type="submit"
                    class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                    ✗ Tolak Pembayaran
                  </button>
                </form>
              </div>
            </div>
          @else
            <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-6">
              <p class="text-xs font-semibold uppercase text-blue-900">Info</p>
              <p class="mt-2 text-sm text-blue-900">
                @if ($payment->status === 'completed')
                  Pembayaran sudah disetujui dan paket dapat digunakan.
                @else
                  Pembayaran telah ditolak.
                @endif
              </p>
            </div>
          @endif

          <!-- Status Card -->
          <div class="rounded-lg bg-white p-6 shadow-md">
            <h3 class="mb-4 text-sm font-bold text-gray-900">Status</h3>
            <div class="space-y-4">
              <div>
                <p class="text-xs uppercase text-gray-600">Paket Status</p>
                @if ($payment->userPackage)
                  <p class="mt-1 text-sm font-semibold text-green-600">
                    ✓ Paket Diaktifkan
                  </p>
                  <p class="mt-1 text-xs text-gray-600">
                    Berakhir: {{ $payment->userPackage->expires_at->format('d M Y') }}
                  </p>
                @else
                  <p class="mt-1 text-sm font-semibold text-orange-600">
                    Paket Belum Diaktifkan
                  </p>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
