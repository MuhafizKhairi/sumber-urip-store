<?php

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to the login page', function () {
    $this->get(route('pengeluaran.index'))->assertRedirect(route('login'));
});

it('lists expenses for the selected month with their total', function () {
    $this->actingAs(User::factory()->create());

    Expense::factory()->create(['name' => 'Listrik bulan ini', 'amount' => 120000, 'month' => '2026-12']);
    Expense::factory()->create(['name' => 'Bersihkan filter', 'amount' => 5000, 'month' => '2026-12']);
    Expense::factory()->create(['name' => 'Listrik bulan lalu', 'amount' => 90000, 'month' => '2026-11']);

    $this->get(route('pengeluaran.index', ['month' => '2026-12']))
        ->assertOk()
        ->assertSee('Listrik bulan ini')
        ->assertSee('Bersihkan filter')
        ->assertSee('Desember 2026')
        ->assertSee('Rp 125.000')
        ->assertDontSee('Listrik bulan lalu');
});

it('opens the month picker with the selected month on the create form', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('pengeluaran.create', ['month' => '2026-11']))
        ->assertOk()
        ->assertSee('November 2026')
        ->assertSee('name="month"', false)
        ->assertSee('value="2026-11"', false);
});

it('creates an expense for a previous month', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('pengeluaran.store'), [
        'name' => 'Gaji pegawai',
        'amount' => 500000,
        'month' => '2026-11',
    ])->assertRedirect(route('pengeluaran.index', ['month' => '2026-11']));

    $this->assertDatabaseHas('expenses', [
        'name' => 'Gaji pegawai',
        'amount' => 500000,
        'month' => '2026-11',
    ]);
});

it('rejects an expense with invalid input', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('pengeluaran.store'), [
        'name' => '',
        'amount' => -1,
        'month' => '2026-13',
    ])->assertSessionHasErrors(['name', 'amount', 'month']);

    $this->assertDatabaseCount('expenses', 0);
});

it('updates an expense', function () {
    $this->actingAs(User::factory()->create());
    $expense = Expense::factory()->create(['name' => 'Listrik bulanan', 'amount' => 120000, 'month' => '2026-12']);

    $this->put(route('pengeluaran.update', $expense), [
        'name' => 'Listrik & air',
        'amount' => 150000,
        'month' => '2026-11',
    ])->assertRedirect(route('pengeluaran.index', ['month' => '2026-11']));

    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'name' => 'Listrik & air',
        'amount' => 150000,
        'month' => '2026-11',
    ]);
});

it('deletes an expense', function () {
    $this->actingAs(User::factory()->create());
    $expense = Expense::factory()->create(['month' => '2026-11']);

    $this->delete(route('pengeluaran.destroy', $expense))
        ->assertRedirect(route('pengeluaran.index', ['month' => '2026-11']));

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});
