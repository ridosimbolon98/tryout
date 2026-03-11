<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Question;
use App\Models\Tryout;
use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TryoutController extends Controller
{
    use AuthorizesRequests;
    public function start(Package $package)
    {
        $user = auth()->user();

        // Check if user has access to this package
        if (!$user->hasPackage($package->id)) {
            return back()->with('error', 'Anda tidak memiliki akses ke paket ini');
        }

        // Create new tryout session
        $tryout = Tryout::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'in_progress',
            'started_at' => Carbon::now(),
        ]);

        return redirect()->route('tryout.exam', $tryout);
    }

    public function exam(Tryout $tryout)
    {
        $this->authorize('view', $tryout);

        $questions = $tryout->package->questions()->with('answers')->get();
        $userAnswers = $tryout->userAnswers()->pluck('selected_option', 'question_id')->toArray();

        $timeLimit = $tryout->package->time_limit_minutes * 60; // Convert to seconds
        $elapsedTime = $tryout->started_at->diffInSeconds(Carbon::now());
        $remainingTime = max(0, $timeLimit - $elapsedTime);

        if ($remainingTime === 0 && $tryout->status === 'in_progress') {
            $this->finishTryout($tryout);
            return redirect()->route('tryout.results', $tryout)->with('info', 'Waktu pemeriksaan habis');
        }

        return view('user.tryout.exam', compact('tryout', 'questions', 'userAnswers', 'remainingTime', 'timeLimit'));
    }

    public function saveAnswer(Request $request, Tryout $tryout)
    {
        $this->authorize('update', $tryout);

        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'nullable|in:A,B,C,D,E',
        ]);

        $question = Question::find($validated['question_id']);

        // Check if selected answer is correct
        $isCorrect = null;
        if ($validated['selected_option']) {
            $selectedAnswer = $question->answers()
                ->where('option', $validated['selected_option'])
                ->first();

            $sectionType = $this->resolveSectionType($question->category?->name);
            if ($sectionType === 'TKP') {
                $isCorrect = (int) ($selectedAnswer?->score_value ?? 0) === 5;
            } else {
                $isCorrect = $selectedAnswer && $selectedAnswer->is_correct;
            }
        }

        UserAnswer::updateOrCreate(
            [
                'tryout_id' => $tryout->id,
                'question_id' => $validated['question_id'],
            ],
            [
                'selected_option' => $validated['selected_option'],
                'is_correct' => $isCorrect,
            ]
        );

        return response()->json(['success' => true]);
    }

    public function finish(Request $request, Tryout $tryout)
    {
        $this->authorize('update', $tryout);

        if ($tryout->status !== 'in_progress') {
            return back()->with('error', 'Tryout sudah selesai');
        }

        $this->finishTryout($tryout);

        return redirect()->route('tryout.results', $tryout);
    }

    private function finishTryout(Tryout $tryout)
    {
        $questions = $tryout->package
            ->questions()
            ->with(['category', 'answers'])
            ->get();
        $userAnswers = $tryout->userAnswers()->get()->keyBy('question_id');

        $twkCorrect = 0;
        $tiuCorrect = 0;
        $tkpScore = 0;
        $correctCount = 0;
        $wrongCount = 0;
        $unansweredCount = 0;

        foreach ($questions as $question) {
            $userAnswer = $userAnswers->get($question->id);

            if (!$userAnswer || !$userAnswer->selected_option) {
                $unansweredCount++;
                continue;
            }

            $selectedAnswer = $question->answers->firstWhere('option', $userAnswer->selected_option);
            $sectionType = $this->resolveSectionType($question->category?->name);

            if ($sectionType === 'TWK') {
                $isCorrect = (bool) ($selectedAnswer?->is_correct);
                if ($isCorrect) {
                    $twkCorrect++;
                    $correctCount++;
                } else {
                    $wrongCount++;
                }
            } elseif ($sectionType === 'TIU') {
                $isCorrect = (bool) ($selectedAnswer?->is_correct);
                if ($isCorrect) {
                    $tiuCorrect++;
                    $correctCount++;
                } else {
                    $wrongCount++;
                }
            } else {
                $points = (int) ($selectedAnswer?->score_value ?? 0);
                $points = min(5, max(0, $points));
                $tkpScore += $points;

                if ($points === 5) {
                    $correctCount++;
                } else {
                    $wrongCount++;
                }

                $isCorrect = $points === 5;
            }

            $userAnswer->update([
                'is_correct' => $isCorrect,
            ]);
        }

        $twkScore = $twkCorrect * 5;
        $tiuScore = $tiuCorrect * 5;
        $totalScore = $twkScore + $tiuScore + $tkpScore;

        $tryout->update([
            'status' => 'completed',
            'finished_at' => Carbon::now(),
            'correct_answers' => $correctCount,
            'wrong_answers' => $wrongCount,
            'unanswered' => $unansweredCount,
            'twk_score' => $twkScore,
            'tiu_score' => $tiuScore,
            'tkp_score' => $tkpScore,
            'score' => $totalScore,
        ]);
    }

    public function results(Tryout $tryout)
    {
        $this->authorize('view', $tryout);

        if ($tryout->status === 'in_progress') {
            return redirect()->route('tryout.exam', $tryout);
        }

        $packageTryouts = Tryout::with('user')
            ->where('package_id', $tryout->package_id)
            ->where('status', 'completed')
            ->orderByDesc('score')
            ->orderBy('finished_at')
            ->orderBy('id')
            ->get();

        $rank = $packageTryouts->search(fn ($item) => $item->id === $tryout->id);
        $rank = $rank === false ? null : $rank + 1;
        $topRankings = $packageTryouts->take(10);
        $participantsCount = $packageTryouts->count();

        return view('user.tryout.results', compact('tryout', 'rank', 'topRankings', 'participantsCount'));
    }

    public function discussion(Tryout $tryout, Question $question)
    {
        $this->authorize('view', $tryout);

        $userAnswer = $tryout->userAnswers()->where('question_id', $question->id)->first();

        return view('user.tryout.discussion', compact('tryout', 'question', 'userAnswer'));
    }

    private function resolveSectionType(?string $categoryName): string
    {
        $name = strtoupper((string) $categoryName);

        if (str_contains($name, 'TWK')) {
            return 'TWK';
        }

        if (str_contains($name, 'TIU')) {
            return 'TIU';
        }

        if (str_contains($name, 'TKP')) {
            return 'TKP';
        }

        return 'OTHER';
    }
}
