<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            });
        }

        if (Schema::hasTable('setoran')) {
            Schema::table('setoran', function (Blueprint $table) {
                if (! Schema::hasColumn('setoran', 'jenis_hafalan_id')) {
                    $table->foreignId('jenis_hafalan_id')->nullable()->after('pembina_id')->constrained('jenis_hafalans')->nullOnDelete();
                }

                if (! Schema::hasColumn('setoran', 'materi')) {
                    $table->string('materi')->nullable()->after('ayat_sampai');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('setoran') && Schema::hasColumn('setoran', 'jenis_hafalan_id')) {
            Schema::table('setoran', function (Blueprint $table) {
                $table->dropConstrainedForeignId('jenis_hafalan_id');
            });
        }

        if (Schema::hasTable('setoran') && Schema::hasColumn('setoran', 'materi')) {
            Schema::table('setoran', function (Blueprint $table) {
                $table->dropColumn('materi');
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
            });
        }
    }
};
