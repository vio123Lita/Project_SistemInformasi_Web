<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kucings', function (Blueprint $table) {
        $table->id();
        $table->string("nama_kucing");
        $table->string("ras");
        $table->string("jenis_kelamin");
        $table->string("nama_pemilik");
        $table->string("kontak_pemilik");
        $table->string("status_vaksin");
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kucings');
    }
};
