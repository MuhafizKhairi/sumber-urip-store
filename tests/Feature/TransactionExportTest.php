<?php

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());

    Transaction::create([
        'invoice_number' => 'INV-DALAM',
        'total' => 15000,
        'payment_method' => 'tunai',
        'paid_amount' => 20000,
        'change_amount' => 5000,
        'status' => 'selesai',
        'created_at' => '2026-11-10 09:00:00',
    ]);

    Transaction::create([
        'invoice_number' => 'INV-LUAR',
        'total' => 99000,
        'payment_method' => 'tunai',
        'paid_amount' => 99000,
        'change_amount' => 0,
        'status' => 'selesai',
        'created_at' => '2026-11-20 09:00:00',
    ]);
});

it('exports transactions within the selected date range as csv', function () {
    $response = $this->get(route('transaksi.export', [
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-15',
        'format' => 'csv',
    ]));

    $response->assertOk();
    expect($response->headers->get('content-disposition'))
        ->toContain('transaksi-2026-11-01-2026-11-15.csv');

    $content = $response->streamedContent();
    expect($content)->toContain('INV-DALAM')->not->toContain('INV-LUAR');
});

it('exports transactions within the selected date range as excel', function () {
    $response = $this->get(route('transaksi.export', [
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'format' => 'excel',
    ]));

    $response->assertOk();
    expect($response->headers->get('content-disposition'))
        ->toContain('transaksi-2026-11-01-2026-11-30.xlsx');

    expect($response->streamedContent())->toStartWith('PK');
});
