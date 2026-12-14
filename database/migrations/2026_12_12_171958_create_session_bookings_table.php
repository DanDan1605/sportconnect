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
    Schema::create('session_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sports_session_id')->constrained()->cascadeOnDelete();
        $table->foreignId('player_id')->nullable()->constrained('players')->cascadeOnDelete();
        $table->foreignId('coach_id')->nullable()->constrained('coaches')->cascadeOnDelete();
        $table->enum('joined_as', ['player', 'coach'])->default('player');
        $table->string('booking_ref')->unique();
        $table->decimal('amount_paid', 8, 2);
        $table->string('payment_method')->default('FPX Online Banking');
        $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_bookings');
    }
};
