<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EventWorkshopSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 1. AKUN ADMIN
        // =====================================
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // =====================================
        // 2. AKUN PENGGUNA
        // =====================================
        User::firstOrCreate(
            ['email' => 'pengguna@gmail.com'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make('pengguna123'),
                'role' => 'pengguna',
            ]
        );

        // =====================================
        // 3. DATA EVENT
        // =====================================
        $event1 = DB::table('events')
            ->where('nama_event', 'Web Development Workshop')
            ->first();

        if (!$event1) {
            $eventId1 = DB::table('events')->insertGetId([
                'nama_event' => 'Web Development Workshop',
                'deskripsi' => 'Workshop dasar pengembangan website.',
                'kategori' => 'Teknologi',
                'silabus' => 'HTML, CSS, dan Laravel',
                'durasi_sesi' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $eventId1 = $event1->id;
        }

        // =====================================
        // 4. DATA SPEAKER
        // =====================================
        DB::table('speakers')->updateOrInsert(
            ['email' => 'speaker@example.com'],
            [
                'nama' => 'Andi Pratama',
                'telepon' => '081234567890',
                'keahlian' => 'Web Development',
                'institusi' => 'Tech Academy',
                'portofolio' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // =====================================
        // 5. KATEGORI TIKET
        // =====================================
        DB::table('ticket_categories')->updateOrInsert(
            [
                'event_id' => $eventId1,
                'tipe_tiket' => 'Reguler',
            ],
            [
                'harga' => 50000,
                'kuota' => 100,
                'benefit' => 'Akses workshop dan sertifikat',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}


