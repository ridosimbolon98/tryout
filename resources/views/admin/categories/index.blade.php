@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
  <div class="mb-8 flex items-center justify-between">
    <h1 class="text-3xl font-bold text-gray-900">Kelola Kategori</h1>
    <a href="{{ route('admin.categories.create') }}"
      class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
      + Tambah Kategori
    </a>
  </div>

  <div class="overflow-x-auto rounded-lg bg-white shadow-md">
    <table class="w-full">
      <thead class="border-b bg-gray-100">
        <tr>
          <th class="px-6 py-4 text-left font-semibold">Nama</th>
          <th class="px-6 py-4 text-left font-semibold">Deskripsi</th>
          <th class="px-6 py-4 text-left font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($categories as $category)
          <tr class="border-b hover:bg-gray-50">
            <td class="px-6 py-4 font-semibold">{{ $category->name }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($category->description, 100) }}</td>
            <td class="space-x-2 px-6 py-4">
              <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
              <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline"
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
@endsection
