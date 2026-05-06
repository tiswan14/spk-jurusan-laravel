<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // IT / LOGIKA
            ['question' => 'Saya menikmati memecahkan masalah logika', 'category' => 'it'],
            ['question' => 'Saya tertarik mencoba teknologi baru', 'category' => 'it'],

            // MESIN / OTOMOTIF
            ['question' => 'Saya suka memahami cara kerja mesin', 'category' => 'mesin'],
            ['question' => 'Saya tertarik memperbaiki sesuatu', 'category' => 'mesin'],

            // ELEKTRONIKA
            ['question' => 'Saya tertarik dengan rangkaian listrik', 'category' => 'elektro'],
            ['question' => 'Saya penasaran bagaimana alat elektronik bekerja', 'category' => 'elektro'],

            // SAINS
            ['question' => 'Saya suka eksperimen atau percobaan', 'category' => 'sains'],
            ['question' => 'Saya tertarik memahami fenomena alam', 'category' => 'sains'],

            // DESAIN / KREATIF
            ['question' => 'Saya suka membuat desain atau karya visual', 'category' => 'desain'],
            ['question' => 'Saya tertarik mengedit foto atau video', 'category' => 'desain'],

            // SOSIAL
            ['question' => 'Saya suka berinteraksi dengan banyak orang', 'category' => 'sosial'],
            ['question' => 'Saya nyaman berbicara di depan umum', 'category' => 'sosial'],
        ];

        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}