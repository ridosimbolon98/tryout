@extends('layouts.admin')

@section('title', 'Edit Jawaban Opsi ' . $answer->option)

@section('content')
  <div class="p-8">
    <div class="mx-auto max-w-2xl">
      <!-- Header -->
      <div class="mb-8">
        <a href="{{ route('admin.answers.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
          ← Kembali ke Daftar Jawaban
        </a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Edit Jawaban Opsi {{ $answer->option }}</h1>
        <p class="mt-2 text-sm text-gray-600">Ubah detail pilihan jawaban</p>
      </div>

      <!-- Form Card -->
      <div class="overflow-hidden rounded-lg bg-white shadow-md">
        <form action="{{ route('admin.answers.update', $answer) }}" method="POST" enctype="multipart/form-data"
          class="p-8">
          @csrf
          @method('PUT')

          <!-- Current Question Info -->
          <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4">
            <p class="text-sm text-gray-700">
              <span class="font-semibold">Pertanyaan:</span>
              <br>{{ Str::limit($answer->question->question_text, 100) }}
            </p>
          </div>

          <!-- Question Selection -->
          <div class="mb-6">
            <label for="question_id" class="mb-2 block text-sm font-semibold text-gray-900">
              Soal <span class="text-red-500">*</span>
            </label>
            <select id="question_id" name="question_id" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Pilih Soal --</option>
              @foreach ($questions as $question)
                <option value="{{ $question->id }}" {{ $answer->question_id == $question->id ? 'selected' : '' }}>
                  #{{ $question->number }} - {{ Str::limit($question->question_text, 50) }}
                </option>
              @endforeach
            </select>
            @error('question_id')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Option Letter -->
          <div class="mb-6">
            <label for="option" class="mb-2 block text-sm font-semibold text-gray-900">
              Pilihan <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-5 gap-2">
              @foreach (['A', 'B', 'C', 'D', 'E'] as $opt)
                <label
                  class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 p-3 hover:bg-blue-50">
                  <input type="radio" name="option" value="{{ $opt }}" required
                    {{ $answer->option == $opt ? 'checked' : '' }} class="h-4 w-4 text-blue-600">
                  <span class="font-semibold">{{ $opt }}</span>
                </label>
              @endforeach
            </div>
            @error('option')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Answer Text -->
          <div class="mb-6">
            <label for="answer_text" class="mb-2 block text-sm font-semibold text-gray-900">
              Teks Jawaban <span class="text-red-500">*</span>
            </label>
            <textarea id="answer_text" name="answer_text" rows="3" required
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $answer->answer_text }}</textarea>
            @error('answer_text')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Answer Image -->
          <div class="mb-6">
            <label for="image" class="mb-2 block text-sm font-semibold text-gray-900">
              Gambar Jawaban <span class="text-gray-500">(Opsional)</span>
            </label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
            @error('image')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror

            @if ($answer->image_path)
              <div class="mt-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                <p class="mb-2 text-xs font-semibold text-gray-600">Gambar Saat Ini</p>
                <img src="{{ asset('storage/' . $answer->image_path) }}" alt="Gambar Jawaban {{ $answer->option }}"
                  class="max-h-56 rounded border border-gray-200 object-contain">
                <label class="mt-3 inline-flex items-center gap-2 text-sm text-red-600">
                  <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                  Hapus gambar saat disimpan
                </label>
              </div>
            @endif
          </div>

          <!-- Is Correct -->
          <div class="mb-6">
            <label class="flex cursor-pointer items-center gap-3 rounded-lg border-2 border-green-300 bg-green-50 p-4">
              <input type="checkbox" name="is_correct" value="1" {{ $answer->is_correct ? 'checked' : '' }}
                class="h-4 w-4 rounded text-green-600">
              <span class="font-semibold text-gray-900">Ini adalah jawaban yang benar</span>
            </label>
            <p class="mt-2 text-xs text-gray-500">Untuk soal TKP, isi nilai poin 1-5. Sistem akan otomatis menandai nilai 5 sebagai paling benar.</p>
            @error('is_correct')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <div class="mb-6">
            <label for="score_value" class="mb-2 block text-sm font-semibold text-gray-900">
              Nilai Poin (khusus TKP)
            </label>
            <input type="number" id="score_value" name="score_value" min="1" max="5"
              value="{{ old('score_value', $answer->score_value ?: 1) }}"
              class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="1 sampai 5">
            @error('score_value')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Form Actions -->
          <div class="flex gap-4 border-t border-gray-200 pt-6">
            <button type="submit"
              class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition hover:bg-blue-700">
              Simpan Perubahan
            </button>
            <a href="{{ route('admin.answers.index') }}"
              class="rounded-lg bg-gray-200 px-6 py-2 font-semibold text-gray-900 transition hover:bg-gray-300">
              Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
