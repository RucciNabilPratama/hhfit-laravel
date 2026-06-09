<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_booking');
            $table->enum('metode', ['Transfer Bank', 'QRIS', 'Cash'])->default('Cash');
            $table->decimal('jumlah', 10, 2)->default(0);
            $table->string('bukti_transfer', 255)->nullable();
            $table->date('tanggal')->nullable();
            $table->enum('status', ['belum', 'menunggu_verifikasi', 'diterima', 'ditolak'])->default('belum');
            $table->text('alasan_tolak')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->integer('verified_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_booking')->references('id_booking')->on('booking')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};