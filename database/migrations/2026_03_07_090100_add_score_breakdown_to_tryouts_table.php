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
        Schema::table('tryouts', function (Blueprint $table) {
            $table->unsignedInteger('twk_score')->default(0)->after('unanswered');
            $table->unsignedInteger('tiu_score')->default(0)->after('twk_score');
            $table->unsignedInteger('tkp_score')->default(0)->after('tiu_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tryouts', function (Blueprint $table) {
            $table->dropColumn(['twk_score', 'tiu_score', 'tkp_score']);
        });
    }
};
