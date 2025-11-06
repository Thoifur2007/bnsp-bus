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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nomor_identitas', 16);
            $table->string('no_hp', 15);
            $table->enum('kelas_penumpang', ['Ekonomi', 'Bisnis', 'Eksekutif']);
            $table->date('tanggal_keberangkatan');
            $table->unsignedTinyInteger('jumlah_penumpang');
            $table->unsignedTinyInteger('jumlah_lansia')->default(0);
             $table->bigInteger('total_bayar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
