@extends('layouts.admin')

@section('title', 'Kelola Paket')

@section('content')
  <div class="mb-8 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Paket</h1>
    <a href="{{ route('admin.packages.create') }}"
      class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
      + Tambah Paket
    </a>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full text-sm">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">Nama</th>
          <th class="px-6 py-4 text-left font-semibold">Harga</th>
          <th class="px-6 py-4 text-left font-semibold">Soal</th>
          <th class="px-6 py-4 text-left font-semibold">Durasi</th>
          <th class="px-6 py-4 text-left font-semibold">Status</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($packages as $package)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4 font-semibold">{{ $package->name }}</td>
            <td class="px-6 py-4">Rp{{ number_format($package->price, 0, ',', '.') }}</td>
            <td class="px-6 py-4">{{ $package->total_questions }}</td>
            <td class="px-6 py-4">{{ $package->duration_text }}</td>
            <td class="px-6 py-4">
              <span
                class="{{ $package->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded px-2 py-1 text-xs font-semibold">
                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.packages.edit', $package) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
              <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="inline"
                onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:text-red-800">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $packages->links('pagination::tailwind') }}
  </div>
@endsection
