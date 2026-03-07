@extends('layouts.app')

@section('title', 'Paket Saya')

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Paket Saya</h1>
        <p class="mt-2 text-gray-600">Paket tryout yang telah Anda beli</p>
      </div>

      @if ($packages->count() > 0)
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
          @foreach ($packages as $userPackage)
            <div class="overflow-hidden rounded-lg bg-white shadow-md transition hover:shadow-xl">
              <div class="flex h-32 items-center justify-center bg-gradient-to-r from-green-500 to-emerald-600">
                <div class="text-center text-white">
                  <h3 class="text-2xl font-bold">{{ $userPackage->package->name }}</h3>
                </div>
              </div>
              <div class="p-6">
                <p class="mb-4 text-sm text-gray-600">{{ $userPackage->package->description }}</p>

                <div class="mb-6 space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="inline-block rounded bg-green-100 px-2 py-1 font-semibold text-green-800">Aktif</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Berlaku Hingga:</span>
                    <span class="font-semibold">{{ $userPackage->expires_at->format('d M Y') }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600">Jaringan Soal:</span>
                    <span class="font-semibold">{{ $userPackage->package->total_questions }} soal</span>
                  </div>
                </div>

                <div class="border-t pt-4">
                  <a href="{{ route('tryout.start', $userPackage->package) }}"
                    class="block w-full rounded-lg bg-blue-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-blue-700">
                    Mulai Tryout
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="rounded-lg bg-white p-12 text-center shadow-md">
          <p class="mb-4 text-lg text-gray-600">Anda belum membeli paket apapun</p>
          <a href="{{ route('packages.index') }}"
            class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
            Lihat Paket Tersedia
          </a>
        </div>
      @endif

      <!-- Pagination -->
      @if ($packages->count() > 0)
        <div class="mt-12">
          {{ $packages->links('pagination::tailwind') }}
        </div>
      @endif
    </div>
  </div>
@endsection
