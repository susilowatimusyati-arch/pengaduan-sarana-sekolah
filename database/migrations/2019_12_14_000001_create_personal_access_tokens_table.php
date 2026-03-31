<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('pengaduans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pelapor');
        $table->string('kelas');
        $table->string('jenis_sarana');
        $table->string('lokasi');
        $table->text('deskripsi_masalah');
        $table->enum('status', ['Pending', 'Diproses', 'Selesai'])->default('Pending');
        $table->timestamps();
    });
}
};
