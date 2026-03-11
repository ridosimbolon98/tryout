@extends('layouts.app')

@section('title', $package->name)

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
      <div class="overflow-hidden rounded-lg bg-white shadow-md">
        <div class="flex h-48 items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-600">
          <div class="text-center text-white">
            <h1 class="text-4xl font-bold">{{ $package->name }}</h1>
          </div>
        </div>

        <div class="p-8">
          <div class="mb-8 grid grid-cols-2 gap-8">
            <div>
              <h2 class="mb-4 text-xl font-bold text-gray-900">Informasi Paket</h2>
              <div class="space-y-3">
                <div>
                  <span class="text-gray-600">📝 Jumlah Soal:</span>
                  <p class="text-lg font-semibold">{{ $package->total_questions }} soal</p>
                </div>
                <div>
                  <span class="text-gray-600">⏱️ Waktu Ujian:</span>
                  <p class="text-lg font-semibold">{{ $package->time_limit_minutes }} menit</p>
                </div>
                <div>
                  <span class="text-gray-600">📅 Akses Selama:</span>
                  <p class="text-lg font-semibold">{{ $package->duration_text }}</p>
                </div>
              </div>
            </div>

            <div>
              <h2 class="mb-4 text-xl font-bold text-gray-900">Harga</h2>
              <div class="rounded-lg bg-gray-100 p-6">
                <div class="mb-4 text-4xl font-bold text-blue-600">
                  Rp{{ number_format($package->price, 0, ',', '.') }}
                </div>
                @if ($hasAccess)
                  <span class="inline-block rounded-lg bg-green-100 px-4 py-2 font-semibold text-green-800">
                    ✓ Sudah Dibeli
                  </span>
                @else
                  <form action="{{ route('cart.add', $package) }}" method="POST">
                    @csrf
                    <button type="submit"
                      class="w-full rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                      {{ (float) $package->price <= 0 ? 'Ambil Gratis' : '+ Masukkan Keranjang' }}
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>

          <div class="border-t pt-8">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Deskripsi</h2>
            <p class="mb-6 text-gray-600">{{ $package->description }}</p>

            <h2 class="mb-4 text-xl font-bold text-gray-900">Fitur Paket</h2>
            <ul class="space-y-2 text-gray-600">
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Soal latihan original</li>
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Pembahasan lengkap setiap soal</li>
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Analisis hasil ujian</li>
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Review soal yang salah</li>
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Akses 24 jam</li>
              <li class="flex items-center"><span class="mr-2 text-blue-600">✓</span> Bisa mengerjakan berkali-kali</li>
            </ul>
          </div>

          @if ($hasAccess)
            <div class="mt-8 border-t pt-8">
              <a href="{{ route('tryout.start', $package) }}"
                class="inline-block w-full rounded-lg bg-green-600 px-8 py-3 text-center font-semibold text-white transition hover:bg-green-700 md:w-auto">
                Mulai Tryout →
              </a>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
