<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->enum('metode_bayar', ['cash', 'transfer', 'qris'])->nullable()->after('absensi');
            $table->decimal('nominal_bayar', 10, 2)->nullable()->after('metode_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->dropColumn(['metode_bayar', 'nominal_bayar']);
        });
    }
};