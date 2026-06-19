<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ticket_statuses')->insert([
            ['name' => 'Aberto', 'color' => '#FFA500', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Em Tratamento', 'color' => '#3498DB', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fechado', 'color' => '#2ECC71', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
