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
        Schema::create('asets', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori');
            $table->text('spesifikasi')->nullable();
            $table->date('tanggal_beli');
            $table->string('kondisi')->default('baik'); // baik | perlu_servis | rusak
            $table->string('status')->default('aktif'); // aktif | gugur
            $table->foreignId('lokasi_id')->constrained('lokasis')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};
