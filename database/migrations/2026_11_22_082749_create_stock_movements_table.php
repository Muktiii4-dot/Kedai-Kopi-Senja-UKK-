
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_bahan')
                ->constrained('ingredients')
                ->restrictOnDelete();

            $table->foreignId('id_pembelian')
                ->nullable()
                ->constrained('purchases')
                ->restrictOnDelete();

            $table->foreignId('id_purchase_detail')
                ->nullable()
                ->constrained('purchase_details')
                ->restrictOnDelete();

            $table->string('tipe', 30);

            $table->decimal('jumlah', 14, 3);

            $table->decimal('stok_sebelum', 14, 3);

            $table->decimal('stok_sesudah', 14, 3);

            $table->string('satuan_dasar', 10);

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(
                'id_purchase_detail',
                'stock_movements_purchase_detail_unique'
            );

            $table->index(['id_bahan', 'created_at']);
            $table->index(['tipe', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};