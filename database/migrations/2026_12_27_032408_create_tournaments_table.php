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
    Schema::create('tournaments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('court_id')->constrained()->cascadeOnDelete();
        $table->foreignId('coach_id')->constrained('coaches')->cascadeOnDelete();
        $table->string('title');
        $table->enum('format', ['Knockout', 'Round Robin', 'League'])->default('Knockout');
        $table->enum('entry_type', ['solo', 'team', 'both'])->default('both');
        $table->enum('skill_tier', ['Open', 'Beginner', 'Intermediate', 'Advanced', 'National'])->default('Open');
        $table->decimal('entry_fee', 8, 2);
        $table->decimal('prize_pool', 10, 2)->default(0);
        $table->unsignedInteger('max_entries')->default(8);
        $table->unsignedInteger('team_size')->nullable();
        $table->dateTime('tournament_date');
        $table->text('rules')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected', 'full', 'completed'])->default('pending');
        $table->text('admin_feedback')->nullable();
        $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamp('verified_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tournaments');
}
};
