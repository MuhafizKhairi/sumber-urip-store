@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
    @php
        $monthLabel = \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('id')->translatedFormat('F Y');
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">Pengeluaran</h1>
            <p class="text-sm text-ink-subtle mt-1">Pengeluaran yang dicatat per bulan.</p>
        </div>
        <div class="flex flex-wrap items-end gap-3">
            <form method="GET" action="{{ route('pengeluaran.index') }}" class="w-full sm:w-48">
                <label for="month-picker" class="label mb-1">Bulan</label>
                <x-month-picker name="month" :value="$month" :submit-on-select="true" />
            </form>
            <a href="{{ route('pengeluaran.create', ['month' => $month]) }}" class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary font-medium text-sm rounded-md px-4 py-2.5 min-h-[44px] transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"></path></svg>
                Tambah Pengeluaran
            </a>
        </div>
    </div>

    <div class="bg-surface-1 border border-hairline rounded-lg">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wide text-ink-subtle border-b border-hairline">
                    <tr>
                        <th class="px-4 py-3 font-medium">Jenis Pengeluaran</th>
                        <th class="px-4 py-3 font-medium text-right">Nominal</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($expenses as $expense)
                        <tr class="hover:bg-surface-2/50 transition-colors">
                            <td class="px-4 py-3 font-medium text-ink">{{ $expense->name }}</td>
                            <td class="px-4 py-3 text-right text-ink-muted">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('pengeluaran.edit', $expense) }}" class="text-primary hover:text-primary-hover text-sm font-medium">Edit</a>
                                    <form method="POST" action="{{ route('pengeluaran.destroy', $expense) }}" onsubmit="return confirm('Hapus pengeluaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger hover:opacity-80 text-sm font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center text-ink-subtle">
                                Belum ada pengeluaran pada {{ $monthLabel }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between gap-3 p-4 border-t border-hairline">
            <span class="text-sm text-ink-subtle">Total pengeluaran {{ $monthLabel }}</span>
            <span class="text-base font-bold text-ink">Rp {{ number_format($monthlyTotal, 0, ',', '.') }}</span>
        </div>
    </div>
@endsection
