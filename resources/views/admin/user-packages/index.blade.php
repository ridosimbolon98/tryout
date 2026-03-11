@extends('layouts.admin')

@section('title', 'Kelola Paket User')

@section('content')
  <div class="mb-8 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Paket User</h1>
  </div>

  <form method="GET" class="mb-6 rounded-lg bg-white p-4 shadow-md">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-6">
      <select name="user_id" class="rounded border-gray-300 text-sm">
        <option value="">Semua User</option>
        @foreach ($users as $user)
          <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
        @endforeach
      </select>

      <select name="package_id" class="rounded border-gray-300 text-sm">
        <option value="">Semua Paket</option>
        @foreach ($packages as $package)
          <option value="{{ $package->id }}" @selected(request('package_id') == $package->id)>{{ $package->name }}</option>
        @endforeach
      </select>

      <select name="status" class="rounded border-gray-300 text-sm">
        <option value="">Semua Status</option>
        <option value="active" @selected(request('status') === 'active')>Aktif</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
        <option value="expired" @selected(request('status') === 'expired')>Kedaluwarsa</option>
      </select>

      <input type="date" name="purchased_from" value="{{ request('purchased_from') }}" class="rounded border-gray-300 text-sm">
      <input type="date" name="purchased_to" value="{{ request('purchased_to') }}" class="rounded border-gray-300 text-sm">

      <div class="flex gap-2">
        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
        <a href="{{ route('admin.user-packages.index') }}" class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-300">Reset</a>
      </div>
    </div>
  </form>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-4 py-3 text-left">User</th>
          <th class="px-4 py-3 text-left">Paket</th>
          <th class="px-4 py-3 text-left">Pembelian</th>
          <th class="px-4 py-3 text-left">Expired</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-left">History Tryout</th>
          <th class="px-4 py-3 text-left">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($userPackages as $userPackage)
          <tr class="border-b align-top hover:bg-gray-50">
            <td class="px-4 py-3 font-semibold">{{ $userPackage->user->name }}</td>
            <td class="px-4 py-3">{{ $userPackage->package->name }}</td>
            <td class="px-4 py-3">
              <div>{{ $userPackage->purchased_at->format('d M Y H:i') }}</div>
              <div class="text-xs text-gray-600">{{ $userPackage->payment?->invoice_number ?? '-' }}</div>
            </td>
            <td class="px-4 py-3">{{ $userPackage->expires_at->format('d M Y H:i') }}</td>
            <td class="px-4 py-3">
              @php
                $isExpired = $userPackage->expires_at->isPast();
                $statusText = !$userPackage->is_active ? 'Nonaktif' : ($isExpired ? 'Expired' : 'Aktif');
                $statusClass = !$userPackage->is_active
                    ? 'bg-gray-100 text-gray-800'
                    : ($isExpired
                        ? 'bg-yellow-100 text-yellow-800'
                        : 'bg-green-100 text-green-800');
              @endphp
              <span class="rounded px-2 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusText }}</span>
            </td>
            <td class="px-4 py-3 text-xs">
              <div>Total selesai: <span class="font-semibold">{{ $userPackage->total_tryouts }}</span></div>
              <div>Terakhir:
                {{ $userPackage->last_tryout_at ? \Illuminate\Support\Carbon::parse($userPackage->last_tryout_at)->format('d M Y H:i') : '-' }}
              </div>
            </td>
            <td class="px-4 py-3">
              <form method="POST" action="{{ route('admin.user-packages.update', $userPackage) }}" class="space-y-2">
                @csrf
                @method('PATCH')
                <input type="datetime-local" name="expires_at"
                  value="{{ $userPackage->expires_at->format('Y-m-d\TH:i') }}"
                  class="w-full rounded border-gray-300 text-xs">
                <label class="inline-flex items-center gap-2 text-xs">
                  <input type="checkbox" name="is_active" value="1" @checked($userPackage->is_active)>
                  Aktif
                </label>
                <button type="submit" class="w-full rounded bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700">
                  Simpan
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-4 py-8 text-center text-gray-600">Belum ada data paket user.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $userPackages->links('pagination::tailwind') }}
  </div>
@endsection
