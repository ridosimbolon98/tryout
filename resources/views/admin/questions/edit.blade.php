@extends('layouts.admin')

@section('title', 'Edit Soal #' . $question->number)

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-4xl">
      <!-- Header -->
      <div class="mb-8">
        <a href="{{ route('admin.questions.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
          ← Kembali ke Daftar Soal
        </a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Edit Soal #{{ $question->number }}</h1>
        <p class="mt-2 text-sm text-gray-600">Ubah detail soal ujian CPNS</p>
      </div>

      <!-- Form Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-md">
        <form action="{{ route('admin.questions.update', $question) }}" method="POST" enctype="multipart/form-data"
          class="p-8">
          @csrf
          @method('PUT')

          <!-- Package Selection -->
          <div class="mb-6">
            <label for="package_id" class="mb-2 block text-sm font-semibold text-gray-900">
              Paket <span class="text-red-500">*</span>
            </label>
            <select id="package_id" name="package_id" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Pilih Paket --</option>
              @foreach ($packages as $package)
                <option value="{{ $package->id }}" {{ $question->package_id == $package->id ? 'selected' : '' }}>
                  {{ $package->name }} (Rp{{ number_format($package->price, 0, ',', '.') }})
                </option>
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
                <option value="{{ $category->id }}" {{ $question->category_id == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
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
            <input type="number" id="number" name="number" min="1" required value="{{ $question->number }}"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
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
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $question->question_text }}</textarea>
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

            @if ($question->image_path)
              <div class="mt-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                <p class="mb-2 text-xs font-semibold text-gray-600">Gambar Saat Ini</p>
                <img src="{{ asset('storage/' . $question->image_path) }}" alt="Gambar Soal"
                  class="max-h-56 rounded border border-gray-200 object-contain">
                <label class="mt-3 inline-flex items-center gap-2 text-sm text-red-600">
                  <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                  Hapus gambar saat disimpan
                </label>
              </div>
            @endif
          </div>

          <!-- Explanation -->
          <div class="mb-6">
            <label for="explanation" class="mb-2 block text-sm font-semibold text-gray-900">
              Pembahasan <span class="text-gray-500">(Opsional)</span>
            </label>
            <textarea id="explanation" name="explanation" rows="4"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $question->explanation ?? '' }}</textarea>
            @error('explanation')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Quick Stats -->
          <div class="mb-6 rounded-lg bg-blue-50 p-4">
            <p class="text-sm text-gray-700"><span class="font-semibold">Jumlah Jawaban:</span>
              {{ $question->answers()->count() }}</p>
            <p class="text-sm text-gray-700"><span class="font-semibold">Jawaban Benar:</span>
              @if ($question->answers()->where('is_correct', true)->exists())
                <span
                  class="font-semibold text-green-600">{{ $question->answers()->where('is_correct', true)->first()->option }}</span>
              @else
                <span class="text-orange-600">Belum ditentukan</span>
              @endif
            </p>
          </div>

          <!-- Form Actions -->
          <div class="flex gap-4 border-t border-gray-200 pt-6">
            <button type="submit"
              class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition hover:bg-blue-700">
              Simpan Perubahan
            </button>
            <a href="{{ route('admin.questions.index') }}"
              class="rounded-lg bg-gray-200 px-6 py-2 font-semibold text-gray-900 transition hover:bg-gray-300">
              Batal
            </a>
          </div>
        </form>
      </div>

      <!-- Related Answers -->
      <div class="mt-8">
        <div class="overflow-hidden rounded-lg bg-white shadow-md">
          <div class="border-b border-gray-200 p-6">
            <h2 class="flex items-center gap-2 text-xl font-bold text-gray-900">
              <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z">
                </path>
              </svg>
              Jawaban Soal Ini
            </h2>
          </div>
          <div class="p-6">
            @if ($question->answers()->exists())
              <div class="space-y-3">
                @foreach ($question->answers as $answer)
                  <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-3">
                    <span
                      class="{{ $answer->is_correct ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }} inline-flex h-8 w-8 items-center justify-center rounded-full font-bold">
                      {{ $answer->option }}
                    </span>
                    <div class="flex-1">
                      <span class="text-gray-900">{{ $answer->answer_text }}</span>
                      @if ($answer->image_path)
                        <img src="{{ asset('storage/' . $answer->image_path) }}" alt="Gambar Jawaban {{ $answer->option }}"
                          class="mt-2 max-h-40 rounded border border-gray-200 object-contain">
                      @endif
                    </div>
                    @if ($answer->is_correct)
                      <span
                        class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                        Jawaban Benar
                      </span>
                    @endif
                    <a href="{{ route('admin.answers.edit', $answer) }}"
                      class="text-sm font-semibold text-blue-600 hover:text-blue-800">Edit</a>
                  </div>
                @endforeach
              </div>
            @else
              <p class="text-sm text-gray-600">Belum ada jawaban untuk soal ini.
                <a href="{{ route('admin.answers.create') }}"
                  class="font-semibold text-blue-600 hover:text-blue-800">Tambah jawaban</a>
              </p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
