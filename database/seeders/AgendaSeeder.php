<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agenda;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        Agenda::create([
            'agenda_name' => 'Meeting',
            'description' => 'Meeting tugas.',
            'start_date' => '2026-08-14 08:00:00',
            'end_date' => '2026-08-14 10:00:00',
        ]);

        Agenda::create([
            'agenda_name' => 'Merdeka',
            'description' => 'Memperingati Hari Kemerdekaan Indonesia.',
            'start_date' => '2026-08-17 12:41:00',
            'end_date' => '2026-08-18 12:41:00',
        ]);

        Agenda::create([
            'agenda_name' => 'Checkpoint',
            'description' => 'Checkpoint progress.',
            'start_date' => '2026-09-05 09:00:00',
            'end_date' => '2026-09-05 10:00:00',
        ]);

        Agenda::create([
            'agenda_name' => 'Pelatihan Magang',
            'description' => 'Pelatihan pemahaman magang.',
            'start_date' => '2026-08-13 14:02:00',
            'end_date' => '2026-08-13 15:30:00',
        ]);

        Agenda::create([
            'agenda_name' => 'Meeting Progress',
            'description' => 'Membahas perkembangan pekerjaan.',
            'start_date' => '2026-08-13 14:04:00',
            'end_date' => '2026-08-13 15:00:00',
        ]);

        Agenda::create([
            'agenda_name' => 'Agenda Baru',
            'description' => 'agenda baru.',
            'start_date' => '2026-08-13 14:14:00',
            'end_date' => '2026-08-13 16:00:00',
        ]);
    }
}
