@php($expense = $expense ?? null)

<div class="space-y-5">
    <div>
        <label for="month-picker" class="label">Bulan</label>
        <x-month-picker name="month" :value="old('month', $expense?->month ?? $month ?? now()->format('Y-m'))" />
    </div>

    <div>
        <label for="name" class="label">Jenis Pengeluaran</label>
        <input id="name" name="name" type="text" value="{{ old('name', $expense?->name ?? '') }}" required class="input" placeholder="Contoh: Listrik bulanan">
    </div>

    <div>
        <label for="amount" class="label">Nominal (Rp)</label>
        <input id="amount" name="amount" type="number" min="0" step="1" value="{{ old('amount', $expense?->amount ?? '') }}" required class="input" placeholder="120000">
    </div>
</div>

<div class="flex items-center gap-3 mt-8">
    <button type="submit" class="bg-primary hover:bg-primary-hover text-on-primary font-medium text-sm rounded-md px-5 py-2.5 min-h-[44px] transition-colors">Simpan</button>
    <a href="{{ route('pengeluaran.index') }}" class="text-sm text-ink-muted hover:text-ink px-3 py-2.5 min-h-[44px] inline-flex items-center">Batal</a>
</div>
