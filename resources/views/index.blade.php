@extends('layouts.app')

@section('title', 'Home')

@section('content')
  <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <!-- Hero Section -->
    <section class="px-4 pb-16 pt-20 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-7xl text-center">
        <h1 class="mb-4 text-5xl font-bold text-gray-900">
          Persiapan Ujian CPNS & SKD/SKB
        </h1>
        <p class="mx-auto mb-8 max-w-2xl text-xl text-gray-600">
          Platform tryout online terpercaya dengan ribuan soal berkualitas tinggi.
          Latih kemampuan Anda dan raih kesuksesan!
        </p>

        @auth
          <div class="flex justify-center gap-4">
            <a href="{{ route('packages.index') }}"
              class="rounded-lg bg-blue-600 px-8 py-3 font-semibold text-white transition hover:bg-blue-700">
              Lihat Paket
            </a>
            <a href="{{ route('my-packages') }}"
              class="rounded-lg border border-blue-600 bg-white px-8 py-3 font-semibold text-blue-600 transition hover:bg-blue-50">
              Paket Saya
            </a>
          </div>
        @else
          <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}"
              class="rounded-lg bg-blue-600 px-8 py-3 font-semibold text-white transition hover:bg-blue-700">
              Daftar Sekarang
            </a>
            <a href="{{ route('login') }}"
              class="rounded-lg border border-blue-600 bg-white px-8 py-3 font-semibold text-blue-600 transition hover:bg-blue-50">
              Login
            </a>
          </div>
        @endauth
      </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-7xl">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
          <div class="text-center">
            <div class="mb-2 text-4xl font-bold text-blue-600">5000+</div>
            <div class="text-gray-600">Soal Berkualitas</div>
          </div>
          <div class="text-center">
            <div class="mb-2 text-4xl font-bold text-blue-600">10000+</div>
            <div class="text-gray-600">Peserta Aktif</div>
          </div>
          <div class="text-center">
            <div class="mb-2 text-4xl font-bold text-blue-600">98%</div>
            <div class="text-gray-600">Kepuasan Pengguna</div>
          </div>
          <div class="text-center">
            <div class="mb-2 text-4xl font-bold text-blue-600">24/7</div>
            <div class="text-gray-600">Akses Setiap Saat</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Packages Section -->
    <section class="px-4 py-16 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-7xl">
        <h2 class="mb-12 text-center text-3xl font-bold text-gray-900">
          Paket Tryout Kami
        </h2>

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

                <div class="mb-6 space-y-2">
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Jumlah Soal:</span>
                    <span class="font-semibold">{{ $package->total_questions }} soal</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Waktu Ujian:</span>
                    <span class="font-semibold">{{ $package->time_limit_minutes }} menit</span>
                  </div>
                  <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Akses:</span>
                    <span class="font-semibold">{{ $package->duration_text }}</span>
                  </div>
                </div>

                <div class="mb-4 border-t pt-4">
                  <div class="mb-4 text-3xl font-bold text-blue-600">
                    Rp{{ number_format($package->price, 0, ',', '.') }}
                  </div>
                </div>

                @auth
                  <div class="flex gap-2">
                    <a href="{{ route('packages.show', $package) }}"
                      class="flex-1 rounded-lg bg-gray-200 px-4 py-2 text-center font-semibold text-gray-800 transition hover:bg-gray-300">
                      Detail
                    </a>
                    <form action="{{ route('cart.add', $package) }}" method="POST" class="flex-1">
                      @csrf
                      <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                        + Keranjang
                      </button>
                    </form>
                  </div>
                @else
                  <a href="{{ route('login') }}"
                    class="block w-full rounded-lg bg-blue-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-blue-700">
                    Login untuk Membeli
                  </a>
                @endauth
              </div>
            </div>
          @empty
            <div class="col-span-3 py-12 text-center">
              <p class="text-gray-600">Paket tidak tersedia saat ini</p>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="bg-white px-4 py-16 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-7xl">
        <h2 class="mb-12 text-center text-3xl font-bold text-gray-900">
          Mengapa Memilih Kami?
        </h2>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
          <div class="text-center">
            <div class="mb-4 text-5xl">📚</div>
            <h3 class="mb-2 text-xl font-bold">Soal Terbaru</h3>
            <p class="text-gray-600">Soal selalu diperbarui mengikuti perkembangan CPNS terbaru</p>
          </div>
          <div class="text-center">
            <div class="mb-4 text-5xl">⚡</div>
            <h3 class="mb-2 text-xl font-bold">Pembahasan Lengkap</h3>
            <p class="text-gray-600">Setiap soal dilengkapi dengan pembahasan detail dan referensi</p>
          </div>
          <div class="text-center">
            <div class="mb-4 text-5xl">📊</div>
            <h3 class="mb-2 text-xl font-bold">Analisis Mendalam</h3>
            <p class="text-gray-600">Lihat progress dan analisis kesalahan Anda secara detail</p>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection
