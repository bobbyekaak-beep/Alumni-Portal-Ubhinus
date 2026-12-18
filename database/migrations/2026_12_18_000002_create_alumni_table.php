<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('prodi');
            $table->unsignedSmallInteger('angkatan');
            $table->string('posisi')->nullable();
            $table->string('perusahaan')->nullable();
            $table->string('kota')->nullable();
            $table->string('keahlian')->nullable();
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
