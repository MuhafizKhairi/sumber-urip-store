<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('transactions')
            ->where('payment_method', 'qris')
            ->update(['payment_method' => 'tunai']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak bisa dikembalikan: transaksi mana saja yang dulu qris
        // sudah tidak bisa dibedakan lagi setelah diubah ke tunai.
    }
};
