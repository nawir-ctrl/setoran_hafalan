<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('setoran')) {
            Schema::table('setoran', function (Blueprint $table) {
                if (Schema::hasColumn('setoran', 'surah')) {
                    $table->string('surah')->nullable()->change();
                }

                if (Schema::hasColumn('setoran', 'ayat_dari')) {
                    $table->integer('ayat_dari')->nullable()->change();
                }

                if (Schema::hasColumn('setoran', 'ayat_sampai')) {
                    $table->integer('ayat_sampai')->nullable()->change();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('setoran')) {
            Schema::table('setoran', function (Blueprint $table) {
                if (Schema::hasColumn('setoran', 'surah')) {
                    $table->string('surah')->nullable(false)->change();
                }

                if (Schema::hasColumn('setoran', 'ayat_dari')) {
                    $table->integer('ayat_dari')->nullable(false)->change();
                }

                if (Schema::hasColumn('setoran', 'ayat_sampai')) {
                    $table->integer('ayat_sampai')->nullable(false)->change();
                }
            });
        }
    }
};
