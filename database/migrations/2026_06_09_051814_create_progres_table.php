<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres', function (Blueprint $table) {
            $table->id('id_progres');
            $table->unsignedBigInteger('id_member');
            $table->date('tanggal');
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres');
    }
};