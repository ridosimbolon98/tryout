@extends('layouts.app')

@section('title', 'Pembahasan - ' . $question->question_text)

@section('content')
  <div class="min-h-screen bg-gray-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
      <!-- Header -->
      <div class="mb-6 flex items-center justify-between rounded-lg bg-white p-6 shadow-md">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Pembahasan Soal</h1>
          <p class="mt-1 text-gray-600">{{ $tryout->package->name }}</p>
        </div>
        <a href="{{ route('tryout.results', $tryout) }}" class="font-semibold text-blue-600 hover:text-blue-700">
          ← Kembali ke Hasil
        </a>
      </div>

      <!-- Soal -->
      <div class="mb-6 rounded-lg bg-white p-8 shadow-md">
        <div class="mb-4">
          <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-blue-800">
            Soal {{ $question->number }}
          </span>
        </div>

        <h2 class="mb-6 text-xl font-semibold text-gray-900">{{ $question->question_text }}</h2>
        @if ($question->image_path)
          <img src="{{ asset('storage/' . $question->image_path) }}" alt="Gambar Soal {{ $question->number }}"
            class="mb-6 max-h-80 rounded-lg border border-gray-200 bg-white object-contain p-1">
        @endif

        <div class="space-y-3">
          @php
            $correctAnswer = $question->answers()->where('is_correct', true)->first();
          @endphp

          @foreach ($question->answers->sortBy('option') as $answer)
            <div
              class="{{ $answer->is_correct ? 'border-green-500 bg-green-50' : 'border-gray-200' }} rounded-lg border-2 p-4">
              <div class="flex items-start">
                <span class="mr-3 font-bold">{{ $answer->option }}.</span>
                <div class="flex-1">
                  <p class="text-gray-900">{{ $answer->answer_text }}</p>
                  @if ($answer->image_path)
                    <img src="{{ asset('storage/' . $answer->image_path) }}" alt="Gambar Jawaban {{ $answer->option }}"
                      class="mt-2 max-h-48 rounded border border-gray-200 bg-white object-contain p-1">
                  @endif
                  @if ($answer->is_correct)
                    <span class="mt-2 inline-block rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">
                      ✓ JAWABAN PALING TEPAT
                    </span>
                  @endif
                  @if ($answer->score_value > 0)
                    <span class="mt-2 inline-block rounded bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">
                      Poin: {{ $answer->score_value }}
                    </span>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- User Answer Info -->
      @if ($userAnswer)
        <div class="mb-6 rounded-lg border border-blue-300 bg-blue-50 p-6">
          <h3 class="mb-2 font-semibold text-blue-900">Jawaban Anda</h3>
          <p class="text-blue-800">
            Anda memilih: <span class="font-bold">{{ $userAnswer->selected_option }}</span>
            @if ($userAnswer->is_correct)
              <span class="ml-2 inline-block rounded bg-green-100 px-2 py-1 text-sm font-semibold text-green-800">✓
                Benar</span>
            @else
              <span class="ml-2 inline-block rounded bg-red-100 px-2 py-1 text-sm font-semibold text-red-800">✗
                Salah</span>
            @endif
          </p>
        </div>
      @else
        <div class="mb-6 rounded-lg border border-yellow-300 bg-yellow-50 p-6">
          <h3 class="mb-2 font-semibold text-yellow-900">Jawaban Anda</h3>
          <p class="text-yellow-800">Anda tidak menjawab soal ini</p>
        </div>
      @endif

      <!-- Pembahasan -->
      @if ($question->explanation)
        <div class="rounded-lg bg-white p-8 shadow-md">
          <h3 class="mb-4 text-lg font-bold text-gray-900">Pembahasan</h3>
          <div class="prose prose-sm mb-6 text-gray-700">
            {{ $question->explanation }}
          </div>
        </div>
      @endif

      <!-- Navigation -->
      <div class="mt-8 flex gap-4">
        <a href="{{ route('tryout.results', $tryout) }}"
          class="flex-1 rounded-lg bg-gray-600 px-6 py-3 text-center font-semibold text-white transition hover:bg-gray-700">
          ← Kembali ke Hasil
        </a>
      </div>
    </div>
  </div>
@endsection
