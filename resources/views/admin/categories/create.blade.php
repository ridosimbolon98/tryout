@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Tambah Kategori</h1>
  </div>

  <div class="max-w-2xl rounded-lg bg-white p-8 shadow-md">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">
      @csrf

      <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name') }}" required
          class="@error('name') border-red-500 @enderror w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
        @error('name')
          <span class="text-sm text-red-500">{{ $message }}</span>
        @enderror
      </div>

      <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Deskripsi</label>
        <textarea name="description" rows="4"
          class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">{{ old('description') }}</textarea>
      </div>

      <div class="flex gap-4">
        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white hover:bg-blue-700">
          Tambah Kategori
        </button>
        <a href="{{ route('admin.categories.index') }}"
          class="rounded-lg bg-gray-400 px-6 py-2 font-semibold text-white hover:bg-gray-500">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection
