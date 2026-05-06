<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Major;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            ['name' => 'Geologi Pertambangan', 'alias' => 'GP'],
            ['name' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'alias' => 'TJKT'],
            ['name' => 'Pengembangan Perangkat Lunak dan Gim', 'alias' => 'PPLG'],
            ['name' => 'Teknik Elektronika Industri', 'alias' => 'TEI'],
            ['name' => 'Teknik Pengolahan Migas & Petrokimia', 'alias' => 'TPMP'],
            ['name' => 'Teknik Kendaraan Ringan', 'alias' => 'TKR'],
            ['name' => 'Multimedia', 'alias' => 'MM'],
            ['name' => 'Usaha Perjalanan Wisata', 'alias' => 'UPW'],
        ];

        foreach ($majors as $major) {
            Major::create($major);
        }
    }
}