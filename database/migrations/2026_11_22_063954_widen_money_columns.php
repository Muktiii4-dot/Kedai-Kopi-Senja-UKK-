<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->change();
            $table->decimal('service_charge', 12, 2)->default(0)->change();
            $table->decimal('pajak', 12, 2)->default(0)->change();
            $table->decimal('total', 12, 2)->change();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('total_pembelian', 12, 2)->change();
        });

        Schema::table('purchase_details', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 8, 2)->change();
            $table->decimal('service_charge', 8, 2)->default(0)->change();
            $table->decimal('pajak', 8, 2)->default(0)->change();
            $table->decimal('total', 8, 2)->change();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('total_pembelian', 8, 2)->change();
        });

        Schema::table('purchase_details', function (Blueprint $table) {
            $table->decimal('subtotal', 8, 2)->change();
        });
    }
};
