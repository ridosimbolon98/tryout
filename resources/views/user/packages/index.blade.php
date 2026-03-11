@extends('layouts.app')

@section('title', 'Paket Tryout')

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Semua Paket Tryout</h1>
        <p class="mt-2 text-gray-600">Pilih paket yang sesuai dengan kebutuhan Anda</p>
      </div>

      @if (session('success'))
        <div class="mb-6 rounded border border-green-400 bg-green-100 px-4 py-3 text-green-700">
          {{ session('success') }}
        </div>
      @endif

      <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
        @forelse($packages as $package)
          <div class="overflow-hidden rounded-lg bg-white shadow-md transition hover:shadow-xl">
            <div class="flex h-32 items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-600">
              <div class="text-center text-white">
                <h3 class="text-2xl font-bold">{{ $package->name }}</h3>
              </div>
            </div>
            <div class="p-6">
              <p class="mb-4 text-sm text-gray-600">{{ $package->description }}</p>

              <div class="mb-6 space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">📝 Jumlah Soal:</span>
                  <span class="font-semibold">{{ $package->total_questions }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">⏱️ Durasi Ujian:</span>
                  <span class="font-semibold">{{ $package->time_limit_minutes }} menit</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">📅 Akses Selama:</span>
                  <span class="font-semibold">{{ $package->duration_text }}</span>
                </div>
              </div>

              <div class="mb-4 border-t pt-4">
                <div class="text-3xl font-bold text-blue-600">
                  Rp{{ number_format($package->price, 0, ',', '.') }}
                </div>
              </div>

              <div class="flex gap-2">
                <a href="{{ route('packages.show', $package) }}"
                  class="flex-1 rounded-lg bg-gray-200 px-4 py-2 text-center font-semibold text-gray-800 transition hover:bg-gray-300">
                  Detail
                </a>
                <form action="{{ route('cart.add', $package) }}" method="POST" class="flex-1">
                  @csrf
                  <button type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                    {{ (float) $package->price <= 0 ? 'Ambil Gratis' : '+ Keranjang' }}
                  </button>
                </form>
              </div>
            </div>
          </div>
        @empty
          <div class="col-span-3 py-12 text-center">
            <p class="text-gray-600">Paket tidak tersedia saat ini</p>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="mt-12">
        {{ $packages->links('pagination::tailwind') }}
      </div>
    </div>
  </div>
@endsection
