<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 20)->unique();
            $table->string('subject');
            $table->foreignId('type_id')->constrained('ticket_types');
            $table->text('cc_emails')->nullable();
            $table->foreignId('status_id')->default(1)->constrained('ticket_statuses');
            $table->foreignId('assigned_operator_id')->nullable()->constrained('contacts');
            $table->foreignId('entity_id')->constrained('entities');
            $table->foreignId('created_by_id')->constrained('contacts');
            $table->foreignId('inbox_id')->constrained('inboxes');
            $table->timestamps();

            $table->index('ticket_number');
            $table->index('status_id');
            $table->index('entity_id');
            $table->index('inbox_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
