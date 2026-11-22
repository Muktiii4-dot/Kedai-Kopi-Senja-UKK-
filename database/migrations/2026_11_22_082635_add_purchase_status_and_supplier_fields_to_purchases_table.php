
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('pending')
                ->after('total_pembelian');

            $table->string('supplier_nama')
                ->nullable()
                ->after('status');

            $table->string('supplier_ref')
                ->nullable()
                ->after('supplier_nama');

            $table->string('sumber_harga', 20)
                ->default('manual')
                ->after('supplier_ref');

            $table->timestamp('received_at')
                ->nullable()
                ->after('catatan');

            $table->timestamp('cancelled_at')
                ->nullable()
                ->after('received_at');
        });
    }

    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'supplier_nama',
                'supplier_ref',
                'sumber_harga',
                'received_at',
                'cancelled_at',
            ]);
        });
    }
};
