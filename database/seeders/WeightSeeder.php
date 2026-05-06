<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Weight;
use App\Models\Major;

class WeightSeeder extends Seeder
{
    public function run(): void
    {
        $weights = [
            'PPLG' => [
                'math' => 0.3,
                'english' => 0.2,
                'ipa' => 0.1,
                'it' => 0.3,
                'mesin' => 0.0,
                'desain' => 0.05,
                'sosial' => 0.05,
            ],
            'TJKT' => [
                'math' => 0.25,
                'english' => 0.2,
                'ipa' => 0.15,
                'it' => 0.3,
                'mesin' => 0.05,
                'desain' => 0.0,
                'sosial' => 0.05,
            ],
            'TEI' => [
                'math' => 0.25,
                'english' => 0.1,
                'ipa' => 0.25,
                'it' => 0.1,
                'mesin' => 0.1,
                'desain' => 0.0,
                'sosial' => 0.2,
            ],
            'GP' => [
                'math' => 0.2,
                'english' => 0.1,
                'ipa' => 0.3,
                'it' => 0.0,
                'mesin' => 0.1,
                'desain' => 0.0,
                'sosial' => 0.3,
            ],
            'TPMP' => [
                'math' => 0.2,
                'english' => 0.1,
                'ipa' => 0.35,
                'it' => 0.0,
                'mesin' => 0.1,
                'desain' => 0.0,
                'sosial' => 0.25,
            ],
            'TKR' => [
                'math' => 0.15,
                'english' => 0.05,
                'ipa' => 0.3,
                'it' => 0.0,
                'mesin' => 0.4,
                'desain' => 0.0,
                'sosial' => 0.1,
            ],
            'MM' => [
                'math' => 0.1,
                'english' => 0.2,
                'ipa' => 0.1,
                'it' => 0.1,
                'mesin' => 0.0,
                'desain' => 0.4,
                'sosial' => 0.1,
            ],
            'UPW' => [
                'math' => 0.1,
                'english' => 0.3,
                'ipa' => 0.1,
                'it' => 0.0,
                'mesin' => 0.0,
                'desain' => 0.1,
                'sosial' => 0.4,
            ],
        ];

        foreach ($weights as $alias => $w) {
            $major = Major::where('alias', $alias)->first();

            if ($major) {
                Weight::create([
                    'major_id' => $major->id,
                    ...$w,
                ]);
            }
        }
    }
}