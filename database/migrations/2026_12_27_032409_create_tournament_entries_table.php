<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('tournament_entries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
        $table->foreignId('player_id')->nullable()->constrained('players')->cascadeOnDelete();
        $table->foreignId('coach_id')->nullable()->constrained('coaches')->cascadeOnDelete();
        $table->string('booking_ref')->unique();
        $table->enum('entry_mode', ['solo', 'team'])->default('solo');
        $table->string('team_name')->nullable();
        $table->text('team_members')->nullable();
        $table->decimal('amount_paid', 8, 2);
        $table->string('payment_method')->default('FPX Online Banking');
        $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tournament_entries');
}
};
