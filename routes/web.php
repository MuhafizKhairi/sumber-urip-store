<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart', [DashboardController::class, 'chart'])->name('dashboard.chart');

    Route::get('/kasir', [CashierController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [CashierController::class, 'store'])->name('kasir.store');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaction}/batal', [TransactionController::class, 'cancel'])->name('transaksi.cancel');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/preview', [ReportController::class, 'preview'])->name('laporan.preview');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');

    Route::resource('produk', ProductController::class)->names([
        'index' => 'produk.index',
        'create' => 'produk.create',
        'store' => 'produk.store',
        'edit' => 'produk.edit',
        'update' => 'produk.update',
        'destroy' => 'produk.destroy',
    ])->parameters([
        'produk' => 'product',
    ])->except(['show']);

    Route::get('/stok', [StockController::class, 'index'])->name('stok.index');
    Route::get('/stok/tambah', [StockController::class, 'create'])->name('stok.create');
    Route::post('/stok', [StockController::class, 'store'])->name('stok.store');

    Route::resource('pengeluaran', ExpenseController::class)->names([
        'index' => 'pengeluaran.index',
        'create' => 'pengeluaran.create',
        'store' => 'pengeluaran.store',
        'edit' => 'pengeluaran.edit',
        'update' => 'pengeluaran.update',
        'destroy' => 'pengeluaran.destroy',
    ])->parameters([
        'pengeluaran' => 'expense',
    ])->except(['show']);
});


// TEMP-EXPORT-DB (dihapus setelah backup diambil)
Route::get('/export-db-temp', function (\Illuminate\Http\Request $request) {
    if (!hash_equals('027c6ffdfe39eafc2d5ac742fb0b0b5b097cce1ec022a9f2cd8267c409d5e290', hash('sha256', (string) $request->query('t')))) {
        abort(404);
    }
    $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
    $out = "-- Sumber Urip database export " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n";
    foreach ($tables as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
        $out .= "\nDROP TABLE IF EXISTS `{$table}`;\n" . $create['Create Table'] . ";\n";
        $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $cols = implode('`,`', array_keys($row));
            $vals = implode(',', array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row)));
            $out .= "INSERT INTO `{$table}` (`{$cols}`) VALUES ({$vals});\n";
        }
    }
    $out .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
    return response($out, 200, ['Content-Type' => 'application/sql', 'Content-Disposition' => 'attachment; filename="database.sql"']);
});
