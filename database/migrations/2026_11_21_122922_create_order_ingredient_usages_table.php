<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_ingredient_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_order')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('id_bahan')->nullable()->constrained('ingredients')->nullOnDelete();
            $table->string('nama_bahan');
            $table->decimal('jumlah', 14, 3);
            $table->string('satuan_dasar', 10);
            $table->timestamps();
            $table->index(['id_order', 'id_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_ingredient_usages');
    }
};
