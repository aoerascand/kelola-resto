<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_items', function (Blueprint $table) {
            $table->id('iditem');
            $table->unsignedBigInteger('idpesanan');
            $table->unsignedBigInteger('idmenu');
            $table->integer('jumlah');
            $table->integer('harga'); // capture price at order time
            $table->timestamps();

            $table->foreign('idpesanan')->references('idpesanan')->on('pesanans')->onDelete('cascade');
            $table->foreign('idmenu')->references('idmenu')->on('menus')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_items');
    }
};


