<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketCategorySeeder extends Seeder
{
    public function run(): void
    {
        $event = DB::table('events')
            ->where('nama_event', 'Web Development Workshop')
            ->first();

        if (!$event) {
            return;
        }

        $categories = [
            [
                'event_id' => $event->id,
                'tipe_tiket' => 'Early Bird',
                'harga' => 30000,
                'kuota' => 50,
                'benefit' => 'Akses workshop dan sertifikat',
            ],
            [
                'event_id' => $event->id,
                'tipe_tiket' => 'VIP',
                'harga' => 100000,
                'kuota' => 25,
                'benefit' => 'Akses workshop, sertifikat, dan merchandise',
            ],
            [
                'event_id' => $event->id,
                'tipe_tiket' => 'Regular',
                'harga' => 50000,
                'kuota' => 100,
                'benefit' => 'Akses workshop dan sertifikat',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('ticket_categories')->updateOrInsert(
                [
                    'event_id' => $category['event_id'],
                    'tipe_tiket' => $category['tipe_tiket'],
                ],
                array_merge($category, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}


