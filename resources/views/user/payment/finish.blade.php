@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
  <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-green-50 to-blue-50 p-4">
    <div class="w-full max-w-md">
      <!-- Success Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-lg">
        <!-- Success Header -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-8 text-center">
          <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-white">
            <svg class="h-8 w-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                clip-rule="evenodd"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-white">Pembayaran Berhasil!</h1>
          <p class="mt-2 text-sm text-green-100">Paket Anda sudah diaktifkan</p>
        </div>

        <!-- Content -->
        <div class="px-6 py-8">
          <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4">
            <p class="text-sm text-green-900">
              <span class="font-semibold">✓</span> Terima kasih telah membeli paket tryout CPNS kami!
            </p>
            <p class="mt-2 text-sm text-green-900">
              Paket sudah dapat digunakan sekarang. Anda bisa langsung memulai ujian atau melihat paket yang sudah dibeli.
            </p>
          </div>

          <div class="space-y-3">
            <a href="{{ route('my-packages') }}"
              class="block w-full rounded-lg bg-green-600 px-4 py-3 text-center font-semibold text-white transition hover:bg-green-700">
              Lihat Paket Saya
            </a>
            <a href="{{ route('packages.index') }}"
              class="block w-full rounded-lg bg-gray-200 px-4 py-3 text-center font-semibold text-gray-900 transition hover:bg-gray-300">
              Belanja Paket Lain
            </a>
          </div>

          <!-- Info -->
          <div class="mt-6 border-t border-gray-200 pt-6">
            <p class="text-center text-xs text-gray-600">
              Jika ada pertanyaan atau masalah, silakan hubungi customer support kami.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
