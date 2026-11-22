<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Pesanan dari aplikasi Android tidak punya kasir, jadi id_kasir harus boleh NULL.
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('id_kasir')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('id_kasir')->nullable(false)->change();
        });
    }
};