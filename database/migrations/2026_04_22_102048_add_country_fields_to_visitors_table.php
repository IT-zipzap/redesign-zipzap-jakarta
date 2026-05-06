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
        Schema::table('visitors', function (Blueprint $blueprint) {
            $blueprint->string('country', 100)->nullable()->after('ip_address');
            $blueprint->string('country_code', 10)->nullable()->after('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['country', 'country_code']);
        });
    }
};
