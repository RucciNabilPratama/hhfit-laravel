<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_member');
            $table->string('kode_transaksi', 30)->unique();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('metode_bayar', ['QRIS', 'Transfer Bank', 'Cash'])->default('QRIS');
            $table->string('bukti_bayar', 255)->nullable();
            $table->enum('status', ['pending', 'menunggu_verifikasi', 'diterima', 'ditolak'])->default('pending');
            $table->text('alasan_tolak')->nullable();
            $table->text('catatan')->nullable();
            $table->integer('verified_by')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};