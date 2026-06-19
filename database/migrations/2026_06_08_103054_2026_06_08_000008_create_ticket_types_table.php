<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        DB::table('ticket_types')->insert([
            ['name' => 'Dúvida', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Problema', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Solicitação', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Reclamação', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_types');
    }
};
