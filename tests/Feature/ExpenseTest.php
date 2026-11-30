<?php

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to the login page', function () {
    $this->get(route('pengeluaran.index'))->assertRedirect(route('login'));
});

it('lists monthly expenses with their total', function () {
    $this->actingAs(User::factory()->create());

    Expense::factory()->create(['name' => 'Listrik bulanan', 'amount' => 120000]);
    Expense::factory()->create(['name' => 'Bersihkan filter', 'amount' => 5000]);

    $this->get(route('pengeluaran.index'))
        ->assertOk()
        ->assertSee('Listrik bulanan')
        ->assertSee('Bersihkan filter')
        ->assertSee('Rp 125.000');
});

it('creates an expense', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('pengeluaran.store'), [
        'name' => 'Gaji pegawai',
        'amount' => 500000,
    ])->assertRedirect(route('pengeluaran.index'));

    $this->assertDatabaseHas('expenses', [
        'name' => 'Gaji pegawai',
        'amount' => 500000,
    ]);
});

it('rejects an expense with invalid input', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('pengeluaran.store'), [
        'name' => '',
        'amount' => -1,
    ])->assertSessionHasErrors(['name', 'amount']);

    $this->assertDatabaseCount('expenses', 0);
});

it('updates an expense', function () {
    $this->actingAs(User::factory()->create());
    $expense = Expense::factory()->create(['name' => 'Listrik bulanan', 'amount' => 120000]);

    $this->put(route('pengeluaran.update', $expense), [
        'name' => 'Listrik & air',
        'amount' => 150000,
    ])->assertRedirect(route('pengeluaran.index'));

    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'name' => 'Listrik & air',
        'amount' => 150000,
    ]);
});

it('deletes an expense', function () {
    $this->actingAs(User::factory()->create());
    $expense = Expense::factory()->create();

    $this->delete(route('pengeluaran.destroy', $expense))
        ->assertRedirect(route('pengeluaran.index'));

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});
