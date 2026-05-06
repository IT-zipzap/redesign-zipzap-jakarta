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
        Schema::table('careers', function (Blueprint $table) {
            $table->string('salary')->nullable()->after('location');
            $table->string('employment_type')->default('Penuh Waktu')->after('salary');
            $table->string('experience')->nullable()->after('employment_type');
            $table->string('education')->nullable()->after('experience');
            $table->json('skills')->nullable()->after('education');
            $table->string('company_name')->default('ZipZap Corporation')->after('skills');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->dropColumn(['salary', 'employment_type', 'experience', 'education', 'skills', 'company_name']);
        });
    }
};
