<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Package;
use App\Models\Question;
use App\Models\Answer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tryout.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'admin',
            'is_active' => true,
        ]);
        User::create([
            'name' => 'User',
            'email' => 'user@tryout.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'user',
            'is_active' => true,
        ]);

        // Create test users
        User::factory(10)->create(['role' => 'user']);

        // Create categories
        $skd = Category::create([
            'name' => 'SKD (Seleksi Kompetensi Dasar)',
            'description' => 'Seleksi Kompetensi Dasar - Tes Wawasan Kebangsaan, Tes Intelegensia Umum, dan Tes Karakteristik Pribadi',
        ]);

        $skb = Category::create([
            'name' => 'SKB (Seleksi Kompetensi Bidang)',
            'description' => 'Seleksi Kompetensi Bidang sesuai dengan posisi yang dilamar',
        ]);

        // Create packages
        $packageSKD = Package::create([
            'name' => 'Paket SKD Lengkap',
            'description' => 'Paket tryout lengkap untuk Seleksi Kompetensi Dasar CPNS meliputi TWK, TIU, dan TKP',
            'price' => 49000,
            'duration_text' => '1 Bulan',
            'duration_days' => 30,
            'total_questions' => 100,
            'time_limit_minutes' => 120,
            'is_active' => true,
        ]);

        $packageSKB = Package::create([
            'name' => 'Paket SKB Persiapan',
            'description' => 'Paket tryout untuk Seleksi Kompetensi Bidang dengan materi spesifik bidang',
            'price' => 59000,
            'duration_text' => '1.5 Bulan',
            'duration_days' => 45,
            'total_questions' => 80,
            'time_limit_minutes' => 90,
            'is_active' => true,
        ]);

        $packageCombo = Package::create([
            'name' => 'Paket Combo SKD + SKB',
            'description' => 'Paket lengkap SKD dan SKB untuk persiapan CPNS yang komprehensif',
            'price' => 99000,
            'duration_text' => '3 Bulan',
            'duration_days' => 90,
            'total_questions' => 200,
            'time_limit_minutes' => 240,
            'is_active' => true,
        ]);

        // Create SKD Questions and Answers
        $skdQuestions = [
            [
                'number' => 1,
                'text' => 'Pancasila sebagai dasar negara Indonesia memiliki lima sila. Sila pertama Pancasila adalah:',
                'answers' => [
                    ['option' => 'A', 'text' => 'Ketuhanan Yang Maha Esa', 'correct' => true],
                    ['option' => 'B', 'text' => 'Kemanusiaan yang adil dan beradab', 'correct' => false],
                    ['option' => 'C', 'text' => 'Persatuan Indonesia', 'correct' => false],
                    ['option' => 'D', 'text' => 'Kerakyatan yang dipimpin oleh hikmat kebijaksanaan', 'correct' => false],
                    ['option' => 'E', 'text' => 'Keadilan sosial bagi seluruh rakyat Indonesia', 'correct' => false],
                ],
                'explanation' => 'Sila pertama Pancasila adalah "Ketuhanan Yang Maha Esa" yang mencerminkan keyakinan negara Indonesia atas keberadaan Tuhan Yang Maha Esa.',
            ],
        ];

        // Insert initial SKD Questions
        foreach ($skdQuestions as $questionData) {
            $question = Question::create([
                'package_id' => $packageSKD->id,
                'category_id' => $skd->id,
                'question_text' => $questionData['text'],
                'explanation' => $questionData['explanation'],
                'number' => $questionData['number'],
            ]);

            foreach ($questionData['answers'] as $answerData) {
                Answer::create([
                    'question_id' => $question->id,
                    'option' => $answerData['option'],
                    'answer_text' => $answerData['text'],
                    'is_correct' => $answerData['correct'],
                ]);
            }
        }

        // Add more SKD questions to reach 100 questions
        for ($i = 2; $i <= 100; $i++) {
            $question = Question::create([
                'package_id' => $packageSKD->id,
                'category_id' => $skd->id,
                'question_text' => "Pertanyaan nomor {$i}: Soal mengenai wawasan kebangsaan, pemahaman konstitusi, intelegensia umum, dan karakteristik pribadi?",
                'explanation' => 'Penjelasan soal ini membahas konsep penting yang diperlukan untuk seleksi CPNS.',
                'number' => $i,
            ]);

            $answers = ['A', 'B', 'C', 'D', 'E'];
            foreach ($answers as $idx => $option) {
                Answer::create([
                    'question_id' => $question->id,
                    'option' => $option,
                    'answer_text' => "Pilihan jawaban {$option}",
                    'is_correct' => $idx === 0,
                ]);
            }
        }

        // Add SKB Questions
        for ($i = 1; $i <= 80; $i++) {
            $question = Question::create([
                'package_id' => $packageSKB->id,
                'category_id' => $skb->id,
                'question_text' => "Soal Kompetensi Bidang nomor {$i}: Pertanyaan terkait keahlian dan kompetensi khusus sesuai bidang posisi",
                'explanation' => 'Penjelasan soal ini membahas kompetensi spesifik bidang pekerjaan.',
                'number' => $i,
            ]);

            $answers = ['A', 'B', 'C', 'D', 'E'];
            foreach ($answers as $idx => $option) {
                Answer::create([
                    'question_id' => $question->id,
                    'option' => $option,
                    'answer_text' => "Opsi jawaban {$option}",
                    'is_correct' => $idx === 2,
                ]);
            }
        }
    }
}
