@extends('layouts.admin')

@section('title', 'Tambah Paket')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Tambah Paket</h1>
  </div>

  <div class="max-w-2xl rounded-lg bg-white p-8 shadow-md">
    <form method="POST" action="{{ route('admin.packages.store') }}" class="space-y-6">
      @csrf

      <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Nama Paket</label>
        <input type="text" name="name" value="{{ old('name') }}" required
          class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
      </div>

      <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Deskripsi</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('description') }}</textarea>
      </div>

      <div class="grid grid-cols-2 gap-6">
        <div>
          <label class="mb-2 block text-sm font-bold text-gray-700">Harga (Rp)</label>
          <input type="number" name="price" value="{{ old('price') }}" step="0.01" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2">
        </div>
        <div>
          <label class="mb-2 block text-sm font-bold text-gray-700">Durasi Teks</label>
          <input type="text" name="duration_text" value="{{ old('duration_text') }}" placeholder="1 Bulan" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2">
        </div>
        <div>
          <label class="mb-2 block text-sm font-bold text-gray-700">Durasi (Hari)</label>
          <input type="number" name="duration_days" value="{{ old('duration_days') }}" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2">
        </div>
        <div>
          <label class="mb-2 block text-sm font-bold text-gray-700">Total Soal</label>
          <input type="number" name="total_questions" value="{{ old('total_questions') }}" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2">
        </div>
        <div>
          <label class="mb-2 block text-sm font-bold text-gray-700">Waktu Ujian (Menit)</label>
          <input type="number" name="time_limit_minutes" value="{{ old('time_limit_minutes') }}" required
            class="w-full rounded-lg border border-gray-300 px-4 py-2">
        </div>
      </div>

      <div class="flex gap-4">
        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white hover:bg-blue-700">
          Tambah Paket
        </button>
        <a href="{{ route('admin.packages.index') }}"
          class="rounded-lg bg-gray-400 px-6 py-2 font-semibold text-white hover:bg-gray-500">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection
