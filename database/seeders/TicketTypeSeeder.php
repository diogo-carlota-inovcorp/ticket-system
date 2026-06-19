<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ticket_types')->insert([
            ['name' => 'Dúvida', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Problema', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Solicitação', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Reclamação', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
