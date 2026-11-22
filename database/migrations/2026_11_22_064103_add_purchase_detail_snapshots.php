<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_details', function (Blueprint $table) {
            $table->string('nama_bahan')->nullable()->after('id_bahan');
            $table->string('satuan_dasar', 10)->nullable()->after('jumlah');
            $table->decimal('harga_satuan', 12, 4)->default(0)->after('satuan_dasar');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_details', function (Blueprint $table) {
            $table->dropColumn(['nama_bahan', 'satuan_dasar', 'harga_satuan']);
        });
    }
};
