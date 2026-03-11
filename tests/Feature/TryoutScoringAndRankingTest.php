<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Question;
use App\Models\Tryout;
use App\Models\User;
use App\Models\UserPackage;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TryoutScoringAndRankingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tryout_uses_updated_skd_scoring_rules(): void
    {
        [$user, $package] = $this->createUserWithActivePackageAccess();

        $twk = Category::create(['name' => 'TWK', 'description' => '']);
        $tiu = Category::create(['name' => 'TIU', 'description' => '']);
        $tkp = Category::create(['name' => 'TKP', 'description' => '']);

        $q1 = Question::create([
            'package_id' => $package->id,
            'category_id' => $twk->id,
            'question_text' => 'Soal TWK',
            'number' => 1,
        ]);
        $q2 = Question::create([
            'package_id' => $package->id,
            'category_id' => $tiu->id,
            'question_text' => 'Soal TIU',
            'number' => 2,
        ]);
        $q3 = Question::create([
            'package_id' => $package->id,
            'category_id' => $tkp->id,
            'question_text' => 'Soal TKP',
            'number' => 3,
        ]);

        Answer::create(['question_id' => $q1->id, 'option' => 'A', 'answer_text' => 'A', 'is_correct' => true, 'score_value' => 5]);
        Answer::create(['question_id' => $q1->id, 'option' => 'B', 'answer_text' => 'B', 'is_correct' => false, 'score_value' => 0]);

        Answer::create(['question_id' => $q2->id, 'option' => 'A', 'answer_text' => 'A', 'is_correct' => false, 'score_value' => 0]);
        Answer::create(['question_id' => $q2->id, 'option' => 'B', 'answer_text' => 'B', 'is_correct' => true, 'score_value' => 5]);

        Answer::create(['question_id' => $q3->id, 'option' => 'A', 'answer_text' => 'A', 'is_correct' => true, 'score_value' => 5]);
        Answer::create(['question_id' => $q3->id, 'option' => 'B', 'answer_text' => 'B', 'is_correct' => false, 'score_value' => 4]);

        $startResponse = $this->actingAs($user)->get(route('tryout.start', $package));
        $startResponse->assertRedirect();

        $tryout = Tryout::firstOrFail();

        $this->actingAs($user)->postJson(route('tryout.save-answer', $tryout), [
            'question_id' => $q1->id,
            'selected_option' => 'A',
        ])->assertOk();

        $this->actingAs($user)->postJson(route('tryout.save-answer', $tryout), [
            'question_id' => $q2->id,
            'selected_option' => 'A',
        ])->assertOk();

        $this->actingAs($user)->postJson(route('tryout.save-answer', $tryout), [
            'question_id' => $q3->id,
            'selected_option' => 'B',
        ])->assertOk();

        $finishResponse = $this->actingAs($user)->post(route('tryout.finish', $tryout));
        $finishResponse->assertRedirect(route('tryout.results', $tryout));

        $tryout->refresh();

        $this->assertSame(5, $tryout->twk_score);
        $this->assertSame(0, $tryout->tiu_score);
        $this->assertSame(4, $tryout->tkp_score);
        $this->assertSame('9.00', (string) $tryout->score);
        $this->assertSame(1, $tryout->correct_answers);
        $this->assertSame(2, $tryout->wrong_answers);
        $this->assertSame(0, $tryout->unanswered);
    }

    public function test_results_page_shows_rank_for_user_in_package(): void
    {
        $package = Package::create([
            'name' => 'Paket Ranking',
            'description' => 'Paket untuk rank',
            'price' => 10000,
            'duration_text' => '7 Hari',
            'duration_days' => 7,
            'total_questions' => 10,
            'time_limit_minutes' => 20,
            'is_active' => true,
        ]);

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $tryoutA = Tryout::create([
            'user_id' => $userA->id,
            'package_id' => $package->id,
            'status' => 'completed',
            'started_at' => Carbon::now()->subMinutes(60),
            'finished_at' => Carbon::now()->subMinutes(30),
            'correct_answers' => 20,
            'wrong_answers' => 10,
            'unanswered' => 0,
            'twk_score' => 100,
            'tiu_score' => 90,
            'tkp_score' => 120,
            'score' => 310,
        ]);

        $tryoutB = Tryout::create([
            'user_id' => $userB->id,
            'package_id' => $package->id,
            'status' => 'completed',
            'started_at' => Carbon::now()->subMinutes(55),
            'finished_at' => Carbon::now()->subMinutes(20),
            'correct_answers' => 18,
            'wrong_answers' => 12,
            'unanswered' => 0,
            'twk_score' => 90,
            'tiu_score' => 80,
            'tkp_score' => 110,
            'score' => 280,
        ]);

        $response = $this->actingAs($userB)->get(route('tryout.results', $tryoutB));

        $response->assertOk();
        $response->assertSeeText('Peringkat Anda: #2 dari 2');
    }

    private function createUserWithActivePackageAccess(): array
    {
        $user = User::factory()->create();

        $package = Package::create([
            'name' => 'Paket SKD Test',
            'description' => 'Paket test',
            'price' => 10000,
            'duration_text' => '7 Hari',
            'duration_days' => 7,
            'total_questions' => 3,
            'time_limit_minutes' => 120,
            'is_active' => true,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'invoice_number' => 'INV-TEST-' . uniqid(),
            'midtrans_order_id' => 'ORD-TEST-' . uniqid(),
            'total_amount' => 10000,
            'payment_method' => 'bank_transfer',
            'status' => 'completed',
            'paid_at' => Carbon::now(),
            'expired_at' => Carbon::now()->addDay(),
        ]);

        UserPackage::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'payment_id' => $payment->id,
            'purchased_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(7),
            'is_active' => true,
        ]);

        return [$user, $package];
    }
}
