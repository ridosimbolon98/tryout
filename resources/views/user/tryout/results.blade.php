@extends('layouts.app')

@section('title', 'Hasil Ujian')

@section('content')
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl">
      <!-- Header -->
      <div class="mb-8 rounded-lg bg-white p-8 text-center shadow-lg">
        <h1 class="mb-2 text-4xl font-bold text-gray-900">Ujian Selesai</h1>
        <p class="text-gray-600">{{ $tryout->package->name }}</p>
      </div>

      <!-- Score Card -->
      <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
        <div class="mb-8 text-center">
          <div class="inline-block">
            <svg class="mx-auto mb-4 h-24 w-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" class="text-green-500"></path>
            </svg>
          </div>
          <div class="mb-2 text-6xl font-bold text-blue-600">{{ number_format($tryout->score, 0) }}</div>
          <p class="mb-4 text-2xl text-gray-600">Total Poin</p>

          @if ($rank)
            <div class="mb-4 inline-block rounded-full bg-blue-100 px-6 py-2 font-semibold text-blue-800">
              Peringkat Anda: #{{ $rank }} dari {{ $participantsCount }}
            </div>
          @endif

          @if ($tryout->score >= 350)
            <div class="inline-block rounded-full bg-green-100 px-6 py-2 font-semibold text-green-800">
              ✓ LULUS
            </div>
          @else
            <div class="inline-block rounded-full bg-yellow-100 px-6 py-2 font-semibold text-yellow-800">
              ⚠ PERLU DIPERBAIKI
            </div>
          @endif
        </div>

        <div class="mb-8 grid grid-cols-3 gap-4 border-t pt-8 text-center">
          <div>
            <div class="text-3xl font-bold text-green-600">{{ $tryout->correct_answers }}</div>
            <p class="text-gray-600">Benar</p>
          </div>
          <div>
            <div class="text-3xl font-bold text-red-600">{{ $tryout->wrong_answers }}</div>
            <p class="text-gray-600">Salah</p>
          </div>
          <div>
            <div class="text-3xl font-bold text-gray-600">{{ $tryout->unanswered }}</div>
            <p class="text-gray-600">Tidak Dijawab</p>
          </div>
        </div>

        <div class="mb-8 grid grid-cols-3 gap-4 border-t pt-8 text-center">
          <div>
            <div class="text-2xl font-bold text-blue-600">{{ $tryout->twk_score }}</div>
            <p class="text-gray-600">Poin TWK</p>
          </div>
          <div>
            <div class="text-2xl font-bold text-blue-600">{{ $tryout->tiu_score }}</div>
            <p class="text-gray-600">Poin TIU</p>
          </div>
          <div>
            <div class="text-2xl font-bold text-blue-600">{{ $tryout->tkp_score }}</div>
            <p class="text-gray-600">Poin TKP</p>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4 border-t pt-8">
          <div>
            <p class="text-sm text-gray-600">Waktu Mulai</p>
            <p class="font-semibold">{{ $tryout->started_at->format('H:i:s') }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Waktu Selesai</p>
            <p class="font-semibold">{{ $tryout->finished_at->format('H:i:s') }}</p>
          </div>
        </div>
      </div>

      @if ($topRankings->isNotEmpty())
        <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
          <h2 class="mb-6 text-2xl font-bold text-gray-900">Top Ranking Paket Ini</h2>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="border-b border-gray-200">
                <tr>
                  <th class="px-3 py-2 text-left font-semibold text-gray-900">Rank</th>
                  <th class="px-3 py-2 text-left font-semibold text-gray-900">User</th>
                  <th class="px-3 py-2 text-left font-semibold text-gray-900">Skor</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($topRankings as $index => $ranking)
                  <tr class="border-b border-gray-100">
                    <td class="px-3 py-2 font-semibold">#{{ $index + 1 }}</td>
                    <td class="px-3 py-2">
                      {{ $ranking->user_id === auth()->id() ? 'Anda' : $ranking->user->name }}
                    </td>
                    <td class="px-3 py-2 font-semibold text-blue-700">{{ number_format($ranking->score, 0) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <!-- Review Soal -->
      <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
        <h2 class="mb-6 text-2xl font-bold text-gray-900">Ringkasan Jawaban</h2>

        <div class="space-y-4">
          @foreach ($tryout->package->questions as $index => $question)
            @php
              $userAnswer = $tryout->userAnswers()->where('question_id', $question->id)->first();
              $isCorrect = $userAnswer && $userAnswer->is_correct;
              $answered = $userAnswer && $userAnswer->selected_option;
            @endphp
            <div
              class="{{ $isCorrect ? 'border-green-300 bg-green-50' : ($answered ? 'border-red-300 bg-red-50' : 'border-gray-300 bg-gray-50') }} rounded-lg border p-4">
              <div class="mb-3 flex items-start justify-between">
                <div class="flex items-center">
                  @if ($isCorrect)
                    <span class="mr-3 text-lg font-bold text-green-600">✓</span>
                    <span class="font-semibold text-gray-900">Soal {{ $index + 1 }} - Benar</span>
                  @elseif($answered)
                    <span class="mr-3 text-lg font-bold text-red-600">✗</span>
                    <span class="font-semibold text-gray-900">Soal {{ $index + 1 }} - Salah</span>
                  @else
                    <span class="mr-3 text-lg font-bold text-gray-600">○</span>
                    <span class="font-semibold text-gray-900">Soal {{ $index + 1 }} - Tidak Dijawab</span>
                  @endif
                </div>
                <a href="{{ route('tryout.discussion', [$tryout, $question]) }}"
                  class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                  Lihat Pembahasan →
                </a>
              </div>

              <p class="mb-3 text-sm text-gray-700">{{ $question->question_text }}</p>
              @if ($question->image_path)
                <img src="{{ asset('storage/' . $question->image_path) }}" alt="Gambar Soal {{ $index + 1 }}"
                  class="mb-3 max-h-52 rounded-lg border border-gray-200 bg-white object-contain p-1">
              @endif

              <div class="text-sm">
                @if ($answered)
                  <p class="mb-2 text-gray-600">Jawaban Anda: <span
                      class="font-semibold">{{ $userAnswer->selected_option }}</span></p>
                @endif
                @php
                  $correctAnswer = $question->answers()->where('is_correct', true)->first();
                @endphp
                <p class="text-gray-600">Jawaban Benar: <span class="font-semibold">{{ $correctAnswer->option }}</span>
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Actions -->
      <div class="mb-8 grid grid-cols-2 gap-4">
        <a href="{{ route('my-packages') }}"
          class="block rounded-lg bg-gray-600 px-6 py-3 text-center font-semibold text-white transition hover:bg-gray-700">
          ← Kembali ke Paket
        </a>
        <a href="{{ route('tryout.start', $tryout->package) }}"
          class="block rounded-lg bg-blue-600 px-6 py-3 text-center font-semibold text-white transition hover:bg-blue-700">
          Coba Lagi →
        </a>
      </div>
    </div>
  </div>
@endsection
