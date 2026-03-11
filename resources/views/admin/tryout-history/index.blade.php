@extends('layouts.admin')

@section('title', 'History Ranking Tryout')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">History Ranking & Hasil Tryout</h1>
    <p class="mt-2 text-sm text-gray-600">Semua hasil tryout user per paket lengkap dengan ranking.</p>
  </div>

  <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
    <div class="rounded-lg bg-white p-4 shadow-md">
      <p class="text-xs uppercase text-gray-600">Total Tryout Selesai</p>
      <p class="text-2xl font-bold text-blue-700">{{ $stats['total_tryouts'] }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow-md">
      <p class="text-xs uppercase text-gray-600">Skor Tertinggi</p>
      <p class="text-2xl font-bold text-green-700">{{ number_format($stats['highest_score'], 0) }}</p>
    </div>
    <div class="rounded-lg bg-white p-4 shadow-md">
      <p class="text-xs uppercase text-gray-600">Rata-rata Skor</p>
      <p class="text-2xl font-bold text-indigo-700">{{ number_format($stats['average_score'], 2) }}</p>
    </div>
  </div>

  <form method="GET" class="mb-6 rounded-lg bg-white p-4 shadow-md">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-7">
      <select name="package_id" class="rounded border-gray-300 text-sm">
        <option value="">Semua Paket</option>
        @foreach ($packages as $package)
          <option value="{{ $package->id }}" @selected(request('package_id') == $package->id)>{{ $package->name }}</option>
        @endforeach
      </select>

      <select name="user_id" class="rounded border-gray-300 text-sm">
        <option value="">Semua User</option>
        @foreach ($users as $user)
          <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
        @endforeach
      </select>

      <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded border-gray-300 text-sm">
      <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded border-gray-300 text-sm">

      <input type="number" name="min_score" value="{{ request('min_score') }}" placeholder="Skor min"
        class="rounded border-gray-300 text-sm">
      <input type="number" name="max_score" value="{{ request('max_score') }}" placeholder="Skor max"
        class="rounded border-gray-300 text-sm">

      <div class="flex gap-2">
        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
        <a href="{{ route('admin.tryout-history.index') }}" class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-300">Reset</a>
      </div>
    </div>
  </form>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-4 py-3 text-left">Tanggal</th>
          <th class="px-4 py-3 text-left">User</th>
          <th class="px-4 py-3 text-left">Paket</th>
          <th class="px-4 py-3 text-left">Rank Paket</th>
          <th class="px-4 py-3 text-left">Skor Total</th>
          <th class="px-4 py-3 text-left">TWK</th>
          <th class="px-4 py-3 text-left">TIU</th>
          <th class="px-4 py-3 text-left">TKP</th>
        </tr>
      </thead>
      <tbody>
        @forelse($history as $item)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $item->finished_at?->format('d M Y H:i') }}</td>
            <td class="px-4 py-3 font-semibold">{{ $item->user->name }}</td>
            <td class="px-4 py-3">{{ $item->package->name }}</td>
            <td class="px-4 py-3 font-semibold text-indigo-700">#{{ $item->package_rank }}</td>
            <td class="px-4 py-3 font-bold text-blue-700">{{ number_format($item->score, 0) }}</td>
            <td class="px-4 py-3">{{ $item->twk_score }}</td>
            <td class="px-4 py-3">{{ $item->tiu_score }}</td>
            <td class="px-4 py-3">{{ $item->tkp_score }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="px-4 py-8 text-center text-gray-600">Belum ada history tryout.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $history->links('pagination::tailwind') }}
  </div>
@endsection
