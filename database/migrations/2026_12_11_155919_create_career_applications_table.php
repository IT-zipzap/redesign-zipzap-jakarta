<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_applications', function (Blueprint $table) {
            $table->id();
            $table->string('posisi');
            $table->string('nama_lengkap');
            $table->string('nama_panggilan');
            $table->text('alamat_domisili');
            $table->string('agama')->nullable();
            $table->string('whatsapp');
            $table->string('email');
            $table->string('sim_c', 10);
            $table->string('kendaraan_pribadi', 10);
            $table->string('laptop_pribadi', 10);
            $table->string('test_strength')->nullable();
            $table->string('test_iq')->nullable();
            $table->string('test_disc')->nullable();
            $table->string('test_personality')->nullable();
            $table->string('test_colorblind')->nullable();
            $table->string('lama_pengalaman');
            $table->string('surat_pengalaman')->nullable();
            $table->string('status')->default('baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_applications');
    }
};
