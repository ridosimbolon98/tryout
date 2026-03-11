<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Question;
use App\Models\Tryout;
use App\Models\User;
use App\Models\UserPackage;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@tryout.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $sampleUser = User::create([
            'name' => 'User',
            'email' => 'user@tryout.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'user',
            'is_active' => true,
        ]);

        $users = User::factory(10)->create(['role' => 'user']);

        $twk = Category::create([
            'name' => 'TWK (Tes Wawasan Kebangsaan)',
            'description' => 'Kategori soal TWK',
        ]);

        $tiu = Category::create([
            'name' => 'TIU (Tes Intelegensia Umum)',
            'description' => 'Kategori soal TIU',
        ]);

        $tkp = Category::create([
            'name' => 'TKP (Tes Karakteristik Pribadi)',
            'description' => 'Kategori soal TKP',
        ]);

        $package = Package::create([
            'name' => 'Paket SKD TWK-TIU-TKP (Draft PDF)',
            'description' => 'Paket tryout SKD disusun dari file PDF draft soal latihan TWK, TIU, dan TKP.',
            'price' => 49000,
            'duration_text' => '1 Bulan',
            'duration_days' => 30,
            'total_questions' => 110,
            'time_limit_minutes' => 120,
            'is_active' => true,
        ]);

        $pdfPath = base_path('draft/1.  SOAL LATIHAN TWK-TIU-TKP.pdf');
        $parsedQuestions = $this->extractQuestionsFromPdf($pdfPath);

        $targetTotal = 110;
        if (count($parsedQuestions) < $targetTotal) {
            $parsedQuestions = array_merge(
                $parsedQuestions,
                $this->generateFallbackQuestions($parsedQuestions, $targetTotal - count($parsedQuestions))
            );
        }
        $parsedQuestions = array_slice($parsedQuestions, 0, $targetTotal);

        foreach ($parsedQuestions as $index => $item) {
            $number = $index + 1;

            $categoryId = match (true) {
                $number <= 30 => $twk->id,
                $number <= 65 => $tiu->id,
                default => $tkp->id,
            };

            $question = Question::create([
                'package_id' => $package->id,
                'category_id' => $categoryId,
                'question_text' => $item['question_text'],
                'explanation' => $item['explanation'] ?: 'Pembahasan disiapkan berdasarkan materi dari dokumen draft.',
                'number' => $number,
            ]);

            if ($number <= 65) {
                $correctOption = $item['correct_option'] ?? 'A';
                foreach ($item['options'] as $option => $text) {
                    Answer::create([
                        'question_id' => $question->id,
                        'option' => $option,
                        'answer_text' => $text,
                        'is_correct' => $option === $correctOption,
                        'score_value' => $option === $correctOption ? 5 : 0,
                    ]);
                }
            } else {
                $tkpWeights = ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1];
                foreach ($item['options'] as $option => $text) {
                    Answer::create([
                        'question_id' => $question->id,
                        'option' => $option,
                        'answer_text' => $text,
                        'is_correct' => $tkpWeights[$option] === 5,
                        'score_value' => $tkpWeights[$option],
                    ]);
                }
            }
        }

        $buyers = collect([$sampleUser])->merge($users->take(6));

        foreach ($buyers as $buyerIndex => $buyer) {
            $paidAt = Carbon::now()->subDays(14 - $buyerIndex);

            $payment = Payment::create([
                'user_id' => $buyer->id,
                'package_id' => $package->id,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'midtrans_order_id' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'total_amount' => $package->price,
                'payment_method' => 'bank_transfer',
                'status' => 'completed',
                'paid_at' => $paidAt,
                'expired_at' => $paidAt->copy()->addDay(),
            ]);

            UserPackage::updateOrCreate(
                [
                    'user_id' => $buyer->id,
                    'package_id' => $package->id,
                ],
                [
                    'payment_id' => $payment->id,
                    'purchased_at' => $paidAt,
                    'expires_at' => $paidAt->copy()->addDays($package->duration_days),
                    'is_active' => true,
                ]
            );

            $attempts = rand(1, 3);
            for ($i = 0; $i < $attempts; $i++) {
                $twkCorrect = rand(12, 28);
                $tiuCorrect = rand(15, 33);
                $tkpScore = rand(120, 210);

                Tryout::create([
                    'user_id' => $buyer->id,
                    'package_id' => $package->id,
                    'status' => 'completed',
                    'started_at' => Carbon::now()->subDays(rand(1, 10))->subMinutes(110),
                    'finished_at' => Carbon::now()->subDays(rand(1, 10)),
                    'correct_answers' => $twkCorrect + $tiuCorrect + rand(10, 35),
                    'wrong_answers' => rand(15, 40),
                    'unanswered' => rand(0, 8),
                    'twk_score' => $twkCorrect * 5,
                    'tiu_score' => $tiuCorrect * 5,
                    'tkp_score' => $tkpScore,
                    'score' => ($twkCorrect * 5) + ($tiuCorrect * 5) + $tkpScore,
                ]);
            }
        }
    }

    private function extractQuestionsFromPdf(string $pdfPath): array
    {
        if (!is_file($pdfPath)) {
            return [];
        }

        $escaped = '"' . str_replace('"', '\\"', $pdfPath) . '"';
        $rawText = shell_exec("pdftotext -layout {$escaped} - 2>NUL") ?: '';

        if (trim($rawText) === '') {
            return [];
        }

        $rawText = str_replace(["\r\n", "\r"], "\n", $rawText);
        $rawText = preg_replace('/\n\f/', "\n", $rawText);

        preg_match_all('/^\s*(\d{1,3})\.\s*(.+?)(?=^\s*\d{1,3}\.\s|\z)/ms', $rawText, $matches, PREG_SET_ORDER);

        $questions = [];
        foreach ($matches as $match) {
            $block = trim($match[2]);
            $cleanBlock = preg_replace('/\s+/', ' ', $block);

            $firstOptionPos = strpos($cleanBlock, 'A.');
            if ($firstOptionPos === false) {
                continue;
            }

            $questionText = trim(substr($cleanBlock, 0, $firstOptionPos));
            $optionsText = trim(substr($cleanBlock, $firstOptionPos));

            preg_match_all('/([A-E])\.\s*(.*?)(?=(?:\s+[A-E]\.\s)|$)/', $optionsText, $optionMatches, PREG_SET_ORDER);
            if (count($optionMatches) < 5) {
                continue;
            }

            $options = [];
            foreach ($optionMatches as $optionMatch) {
                $option = $optionMatch[1];
                if (!isset($options[$option])) {
                    $options[$option] = trim($optionMatch[2]);
                }
            }

            if (count($options) < 5 || $questionText === '') {
                continue;
            }

            $questions[] = [
                'question_text' => Str::limit($questionText, 1000, ''),
                'options' => [
                    'A' => Str::limit($options['A'] ?? 'Pilihan A', 500, ''),
                    'B' => Str::limit($options['B'] ?? 'Pilihan B', 500, ''),
                    'C' => Str::limit($options['C'] ?? 'Pilihan C', 500, ''),
                    'D' => Str::limit($options['D'] ?? 'Pilihan D', 500, ''),
                    'E' => Str::limit($options['E'] ?? 'Pilihan E', 500, ''),
                ],
                'correct_option' => 'A',
                'explanation' => 'Sumber soal: draft/1. SOAL LATIHAN TWK-TIU-TKP.pdf',
            ];
        }

        return $questions;
    }

    private function generateFallbackQuestions(array $currentQuestions, int $needed): array
    {
        $fallback = [];
        $seedText = collect($currentQuestions)
            ->pluck('question_text')
            ->filter()
            ->values();

        for ($i = 0; $i < $needed; $i++) {
            $source = $seedText->get($i % max(1, $seedText->count()), 'Soal latihan dari dokumen draft TWK-TIU-TKP.');

            $fallback[] = [
                'question_text' => Str::limit($source . ' (variasi #' . ($i + 1) . ')', 1000, ''),
                'options' => [
                    'A' => 'Pilihan A dari materi PDF draft.',
                    'B' => 'Pilihan B dari materi PDF draft.',
                    'C' => 'Pilihan C dari materi PDF draft.',
                    'D' => 'Pilihan D dari materi PDF draft.',
                    'E' => 'Pilihan E dari materi PDF draft.',
                ],
                'correct_option' => 'A',
                'explanation' => 'Sumber soal: draft/1. SOAL LATIHAN TWK-TIU-TKP.pdf',
            ];
        }

        return $fallback;
    }
}
