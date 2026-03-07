@extends('layouts.app')

@section('title', 'Ujian Tryout - ' . $tryout->package->name)

@section('content')
  <div class="min-h-[calc(100vh-4rem)] bg-slate-100">
    <div class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur">
      <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
        <div class="min-w-0">
          <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">{{ $tryout->package->name }}</h1>
          <p class="text-xs text-slate-500 sm:text-sm">
            {{ $questions->count() }} soal • {{ $tryout->package->time_limit_minutes }} menit
          </p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-right">
          <p id="timer" class="font-mono text-xl font-bold text-slate-800 sm:text-2xl">{{ gmdate('H:i:s', $remainingTime) }}</p>
          <p id="timerLabel" class="text-xs text-slate-500">Sisa Waktu</p>
        </div>
      </div>
    </div>

    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 py-4 sm:px-6 lg:grid-cols-[1fr_320px]">
      <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-4 py-3 sm:px-6">
          <p class="text-sm text-slate-600">
            Soal <span id="currentQuestionNumber">1</span> dari {{ $questions->count() }}
          </p>
        </div>

        <div class="px-4 py-5 sm:px-6">
          <div id="questionsContainer">
            @foreach ($questions as $index => $question)
              <article class="question-item {{ $index === 0 ? '' : 'hidden' }}" data-question-id="{{ $question->id }}">
                <h2 class="mb-6 text-base font-semibold leading-relaxed text-slate-900 sm:text-lg">
                  {{ $question->question_text }}
                </h2>

                @if ($question->image_path)
                  <div class="mb-6">
                    <img src="{{ asset('storage/' . $question->image_path) }}" alt="Gambar Soal {{ $index + 1 }}"
                      class="max-h-80 w-full rounded-xl border border-slate-200 bg-white object-contain p-2">
                  </div>
                @endif

                <div class="space-y-3">
                  @foreach ($question->answers->sortBy('option') as $answer)
                    <label
                      class="group flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 px-4 py-3 transition hover:border-blue-300 hover:bg-blue-50">
                      <input type="radio" name="answer_{{ $question->id }}" value="{{ $answer->option }}"
                        class="answer-option mt-1 h-4 w-4 border-slate-400 text-blue-600 focus:ring-blue-500"
                        data-question-id="{{ $question->id }}"
                        {{ isset($userAnswers[$question->id]) && $userAnswers[$question->id] === $answer->option ? 'checked' : '' }}>
                      <span class="text-sm leading-relaxed text-slate-700 sm:text-base">
                        <strong class="text-slate-900">{{ $answer->option }}.</strong> {{ $answer->answer_text }}
                        @if ($answer->image_path)
                          <img src="{{ asset('storage/' . $answer->image_path) }}" alt="Gambar Jawaban {{ $answer->option }}"
                            class="mt-2 max-h-40 rounded-lg border border-slate-200 bg-white object-contain p-1">
                        @endif
                      </span>
                    </label>
                  @endforeach
                </div>
              </article>
            @endforeach
          </div>

          <div class="mt-8 flex items-center justify-between gap-3">
            <button type="button" id="prevBtn"
              class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
              ← Prev
            </button>
            <button type="button" id="nextBtn"
              class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-blue-300">
              Next →
            </button>
          </div>
        </div>
      </section>

      <aside class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
          <h3 class="font-semibold text-slate-900">Navigasi Soal</h3>
          <p class="mt-1 text-sm text-slate-500">
            ✓ <span id="answeredCount">0</span> terjawab • ○ <span id="unanswerCount">{{ $questions->count() }}</span> belum
          </p>
        </div>

        <div class="p-4">
          <div class="max-h-[60vh] overflow-y-auto pr-1">
            <div class="grid grid-cols-5 gap-2">
              @foreach ($questions as $index => $question)
                <button type="button"
                  class="question-nav-btn rounded-lg border p-2 text-sm font-semibold transition"
                  data-question-id="{{ $question->id }}" data-index="{{ $index }}"
                  data-answered="{{ isset($userAnswers[$question->id]) ? 'true' : 'false' }}">
                  {{ $index + 1 }}
                </button>
              @endforeach
            </div>
          </div>
        </div>

        <div class="border-t border-slate-200 p-4">
          <form id="finishForm" action="{{ route('tryout.finish', $tryout) }}" method="POST">
            @csrf
            <button type="submit"
              class="w-full rounded-lg bg-red-600 px-4 py-2.5 font-semibold text-white transition hover:bg-red-700"
              onclick="return confirm('Apakah Anda yakin ingin menyelesaikan ujian?')">
              Selesai & Submit
            </button>
          </form>
        </div>
      </aside>
    </div>
  </div>

  <script>
    const totalQuestions = {{ $questions->count() }};
    const questions = Array.from(document.querySelectorAll('.question-item'));
    const navButtons = Array.from(document.querySelectorAll('.question-nav-btn'));
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const finishForm = document.getElementById('finishForm');
    const timerElement = document.getElementById('timer');
    const timerLabel = document.getElementById('timerLabel');
    const currentQuestionNumber = document.getElementById('currentQuestionNumber');
    const answeredCountEl = document.getElementById('answeredCount');
    const unansweredCountEl = document.getElementById('unanswerCount');

    let currentQuestionIndex = 0;
    let hasAutoSubmitted = false;
    const answeredSet = new Set(Object.keys(@json($userAnswers)).map(String));
    const endAtMs = Date.now() + ({{ $remainingTime }} * 1000);

    function formatTime(seconds) {
      const s = Math.max(0, seconds);
      const hours = Math.floor(s / 3600);
      const minutes = Math.floor((s % 3600) / 60);
      const secs = s % 60;
      return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function updateTimer() {
      const diffSeconds = Math.max(0, Math.floor((endAtMs - Date.now()) / 1000));
      timerElement.textContent = formatTime(diffSeconds);

      if (diffSeconds <= 600) {
        timerElement.classList.add('text-red-600');
        timerLabel.classList.add('text-red-600');
      }

      if (diffSeconds <= 0 && !hasAutoSubmitted) {
        hasAutoSubmitted = true;
        finishForm.submit();
      }
    }

    function updateNavStyles() {
      navButtons.forEach((btn, idx) => {
        const qid = btn.dataset.questionId;
        const isAnswered = answeredSet.has(String(qid));
        const isActive = idx === currentQuestionIndex;

        btn.className =
          'question-nav-btn rounded-lg border p-2 text-sm font-semibold transition';

        if (isActive) {
          btn.classList.add('border-blue-600', 'bg-blue-600', 'text-white');
        } else if (isAnswered) {
          btn.classList.add('border-emerald-200', 'bg-emerald-100', 'text-emerald-700', 'hover:bg-emerald-200');
        } else {
          btn.classList.add('border-slate-200', 'bg-slate-100', 'text-slate-700', 'hover:bg-slate-200');
        }
      });
    }

    function updateAnsweredCount() {
      const answeredCount = answeredSet.size;
      const unansweredCount = totalQuestions - answeredCount;
      answeredCountEl.textContent = answeredCount;
      unansweredCountEl.textContent = unansweredCount;
    }

    function updateNavButtonsState() {
      prevBtn.disabled = currentQuestionIndex === 0;
      nextBtn.disabled = currentQuestionIndex === totalQuestions - 1;
      currentQuestionNumber.textContent = currentQuestionIndex + 1;
    }

    function showQuestion(index) {
      if (index < 0 || index >= totalQuestions) return;

      questions.forEach((q, i) => {
        if (i === index) {
          q.classList.remove('hidden');
        } else {
          q.classList.add('hidden');
        }
      });

      currentQuestionIndex = index;
      updateNavStyles();
      updateNavButtonsState();
    }

    async function saveAnswer(questionId, selectedOption) {
      try {
        await fetch('{{ route('tryout.save-answer', $tryout) }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            question_id: questionId,
            selected_option: selectedOption
          })
        });
      } catch (error) {
        // Keep UI responsive even if request fails; user can still submit manually.
      }
    }

    document.querySelectorAll('.answer-option').forEach((input) => {
      input.addEventListener('change', function() {
        const questionId = String(this.dataset.questionId);
        answeredSet.add(questionId);
        updateAnsweredCount();
        updateNavStyles();
        saveAnswer(questionId, this.value);
      });
    });

    navButtons.forEach((btn) => {
      btn.addEventListener('click', function() {
        showQuestion(parseInt(this.dataset.index, 10));
      });
    });

    prevBtn.addEventListener('click', function() {
      showQuestion(currentQuestionIndex - 1);
    });

    nextBtn.addEventListener('click', function() {
      showQuestion(currentQuestionIndex + 1);
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'ArrowRight') {
        showQuestion(currentQuestionIndex + 1);
      } else if (e.key === 'ArrowLeft') {
        showQuestion(currentQuestionIndex - 1);
      }
    });

    updateAnsweredCount();
    showQuestion(0);
    updateTimer();
    setInterval(updateTimer, 250);
  </script>
@endsection
