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
    Schema::create('court_bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('court_id')->constrained()->cascadeOnDelete();
        $table->foreignId('player_id')->nullable()->constrained('players')->cascadeOnDelete();
        $table->foreignId('coach_id')->nullable()->constrained('coaches')->cascadeOnDelete();
        $table->string('booking_ref')->unique();
        $table->date('booking_date');
        $table->string('start_time', 20);
        $table->unsignedInteger('duration_hours')->default(1);
        $table->decimal('total_price', 8, 2);
        $table->string('payment_method')->default('FPX Online Banking');
        $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('court_bookings');
}
};