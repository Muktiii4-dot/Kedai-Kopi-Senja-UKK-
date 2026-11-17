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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan')->unique();
            $table->string('satuan_dasar');
            $table->decimal('stok', 12,2)->default(0);
            $table->decimal('stok_minimum', 12,2)->default(0);
            $table->decimal('harga_satuan', 12,4);
            $table->date('harga_supplier_terakhir_update')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
