<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\TeacherScore;

class TeacherScoreSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Raka Aditya Wibisono' => [4, 4, 2, 4, 4],
            'Nadira Putri Anindya' => [3, 3, 3, 4, 4],
            'Fajar Rizky Pratama' => [5, 5, 5, 4, 5],
            'Luh Putri Savitri Dewi' => [2, 2, 1, 2, 3],
            'Aulia Salsabila Ramadhani' => [3, 3, 3, 4, 5],
            'Rizal Ardiansyah Prabowo' => [5, 4, 5, 5, 4],
            'Hafiz Ilham Saputra' => [4, 4, 2, 3, 4],
            'Laras Intan Puspitasari' => [3, 3, 3, 2, 3],
            'Zahra Amalia Nursyifa' => [5, 5, 5, 5, 4],
            'Yoga Fadhillah Rahmad' => [3, 2, 1, 2, 4],
            'Dimas Arya Kurniawan' => [4, 5, 4, 4, 5],
            'Sasha Devina Rahmawati' => [2, 2, 2, 1, 3],
            'Sekar Ayu Maharani' => [3, 3, 2, 3, 2],
            'Reno Bagaskara Adhitama' => [5, 5, 5, 5, 5],
            'Bagas Reza Firmansyah' => [4, 4, 4, 5, 4],
            'Anjani Ratu Mustika' => [1, 1, 1, 1, 2],
            'Kirana Putu Anggraini' => [3, 3, 3, 3, 4],
            'Febrian Adjie Saputro' => [5, 5, 4, 5, 5],
            'Johan Martua Simanjuntak' => [4, 4, 2, 4, 5],
            'Putri Melinda Sari' => [3, 3, 1, 3, 4],
            'Melati Sari Hutapea' => [5, 5, 5, 4, 5],
            'Ardian Fikri Maulana' => [2, 2, 1, 1, 2],
            'Randi Fernando Sitompul' => [3, 4, 4, 3, 4],
            'Mira Ayuning Tyas' => [5, 5, 4, 5, 5],
            'Tiara Monika Pardede' => [3, 3, 3, 4, 3],
            'Hasan Alwi Kurnia' => [4, 5, 4, 4, 4],
            'Samuel Fredy Nababan' => [5, 5, 5, 4, 5],
            'Siti Marwah Zahira' => [2, 1, 1, 1, 3],
            'Evelyn Grace Sitorus' => [4, 4, 4, 3, 5],
            'Rahman Fakhrur Razi' => [5, 5, 5, 5, 5],
            'Jefry Oktavian Gultom' => [3, 2, 2, 3, 3],
            'Nur Aisyah Karimah' => [5, 4, 4, 4, 5],
            'Ruth Marcella Manullang' => [3, 3, 1, 3, 3],
            'Akmal Hidayatullah Idris' => [5, 4, 5, 5, 5],
            'Leonardo Ranto Sihombing' => [4, 4, 2, 3, 4],
            'Syifa Fadilah Ramli' => [3, 2, 1, 1, 3],
            'Claudia Marbun Sinaga' => [5, 5, 5, 4, 5],
            'Farhan Luqman Hakim' => [3, 3, 3, 2, 4],
            'Made Arya Wiradana' => [4, 4, 2, 4, 5],
            'Azzahra Qonita Shafira' => [4, 4, 4, 5, 5],
            'Kadek Ayu Suryani' => [2, 1, 1, 1, 2],
            'Imran Abdul Ghani' => [3, 3, 3, 3, 4],
            'Putu Dewa Mahardika' => [5, 5, 5, 5, 4],
            'Yumna Aisyah Syahira' => [2, 2, 1, 2, 2],
            'Ni Luh Intan Prameswari' => [4, 4, 4, 4, 5],
            'Faisal Dwi Ramadhan' => [3, 3, 2, 3, 3],
            'I Gede Agung Wirawan' => [5, 5, 4, 5, 5],
            'Citra Kurnia Mentari' => [3, 3, 3, 3, 3],
            'Ni Komang Ayu Jayanti' => [5, 4, 4, 5, 5],
            'Galang Satriyo Nugroho' => [3, 2, 1, 2, 2],
            'I Wayan Adi Pramana' => [4, 4, 2, 4, 5],
            'Nabila Cahya Permatasari' => [5, 5, 5, 4, 4],
            'Gusti Ayu Rai Astari' => [3, 3, 3, 4, 4],
            'Rifki Januar Maheswara' => [3, 2, 1, 1, 3],
            'Anak Agung Bagus Wiratmaja' => [5, 5, 5, 5, 5],
            'Aurelia Mentari Pramesuari' => [4, 4, 4, 4, 5],
            'Dion Prasetyo Wikrama' => [2, 1, 1, 2, 2],
            'Indira Maharani Larasati' => [4, 4, 4, 3, 5],
            'Rayan Julio Anggara' => [5, 5, 5, 4, 4],
            'Safira Nadyah Paramita' => [3, 3, 2, 3, 3],
        ];

        foreach ($data as $teacherName => $scores) {
            $teacher = Teacher::where('name', $teacherName)->first();

            if (!$teacher) {
                continue; // safety
            }

            foreach ($scores as $index => $score) {
                TeacherScore::updateOrCreate(
                    [
                        'teacher_id' => $teacher->id,
                        'criteria_id' => $index + 1, // C1–C5
                    ],
                    [
                        'score' => $score
                    ]
                );
            }
        }
    }
}