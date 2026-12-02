<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->selectedMonth($request->query('month'));

        $expenses = Expense::query()
            ->where('month', $month)
            ->orderBy('name')
            ->get();

        $monthlyTotal = $expenses->sum('amount');

        return view('expenses.index', compact('expenses', 'monthlyTotal', 'month'));
    }

    public function create(Request $request): View
    {
        $month = $this->selectedMonth($request->query('month'));

        return view('expenses.create', compact('month'));
    }

    public function store(Request $request): RedirectResponse
    {
        $expense = Expense::create($this->validateExpense($request));

        return redirect()
            ->route('pengeluaran.index', ['month' => $expense->month])
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validateExpense($request));

        return redirect()
            ->route('pengeluaran.index', ['month' => $expense->month])
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $month = $expense->month;

        $expense->delete();

        return redirect()
            ->route('pengeluaran.index', ['month' => $month])
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExpense(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:0'],
            'month' => ['required', 'date_format:Y-m'],
        ]);
    }

    private function selectedMonth(mixed $month): string
    {
        return is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1
            ? $month
            : now()->format('Y-m');
    }
}
