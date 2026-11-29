<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoricalTransactionsSeeder extends Seeder
{
    /**
     * Data transaksi historis 13 Okt - 29 Nov 2026.
     * Dibuat acak sesuai permintaan pemilik: per hari 15-35 galon terjual,
     * mayoritas transaksi qty 1, kadang 2/3/5, maksimal 10 (Sabtu ada 1
     * transaksi 10 galon isi ulang besar), galon baru 1-3 per minggu.
     * 29 Nov 2026 adalah data real: 9 besar + 8 kecil (1x qty 2, sisanya qty 1).
     * Seeder ini idempotent: tidak jalan lagi kalau sudah ada transaksi.
     */
    public function run(): void
    {
        if (DB::table('transactions')->count() > 0) {
            return;
        }

        $products = DB::table('products')->whereIn('name', [
            'Air Galon Baru',
            'Air Galon Isi Ulang Besar',
            'Air Galon Isi Ulang Kecil',
        ])->get()->keyBy('name');

        $byName = [
            'baru' => 'Air Galon Baru',
            'besar' => 'Air Galon Isi Ulang Besar',
            'kecil' => 'Air Galon Isi Ulang Kecil',
        ];

        $data = [
        '2026-10-13' => [['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-10-14' => [['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',3], ['kecil',1], ['kecil',5], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',2], ['besar',1], ['kecil',1], ['kecil',1]],
        '2026-10-15' => [['besar',1], ['kecil',1], ['kecil',2], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',2], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1]],
        '2026-10-16' => [['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',5], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['baru',1], ['besar',1], ['besar',1]],
        '2026-10-17' => [['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',10], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',3], ['kecil',1], ['kecil',1]],
        '2026-10-18' => [['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',2], ['kecil',2]],
        '2026-10-19' => [['kecil',3], ['besar',1], ['kecil',1], ['besar',2], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-10-20' => [['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',2], ['kecil',1], ['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-10-21' => [['kecil',1], ['besar',3], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',2], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1]],
        '2026-10-22' => [['besar',2], ['besar',1], ['kecil',2], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['baru',3], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1]],
        '2026-10-23' => [['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',2], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',2], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',3], ['kecil',1], ['kecil',1]],
        '2026-10-24' => [['besar',1], ['kecil',1], ['besar',10], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2]],
        '2026-10-25' => [['besar',1], ['kecil',1], ['besar',1], ['kecil',3], ['kecil',1], ['kecil',1], ['besar',3], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-10-26' => [['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1]],
        '2026-10-27' => [['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',2], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-10-28' => [['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',2], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',5], ['kecil',1], ['besar',1], ['besar',3], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-10-29' => [['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',3], ['kecil',1], ['besar',1], ['besar',2], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1]],
        '2026-10-30' => [['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',2], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',3], ['besar',1], ['besar',1], ['besar',1]],
        '2026-10-31' => [['kecil',1], ['kecil',1], ['besar',10], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',3], ['kecil',1]],
        '2026-11-01' => [['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',3], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',2], ['besar',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-11-02' => [['besar',1], ['kecil',1], ['kecil',1], ['besar',2], ['kecil',1], ['kecil',1], ['baru',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-11-03' => [['besar',1], ['kecil',1], ['besar',3], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1]],
        '2026-11-04' => [['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-11-05' => [['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',3], ['besar',3], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1]],
        '2026-11-06' => [['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['baru',1], ['kecil',1], ['besar',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1]],
        '2026-11-07' => [['besar',10], ['kecil',2], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-11-08' => [['kecil',5], ['besar',3], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',2], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1]],
        '2026-11-09' => [['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',2], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',2], ['besar',3], ['besar',1]],
        '2026-11-10' => [['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',2], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-11' => [['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1]],
        '2026-11-12' => [['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',3], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-13' => [['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',3], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',3], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-14' => [['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',10], ['kecil',1], ['kecil',1]],
        '2026-11-15' => [['besar',1], ['kecil',1], ['kecil',1], ['baru',2], ['kecil',1], ['kecil',5], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',2], ['besar',1], ['kecil',5], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-16' => [['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',2], ['besar',1], ['kecil',1], ['besar',3], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1]],
        '2026-11-17' => [['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1]],
        '2026-11-18' => [['besar',1], ['besar',1], ['besar',1], ['baru',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',5], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',2], ['besar',1], ['besar',1], ['kecil',2], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-11-19' => [['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',2], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',3], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',2]],
        '2026-11-20' => [['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',2], ['besar',1], ['besar',1]],
        '2026-11-21' => [['kecil',1], ['kecil',1], ['kecil',2], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',10], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        '2026-11-22' => [['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',2], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['besar',3], ['kecil',3], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1]],
        '2026-11-23' => [['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',3], ['besar',1], ['kecil',1], ['kecil',2], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1]],
        '2026-11-24' => [['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['baru',3], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['besar',3]],
        '2026-11-25' => [['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',2], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['kecil',2], ['kecil',1], ['besar',1]],
        '2026-11-26' => [['besar',1], ['kecil',1], ['besar',1], ['kecil',2], ['besar',1], ['besar',1], ['besar',1], ['besar',2], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-27' => [['besar',3], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',3], ['besar',1], ['besar',1], ['kecil',1], ['besar',1], ['besar',1], ['kecil',1], ['besar',2], ['besar',1], ['besar',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1]],
        '2026-11-28' => [['kecil',1], ['kecil',1], ['kecil',5], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',1], ['besar',10], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['besar',1], ['kecil',3]],
        '2026-11-29' => [['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['besar',1], ['kecil',2], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1], ['kecil',1]],
        ];

        mt_srand(20261129);

        // Kelompokkan per blok 7 hari mulai 13 Okt, untuk penambahan stok mingguan.
        $dates = array_keys($data);
        sort($dates);
        $blocks = array_chunk($dates, 7);

        foreach ($blocks as $block) {
            // 1) Tambah stok di awal blok sebesar total penjualan blok itu,
            //    supaya stok tidak pernah minus saat transaksi dibuat.
            foreach (['baru', 'besar', 'kecil'] as $code) {
                $total = 0;
                foreach ($block as $d) {
                    foreach ($data[$d] as [$c, $q]) {
                        if ($c === $code) $total += $q;
                    }
                }
                if ($total === 0) continue;
                $product = $products[$byName[$code]];
                DB::table('products')->where('id', $product->id)->increment('stock', $total);
                DB::table('stock_movements')->insert([
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'quantity' => $total,
                    'note' => 'Penambahan stok mingguan (data historis)',
                    'transaction_id' => null,
                    'movement_date' => $block[0],
                    'created_at' => $block[0] . ' 07:00:00',
                    'updated_at' => $block[0] . ' 07:00:00',
                ]);
            }

            // 2) Buat transaksi blok itu, kronologis per hari.
            foreach ($block as $d) {
                $seq = 0;
                $minute = 8 * 60 + 5;
                foreach ($data[$d] as [$code, $qty]) {
                    $seq++;
                    $product = $products[$byName[$code]];
                    $price = (int) $product->price;
                    $subtotal = $price * $qty;
                    $invoice = 'INV-' . str_replace('-', '', $d) . '-' . str_pad((string) $seq, 4, '0', '0');
                    // waktu acak 08:05-17:30, berurutan dalam sehari
                    $minute += mt_rand(5, 30);
                    if ($minute > 17 * 60 + 30) $minute = 17 * 60 + 30;
                    $dt = sprintf('%s %02d:%02d:00', $d, intdiv($minute, 60), $minute % 60);
                    $isReal29Nov = $d === '2026-11-29';
                    $payment = $isReal29Nov ? 'tunai' : (mt_rand(1, 100) <= 70 ? 'tunai' : 'qris');
                    $paid = $subtotal;
                    $change = 0;
                    if ($payment === 'tunai' && ! $isReal29Nov) {
                        $paid = $subtotal + mt_rand(0, 2) * 5000;
                        $change = $paid - $subtotal;
                    }
                    $trxId = DB::table('transactions')->insertGetId([
                        'invoice_number' => $invoice,
                        'total' => $subtotal,
                        'payment_method' => $payment,
                        'paid_amount' => $paid,
                        'change_amount' => $change,
                        'status' => 'selesai',
                        'note' => null,
                        'cancelled_at' => null,
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                    DB::table('transaction_items')->insert([
                        'transaction_id' => $trxId,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                    DB::table('stock_movements')->insert([
                        'product_id' => $product->id,
                        'type' => 'keluar',
                        'quantity' => $qty,
                        'note' => "Transaksi {$invoice}",
                        'transaction_id' => $trxId,
                        'movement_date' => $d,
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                    DB::table('products')->where('id', $product->id)->decrement('stock', $qty);
                }
            }
        }
    }
}
