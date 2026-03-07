@extends('layouts.app')

@section('title', 'Pembayaran Pending')

@section('content')
  <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-yellow-50 to-orange-50 p-4">
    <div class="w-full max-w-md">
      <!-- Pending Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-lg">
        <!-- Pending Header -->
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-8 text-center">
          <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-white">
            <svg class="h-8 w-8 animate-spin text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">Pembayaran Pending</h1>
          <p class="mt-2 text-sm text-yellow-100">Transaksi sedang diproses</p>
        </div>

        <!-- Content -->
        <div class="px-6 py-8">
          <div class="mb-6 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
            <p class="mb-2 text-sm font-semibold text-yellow-900">⏳ Menunggu Konfirmasi</p>
            <p class="text-sm text-yellow-900">
              Pembayaran Anda sedang diproses. Ini biasanya hanya membutuhkan waktu beberapa saat. Anda akan menerima
              notifikasi ketika pembayaran berhasil.
            </p>
          </div>

          <div class="space-y-3">
            <a href="{{ route('dashboard') }}"
              class="block w-full rounded-lg bg-yellow-600 px-4 py-3 text-center font-semibold text-white transition hover:bg-yellow-700">
              Kembali ke Dashboard
            </a>
            <a href="{{ route('cart.index') }}"
              class="block w-full rounded-lg bg-gray-200 px-4 py-3 text-center font-semibold text-gray-900 transition hover:bg-gray-300">
              Lihat Keranjang
            </a>
          </div>

          <!-- Info -->
          <div class="mt-6 border-t border-gray-200 pt-6">
            <div class="rounded border border-blue-200 bg-blue-50 p-3">
              <p class="text-xs text-blue-900">
                <span class="mb-1 block font-semibold">💡 Tips:</span>
                Jangan ditutup hingga proses pembayaran selesai. Anda akan diarahkan secara otomatis ketika pembayaran
                berhasil.
              </p>
            </div>
          </div>

          <!-- Support -->
          <div class="mt-4 border-t border-gray-200 pt-4">
            <p class="text-center text-xs text-gray-600">
              Butuh bantuan? <a href="#" class="font-semibold text-blue-600 hover:text-blue-800">Hubungi Support</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Auto refresh setiap 5 detik -->
  <script>
    setTimeout(function() {
      location.reload();
    }, 5000);
  </script>
@endsection
