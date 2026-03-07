@extends('layouts.app')

@section('title', 'Pembayaran Gagal')

@section('content')
  <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-red-50 to-orange-50 p-4">
    <div class="w-full max-w-md">
      <!-- Error Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-lg">
        <!-- Error Header -->
        <div class="bg-gradient-to-r from-red-500 to-orange-600 px-6 py-8 text-center">
          <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-white">
            <svg class="h-8 w-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                clip-rule="evenodd"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">Pembayaran Gagal</h1>
          <p class="mt-2 text-sm text-red-100">Silakan coba kembali</p>
        </div>

        <!-- Content -->
        <div class="px-6 py-8">
          <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="mb-2 text-sm font-semibold text-red-900">✗ Transaksi Gagal</p>
            <p class="text-sm text-red-900">
              Pembayaran Anda tidak berhasil diproses. Silakan periksa kembali detail pembayaran Anda dan coba kembali.
            </p>
          </div>

          <div class="space-y-3">
            <a href="{{ route('cart.index') }}"
              class="block w-full rounded-lg bg-red-600 px-4 py-3 text-center font-semibold text-white transition hover:bg-red-700">
              Kembali ke Keranjang
            </a>
            <a href="{{ route('packages.index') }}"
              class="block w-full rounded-lg bg-gray-200 px-4 py-3 text-center font-semibold text-gray-900 transition hover:bg-gray-300">
              Lanjut Belanja
            </a>
          </div>

          <!-- Troubleshooting -->
          <div class="mt-6 border-t border-gray-200 pt-6">
            <p class="mb-2 text-xs font-semibold text-gray-600">Kemungkinan Penyebab:</p>
            <ul class="space-y-1 text-xs text-gray-600">
              <li>• Saldo kartu/rekening tidak cukup</li>
              <li>• Kartu/rekening sudah expired</li>
              <li>• Kesalahan memasukkan data</li>
            </ul>
          </div>

          <!-- Support -->
          <div class="mt-4 border-t border-gray-200 pt-4">
            <p class="text-center text-xs text-gray-600">
              Masih ada masalah? <a href="#" class="font-semibold text-blue-600 hover:text-blue-800">Hubungi
                Support</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
