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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('users')->onDelete('restrict');
            $table->foreignId('id_kasir')->constrained('users')->onDelete('restrict');
            $table->string('nomor_order')->unique();
            $table->integer('nomor_meja')->nullable();
            $table->enum('jenis_pesanan', ['dine in', 'takeaway', 'online']);
            $table->enum('metode_pembayaran', ['Cash', 'Qris'])->nullable();
            $table->enum('status', ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'])->default('Baru');
            $table->decimal('subtotal', 8,2);
            $table->decimal('service_charge', 8,2)->default(0);
            $table->decimal('pajak', 8,2)->default(0);
            $table->decimal('total', 8,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
