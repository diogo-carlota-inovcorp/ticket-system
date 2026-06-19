<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InboxSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('inboxes')->insert([
            ['name' => 'Comercial', 'description' => 'Departamento Comercial', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Apoio Técnico', 'description' => 'Suporte Técnico', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Recursos Humanos', 'description' => 'Departamento de RH', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
