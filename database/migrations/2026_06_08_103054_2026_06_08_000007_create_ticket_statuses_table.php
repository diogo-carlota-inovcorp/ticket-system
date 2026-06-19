<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color', 7)->default('#000000');
            $table->timestamps();
        });

        DB::table('ticket_statuses')->insert([
            ['name' => 'Aberto', 'color' => '#FFA500', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Em Tratamento', 'color' => '#3498DB', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fechado', 'color' => '#2ECC71', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_statuses');
    }
};
