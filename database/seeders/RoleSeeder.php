<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'Administrador', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gestor', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Utilizador', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Técnico', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
