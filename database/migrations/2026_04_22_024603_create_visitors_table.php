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
        Schema::create('visitors', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('ip_address', 45)->index(); // Supports IPv6
            $blueprint->text('user_agent')->nullable();
            $blueprint->string('path')->nullable();
            $blueprint->string('session_id')->nullable()->index();
            $blueprint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
