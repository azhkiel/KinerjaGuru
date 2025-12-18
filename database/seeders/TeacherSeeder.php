<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            'Raka Aditya Wibisono',
            'Nadira Putri Anindya',
            'Fajar Rizky Pratama',
            'Luh Putri Savitri Dewi',
            'Aulia Salsabila Ramadhani',
            'Rizal Ardiansyah Prabowo',
            'Hafiz Ilham Saputra',
            'Laras Intan Puspitasari',
            'Zahra Amalia Nursyifa',
            'Yoga Fadhillah Rahmad',
            'Dimas Arya Kurniawan',
            'Sasha Devina Rahmawati',
            'Sekar Ayu Maharani',
            'Reno Bagaskara Adhitama',
            'Bagas Reza Firmansyah',
            'Anjani Ratu Mustika',
            'Kirana Putu Anggraini',
            'Febrian Adjie Saputro',
            'Johan Martua Simanjuntak',
            'Putri Melinda Sari',
            'Melati Sari Hutapea',
            'Ardian Fikri Maulana',
            'Randi Fernando Sitompul',
            'Mira Ayuning Tyas',
            'Tiara Monika Pardede',
            'Hasan Alwi Kurnia',
            'Samuel Fredy Nababan',
            'Siti Marwah Zahira',
            'Evelyn Grace Sitorus',
            'Rahman Fakhrur Razi',
            'Jefry Oktavian Gultom',
            'Nur Aisyah Karimah',
            'Ruth Marcella Manullang',
            'Akmal Hidayatullah Idris',
            'Leonardo Ranto Sihombing',
            'Syifa Fadilah Ramli',
            'Claudia Marbun Sinaga',
            'Farhan Luqman Hakim',
            'Made Arya Wiradana',
            'Azzahra Qonita Shafira',
            'Kadek Ayu Suryani',
            'Imran Abdul Ghani',
            'Putu Dewa Mahardika',
            'Yumna Aisyah Syahira',
            'Ni Luh Intan Prameswari',
            'Faisal Dwi Ramadhan',
            'I Gede Agung Wirawan',
            'Citra Kurnia Mentari',
            'Ni Komang Ayu Jayanti',
            'Galang Satriyo Nugroho',
            'I Wayan Adi Pramana',
            'Nabila Cahya Permatasari',
            'Gusti Ayu Rai Astari',
            'Rifki Januar Maheswara',
            'Anak Agung Bagus Wiratmaja',
            'Aurelia Mentari Pramesuari',
            'Dion Prasetyo Wikrama',
            'Indira Maharani Larasati',
            'Rayan Julio Anggara',
            'Safira Nadyah Paramita',
        ];

        foreach ($teachers as $name) {
            Teacher::create(['name' => $name]);
        }
    }
}