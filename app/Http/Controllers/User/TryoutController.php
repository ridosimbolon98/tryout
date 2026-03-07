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
            $correctAnswer = $question->answers()
                ->where('option', $validated['selected_option'])
                ->first();
            $isCorrect = $correctAnswer && $correctAnswer->is_correct;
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
        $userAnswers = $tryout->userAnswers()->get();
        $correctCount = $userAnswers->where('is_correct', true)->count();
        $wrongCount = $userAnswers->where('is_correct', false)->count();
        $totalQuestions = $tryout->package->questions()->count();
        $unansweredCount = $totalQuestions - $correctCount - $wrongCount;

        // Calculate score (0-100)
        $score = ($correctCount / $totalQuestions) * 100;

        $tryout->update([
            'status' => 'completed',
            'finished_at' => Carbon::now(),
            'correct_answers' => $correctCount,
            'wrong_answers' => $wrongCount,
            'unanswered' => $unansweredCount,
            'score' => $score,
        ]);
    }

    public function results(Tryout $tryout)
    {
        $this->authorize('view', $tryout);

        if ($tryout->status === 'in_progress') {
            return redirect()->route('tryout.exam', $tryout);
        }

        return view('user.tryout.results', compact('tryout'));
    }

    public function discussion(Tryout $tryout, Question $question)
    {
        $this->authorize('view', $tryout);

        $userAnswer = $tryout->userAnswers()->where('question_id', $question->id)->first();

        return view('user.tryout.discussion', compact('tryout', 'question', 'userAnswer'));
    }
}
