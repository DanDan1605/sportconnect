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
    Schema::table('coaches', function (Blueprint $table) {
        $table->enum('skill_tier', ['Beginner', 'Intermediate', 'Advanced', 'National'])
              ->default('Advanced')
              ->after('sport_specialty');
    });
}

public function down(): void
{
    Schema::table('coaches', function (Blueprint $table) {
        $table->dropColumn('skill_tier');
    });
}
};
