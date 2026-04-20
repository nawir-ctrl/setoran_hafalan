<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('jenis_hafalans')) {
            Schema::create('jenis_hafalans', function (Blueprint $table) {
                $table->id();
                $table->string('nama')->unique();
                $table->string('slug')->unique();
                $table->boolean('is_quran')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_hafalans');
    }
};
