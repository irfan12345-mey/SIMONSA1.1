<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas_kebun', function (Blueprint $table) {
            $table->id('id_petugas_kebun');
            $table->unsignedBigInteger('id_petugas');
            $table->unsignedBigInteger('id_pemilik');
            $table->unsignedBigInteger('id_kebun')->nullable();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->string('catatan_petugas', 255)->nullable();
            $table->string('catatan_pemilik', 255)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('id_petugas')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
            $table->foreign('id_pemilik')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
            $table->foreign('id_kebun')->references('id_kebun')->on('kebun')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas_kebun');
    }
};
