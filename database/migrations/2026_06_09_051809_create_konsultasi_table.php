<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id('id_konsultasi');
            $table->unsignedBigInteger('id_member');
            $table->string('subjek', 200)->nullable();
            $table->text('pesan');
            $table->text('balasan')->nullable();
            $table->enum('status', ['pending', 'dibalas'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};