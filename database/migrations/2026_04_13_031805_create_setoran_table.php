<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // File: ..._create_setoran_table.php
public function up(): void {
    Schema::create('setoran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('santri_id')->constrained('santri')->onDelete('cascade');
        $table->foreignId('pembina_id')->constrained('pembina')->onDelete('cascade');
        $table->foreignId('jenis_hafalan_id')->nullable();
        $table->date('tanggal');
        $table->string('surah')->nullable();
        $table->integer('ayat_dari')->nullable();
        $table->integer('ayat_sampai')->nullable();
        $table->string('materi')->nullable();
        $table->text('keterangan')->nullable();
        $table->char('nilai', 1); // A, B, C, D
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran');
    }
};
