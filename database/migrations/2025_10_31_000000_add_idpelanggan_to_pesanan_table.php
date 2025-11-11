<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('pesanan', 'idpelanggan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->unsignedBigInteger('idpelanggan')->nullable()->after('meja');
            });
        }
        try {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->foreign('idpelanggan')->references('idpelanggan')->on('pelanggan')->onDelete('cascade');
            });
        } catch (\Throwable $e) {
            // ignore if already exists
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pesanan', 'idpelanggan')) {
            try {
                Schema::table('pesanan', function (Blueprint $table) {
                    $table->dropForeign(['idpelanggan']);
                });
            } catch (\Throwable $e) {
                // ignore if not exists
            }
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('idpelanggan');
            });
        }
    }
};


