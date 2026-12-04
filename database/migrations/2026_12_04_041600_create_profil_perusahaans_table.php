<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('profil_perusahaan')) {
            Schema::create('profil_perusahaan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_perusahaan');
                $table->string('tagline')->nullable();
                $table->text('tentang');
                $table->string('alamat')->nullable();
                $table->string('telepon')->nullable();
                $table->string('email')->nullable();
                $table->string('visi')->nullable();
                $table->text('misi')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel agar data tetap aman.
    }
};