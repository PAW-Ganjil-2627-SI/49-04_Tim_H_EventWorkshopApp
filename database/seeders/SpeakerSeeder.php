<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpeakerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('speakers')->insert([
            [
                'nama' => 'Dewi Indah Apriliana',
                'email' => 'dewi@example.com',
                'telepon' => '081234567890',
                'keahlian' => 'UI/UX Design',
                'institusi' => 'Telkom University',
                'portofolio' => null,
            ],
            [
                'nama' => 'Alisha Maharani',
                'email' => 'alisha@example.com',
                'telepon' => '081234567891',
                'keahlian' => 'Web Development',
                'institusi' => 'Telkom University',
                'portofolio' => null,
            ],
            [
                'nama' => 'Jasmine Nailatus S',
                'email' => 'mimin@example.com',
                'telepon' => null,
                'keahlian' => 'Data Analytics',
                'institusi' => 'Telkom University',
                'portofolio' => null,
            ],
        ]);
    }
}