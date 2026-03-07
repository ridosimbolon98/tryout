@extends('layouts.admin')

@section('title', 'Tambah Soal Baru')

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-4xl">
      <!-- Header -->
      <div class="mb-8">
        <a href="{{ route('admin.questions.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
          ← Kembali ke Daftar Soal
        </a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Tambah Soal Baru</h1>
        <p class="mt-2 text-sm text-gray-600">Buat soal ujian CPNS baru untuk paket tryout</p>
      </div>

      <!-- Form Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-md">
        <form action="{{ route('admin.questions.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
          @csrf

          <!-- Package Selection -->
          <div class="mb-6">
            <label for="package_id" class="mb-2 block text-sm font-semibold text-gray-900">
              Paket <span class="text-red-500">*</span>
            </label>
            <select id="package_id" name="package_id" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Pilih Paket --</option>
              @foreach ($packages as $package)
                <option value="{{ $package->id }}">{{ $package->name }}
                  (Rp{{ number_format($package->price, 0, ',', '.') }})</option>
              @endforeach
            </select>
            @error('package_id')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Category Selection -->
          <div class="mb-6">
            <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-900">
              Kategori <span class="text-red-500">*</span>
            </label>
            <select id="category_id" name="category_id" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Pilih Kategori --</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
              @endforeach
            </select>
            @error('category_id')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Question Number -->
          <div class="mb-6">
            <label for="number" class="mb-2 block text-sm font-semibold text-gray-900">
              Nomor Soal <span class="text-red-500">*</span>
            </label>
            <input type="number" id="number" name="number" min="1" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Contoh: 1, 2, 3...">
            @error('number')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Question Text -->
          <div class="mb-6">
            <label for="question_text" class="mb-2 block text-sm font-semibold text-gray-900">
              Teks Soal <span class="text-red-500">*</span>
            </label>
            <textarea id="question_text" name="question_text" rows="5" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Masukkan pertanyaan/soal di sini..."></textarea>
            @error('question_text')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Question Image -->
          <div class="mb-6">
            <label for="image" class="mb-2 block text-sm font-semibold text-gray-900">
              Gambar Soal <span class="text-gray-500">(Opsional)</span>
            </label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
            @error('image')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Explanation -->
          <div class="mb-6">
            <label for="explanation" class="mb-2 block text-sm font-semibold text-gray-900">
              Pembahasan <span class="text-gray-500">(Opsional)</span>
            </label>
            <textarea id="explanation" name="explanation" rows="4"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Penjelasan jawaban yang benar..."></textarea>
            @error('explanation')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Form Actions -->
          <div class="flex gap-4 border-t border-gray-200 pt-6">
            <button type="submit"
              class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition hover:bg-blue-700">
              Simpan Soal
            </button>
            <a href="{{ route('admin.questions.index') }}"
              class="rounded-lg bg-gray-200 px-6 py-2 font-semibold text-gray-900 transition hover:bg-gray-300">
              Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
