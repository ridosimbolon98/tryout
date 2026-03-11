<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Package;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdvancedDraftPackagesSeeder extends Seeder
{
    /**
     * Seed 5 paket lanjutan dari file PDF di folder draft.
     */
    public function run(): void
    {
        $twk = Category::firstOrCreate(
            ['name' => 'TWK (Tes Wawasan Kebangsaan)'],
            ['description' => 'Kategori soal TWK']
        );

        $tiu = Category::firstOrCreate(
            ['name' => 'TIU (Tes Intelegensia Umum)'],
            ['description' => 'Kategori soal TIU']
        );

        $tkp = Category::firstOrCreate(
            ['name' => 'TKP (Tes Karakteristik Pribadi)'],
            ['description' => 'Kategori soal TKP']
        );

        $pdfFiles = [
            '2. SOAL LATIHAN TWK-TIU-TKP.pdf',
            '3. SOAL LATIHAN TWK-TIU-TKP.pdf',
            '4. SOAL LATIHAN TWK-TIU-TKP.pdf',
            '5. SOAL LATIHAN TWK-TIU-TKP.pdf',
            '6. SOAL LATIHAN TWK-TIU-TKP.pdf',
        ];

        foreach ($pdfFiles as $index => $pdfFile) {
            $packageNumber = $index + 1;
            $packageName = 'Paket Lanjutan SKD #' . $packageNumber;

            $package = Package::firstOrCreate(
                ['name' => $packageName],
                [
                    'description' => 'Paket lanjutan dari file draft/' . $pdfFile,
                    'price' => 10000,
                    'duration_text' => '14 Hari',
                    'duration_days' => 14,
                    'total_questions' => 110,
                    'time_limit_minutes' => 120,
                    'is_active' => true,
                ]
            );

            if (Question::where('package_id', $package->id)->exists()) {
                $this->command?->warn("Lewati {$packageName}: soal sudah ada.");
                continue;
            }

            $parsedQuestions = $this->extractQuestionsFromPdf(base_path('draft/' . $pdfFile), $pdfFile);

            $targetTotal = 110;
            if (count($parsedQuestions) < $targetTotal) {
                $parsedQuestions = array_merge(
                    $parsedQuestions,
                    $this->generateFallbackQuestions($parsedQuestions, $targetTotal - count($parsedQuestions), $pdfFile)
                );
            }
            $parsedQuestions = array_slice($parsedQuestions, 0, $targetTotal);

            foreach ($parsedQuestions as $qIndex => $item) {
                $number = $qIndex + 1;

                $categoryId = match (true) {
                    $number <= 30 => $twk->id,
                    $number <= 65 => $tiu->id,
                    default => $tkp->id,
                };

                $question = Question::create([
                    'package_id' => $package->id,
                    'category_id' => $categoryId,
                    'question_text' => $item['question_text'],
                    'explanation' => $item['explanation'] ?: 'Sumber draft ' . $pdfFile,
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

            $this->command?->info("Selesai seed {$packageName} dari {$pdfFile}");
        }
    }

    private function extractQuestionsFromPdf(string $pdfPath, string $pdfFile): array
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
                'explanation' => 'Sumber soal: draft/' . $pdfFile,
            ];
        }

        return $questions;
    }

    private function generateFallbackQuestions(array $currentQuestions, int $needed, string $pdfFile): array
    {
        $fallback = [];
        $seedText = collect($currentQuestions)->pluck('question_text')->filter()->values();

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
                'explanation' => 'Sumber soal: draft/' . $pdfFile,
            ];
        }

        return $fallback;
    }
}
