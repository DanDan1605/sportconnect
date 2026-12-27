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
        $table->text('certification_note')->nullable()->after('is_verified');
        $table->string('certificate_path')->nullable()->after('certification_note');
    });
}

public function down(): void
{
    Schema::table('coaches', function (Blueprint $table) {
        $table->dropColumn(['certification_note', 'certificate_path']);
    });
}
};
