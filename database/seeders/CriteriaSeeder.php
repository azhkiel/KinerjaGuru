<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'code' => 'C1',
                'name' => 'Jumlah jam mengajar',
            ],
            [
                'code' => 'C2',
                'name' => 'Perencanaan & metode ajar',
            ],
            [
                'code' => 'C3',
                'name' => 'Pendidikan dan Sertifikasi',
            ],
            [
                'code' => 'C4',
                'name' => 'Kedisiplinan',
            ],
            [
                'code' => 'C5',
                'name' => 'Siswa memahami materi',
            ],
        ];

        foreach ($data as $item) {
            Criteria::updateOrCreate(
                ['code' => $item['code']], // supaya tidak double
                ['name' => $item['name']]
            );
        }
    }
}
