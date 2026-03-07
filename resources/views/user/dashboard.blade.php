@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <!-- Welcome Section -->
      <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900">Selamat datang, {{ Auth::user()->name }}!</h1>
        <p class="mt-2 text-gray-600">Mari persiapkan diri Anda untuk sukses dalam ujian CPNS</p>
      </div>

      <!-- Quick Actions -->
      <div class="mb-12 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow-md transition hover:shadow-lg">
          <div class="mb-2 text-3xl">📦</div>
          <h3 class="mb-2 text-lg font-bold text-gray-900">Paket Anda</h3>
          <p class="text-2xl font-bold text-blue-600">{{ $purchasedPackages->count() }}</p>
          <p class="text-sm text-gray-600">Paket yang sudah dibeli</p>
          <a href="{{ route('my-packages') }}"
            class="mt-4 inline-block font-semibold text-blue-600 hover:text-blue-700">Lihat Paket →</a>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-md transition hover:shadow-lg">
          <div class="mb-2 text-3xl">📝</div>
          <h3 class="mb-2 text-lg font-bold text-gray-900">Tryout Selesai</h3>
          <p class="text-2xl font-bold text-green-600">{{ $recentTryouts->count() }}</p>
          <p class="text-sm text-gray-600">Tryout yang telah dikerjakan</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-md transition hover:shadow-lg">
          <div class="mb-2 text-3xl">🎯</div>
          <h3 class="mb-2 text-lg font-bold text-gray-900">Akses Paket</h3>
          <a href="{{ route('packages.index') }}"
            class="mt-4 inline-block font-semibold text-blue-600 hover:text-blue-700">Lihat Paket →</a>
        </div>
      </div>

      <!-- Paket Aktif -->
      @if ($purchasedPackages->count() > 0)
        <div class="mb-12 rounded-lg bg-white p-8 shadow-md">
          <h2 class="mb-6 text-2xl font-bold text-gray-900">Paket Aktif Anda</h2>
          <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($purchasedPackages as $userPackage)
              <div class="rounded-lg border bg-gradient-to-br from-blue-50 to-indigo-50 p-6">
                <div class="mb-4 flex items-start justify-between">
                  <h3 class="text-lg font-bold text-gray-900">{{ $userPackage->package->name }}</h3>
                  <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                    ✓ Aktif
                  </span>
                </div>
                <p class="mb-4 text-sm text-gray-600">{{ $userPackage->package->description }}</p>
                <div class="mb-6 space-y-2 text-sm">
                  <p><span class="text-gray-600">Berlaku hingga:</span> <span
                      class="font-semibold">{{ $userPackage->expires_at->format('d M Y') }}</span></p>
                  <p><span class="text-gray-600">Total soal:</span> <span
                      class="font-semibold">{{ $userPackage->package->total_questions }}</span></p>
                </div>
                <a href="{{ route('tryout.start', $userPackage->package) }}"
                  class="inline-block w-full rounded-lg bg-blue-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-blue-700">
                  Mulai Tryout →
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @else
        <div class="mb-12 rounded-lg border border-blue-300 bg-blue-50 p-8 text-center">
          <p class="mb-4 text-blue-900">Anda belum memiliki paket tryout</p>
          <a href="{{ route('packages.index') }}"
            class="inline-block rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white hover:bg-blue-700">
            Lihat Paket Tersedia
          </a>
        </div>
      @endif

      <!-- Tryout Terbaru -->
      @if ($recentTryouts->count() > 0)
        <div class="rounded-lg bg-white p-8 shadow-md">
          <h2 class="mb-6 text-2xl font-bold text-gray-900">Tryout Terbaru</h2>
          <div class="space-y-4">
            @foreach ($recentTryouts as $tryout)
              <div class="flex items-center justify-between rounded-lg border p-4 hover:bg-gray-50">
                <div class="flex-1">
                  <h3 class="font-semibold text-gray-900">{{ $tryout->package->name }}</h3>
                  <p class="text-sm text-gray-600">{{ $tryout->finished_at->diffForHumans() }}</p>
                </div>
                <div class="text-right">
                  <div class="text-2xl font-bold text-blue-600">{{ number_format($tryout->score, 1) }}</div>
                  <p class="text-sm text-gray-600">Nilai:
                    {{ $tryout->correct_answers }}/{{ $tryout->package->total_questions }}</p>
                </div>
                <a href="{{ route('tryout.results', $tryout) }}"
                  class="ml-4 font-semibold text-blue-600 hover:text-blue-700">
                  Lihat →
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
