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
    Schema::create('sports_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('court_id')->constrained()->cascadeOnDelete();
        $table->foreignId('coach_id')->nullable()->constrained('coaches')->nullOnDelete();
        $table->string('title');
        $table->string('address');
        $table->enum('mode', ['Funplay', 'Skill-Leveled'])->default('Funplay');
        $table->enum('skill_tier', ['Beginner', 'Intermediate', 'Advanced', 'National'])->default('Beginner');
        $table->decimal('price_per_slot', 8, 2);
        $table->unsignedInteger('max_players')->default(8);
        $table->dateTime('session_date');
        $table->enum('status', ['open', 'full', 'completed'])->default('open');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('sports_sessions');
}
};