@extends('layouts.app')

@section('title', 'Keranjang Saya')

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Keranjang Saya</h1>
        <p class="mt-2 text-gray-600">Paket yang akan dibeli</p>
      </div>

      @if ($cartItems->count() > 0)
        <div class="grid gap-8">
          <div class="overflow-hidden rounded-lg bg-white shadow-md">
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead class="border-b bg-gray-100">
                  <tr>
                    <th class="px-6 py-4 text-left font-semibold text-gray-900">Paket</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-900">Harga</th>
                    <th class="px-6 py-4 text-left font-semibold text-gray-900">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($cartItems as $item)
                    <tr class="border-b hover:bg-gray-50">
                      <td class="px-6 py-4">
                        <div class="font-semibold text-gray-900">{{ $item->package->name }}</div>
                        <div class="text-sm text-gray-600">{{ $item->package->total_questions }} soal •
                          {{ $item->package->time_limit_minutes }} menit</div>
                      </td>
                      <td class="px-6 py-4">
                        <div class="font-semibold text-gray-900">Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                      </td>
                      <td class="px-6 py-4">
                        <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                          @csrf
                          <button type="submit" class="font-semibold text-red-600 hover:text-red-800">
                            Hapus
                          </button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="rounded-lg bg-white p-6 shadow-md">
            <div class="mb-6 flex items-center justify-between border-b pb-6">
              <span class="text-lg font-semibold text-gray-900">Total:</span>
              <span class="text-3xl font-bold text-blue-600">Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <form action="{{ route('checkout') }}" method="POST" class="space-y-4">
              @csrf

              <div>
                <label class="mb-2 block text-sm font-semibold text-gray-900">Metode Pembayaran</label>
                <select name="payment_method"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
                  <option value="bank_transfer" selected>Transfer Bank</option>
                  <option value="credit_card">Kartu Kredit</option>
                  <option value="ewallet">E-Wallet</option>
                </select>
              </div>

              <button type="submit"
                class="w-full rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                Lanjutkan Pembayaran
              </button>
            </form>
          </div>

          <div class="text-center">
            <a href="{{ route('packages.index') }}" class="font-semibold text-blue-600 hover:text-blue-700">
              ← Lanjutkan Belanja
            </a>
          </div>
        </div>
      @else
        <div class="rounded-lg bg-white p-12 text-center shadow-md">
          <p class="mb-4 text-lg text-gray-600">Keranjang Anda kosong</p>
          <a href="{{ route('packages.index') }}"
            class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
            Lihat Paket Tryout
          </a>
        </div>
      @endif
    </div>
  </div>
@endsection
