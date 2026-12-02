@php
    $completedCount = $transactions->where('status', 'selesai')->count();
@endphp

<div class="print-area bg-white text-black rounded-lg p-5 md:p-6 w-full">
    <header class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 border-b-2 border-black pb-4 mb-5">
        <div>
            <h2 class="text-xl font-bold tracking-tight">Sumber Urip</h2>
            <p class="text-xs text-black/60">Depo Air &amp; POS</p>
        </div>
        <div class="text-xs sm:text-right space-y-0.5">
            <p class="text-sm font-semibold">Laporan Transaksi</p>
            <p>{{ $periodLabel }}</p>
            <p class="text-black/50">Dicetak {{ now()->translatedFormat('d M Y, H:i') }}</p>
        </div>
    </header>

    <section class="report-section grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <div class="rounded-md border border-black/10 bg-black/5 p-3">
            <p class="text-[10px] uppercase tracking-wider text-black/50">Pendapatan</p>
            <p class="text-sm font-bold mt-1">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-md border border-black/10 bg-black/5 p-3">
            <p class="text-[10px] uppercase tracking-wider text-black/50">Transaksi</p>
            <p class="text-sm font-bold mt-1">{{ $completedCount }}</p>
        </div>
        <div class="rounded-md border border-black/10 bg-black/5 p-3">
            <p class="text-[10px] uppercase tracking-wider text-black/50">Pengeluaran</p>
            <p class="text-sm font-bold mt-1">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-md border border-black/20 bg-black/10 p-3">
            <p class="text-[10px] uppercase tracking-wider text-black/50">Laba Bersih</p>
            <p class="text-sm font-bold mt-1 {{ $netProfit < 0 ? 'text-danger' : '' }}">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="report-section mb-5">
        <h3 class="text-xs font-semibold uppercase tracking-wider mb-2">Daftar Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="report-table w-full text-left text-xs">
                <thead class="border-b border-black/20 text-black/50">
                    <tr>
                        <th class="py-1.5 pr-2 font-medium">Invoice</th>
                        <th class="py-1.5 pr-2 font-medium">Tanggal</th>
                        <th class="py-1.5 pr-2 font-medium text-right">Item</th>
                        <th class="py-1.5 pr-2 font-medium text-right">Total</th>
                        <th class="py-1.5 pr-2 font-medium">Pembayaran</th>
                        <th class="py-1.5 font-medium text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="border-b border-black/10">
                            <td class="py-1.5 pr-2 font-mono">{{ $transaction->invoice_number }}</td>
                            <td class="py-1.5 pr-2 whitespace-nowrap">{{ $transaction->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="py-1.5 pr-2 text-right">{{ (int) $transaction->items->sum('quantity') }}</td>
                            <td class="py-1.5 pr-2 text-right font-medium">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td class="py-1.5 pr-2 capitalize">{{ $transaction->payment_method }}</td>
                            <td class="py-1.5 text-center capitalize">{{ $transaction->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-black/50">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-[10px] text-black/50 mt-2">Pendapatan dan laba bersih hanya menghitung transaksi berstatus selesai.</p>
    </section>

    <section class="report-section mb-5">
        <h3 class="text-xs font-semibold uppercase tracking-wider mb-2">Detail Item Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="report-table w-full text-left text-xs">
                <thead class="border-b border-black/20 text-black/50">
                    <tr>
                        <th class="py-1.5 pr-2 font-medium">Invoice</th>
                        <th class="py-1.5 pr-2 font-medium">Produk</th>
                        <th class="py-1.5 pr-2 font-medium text-right">Qty</th>
                        <th class="py-1.5 pr-2 font-medium text-right">Harga</th>
                        <th class="py-1.5 font-medium text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @foreach ($transaction->items as $item)
                            <tr class="border-b border-black/10">
                                <td class="py-1.5 pr-2 font-mono">{{ $transaction->invoice_number }}</td>
                                <td class="py-1.5 pr-2">{{ $item->product_name }}</td>
                                <td class="py-1.5 pr-2 text-right">{{ $item->quantity }}</td>
                                <td class="py-1.5 pr-2 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="py-1.5 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-black/50">Tidak ada rincian item pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="report-section mb-5">
        <h3 class="text-xs font-semibold uppercase tracking-wider mb-2">Pengeluaran</h3>
        <div class="overflow-x-auto">
            <table class="report-table w-full text-left text-xs">
                <thead class="border-b border-black/20 text-black/50">
                    <tr>
                        <th class="py-1.5 pr-2 font-medium">Jenis</th>
                        <th class="py-1.5 pr-2 font-medium">Bulan</th>
                        <th class="py-1.5 font-medium text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $expense)
                        <tr class="border-b border-black/10">
                            <td class="py-1.5 pr-2">{{ $expense->name }}</td>
                            <td class="py-1.5 pr-2">
                                {{ $expense->month ? \Illuminate\Support\Carbon::createFromFormat('Y-m', $expense->month)->translatedFormat('M Y') : '-' }}
                            </td>
                            <td class="py-1.5 text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-black/50">Tidak ada pengeluaran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-black/20 font-semibold">
                        <td class="py-1.5 pr-2" colspan="2">Total Pengeluaran</td>
                        <td class="py-1.5 text-right">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="report-section border-t-2 border-black pt-3 space-y-1 text-xs">
        <div class="flex justify-between gap-4">
            <span>Total Pendapatan</span>
            <span class="font-semibold">Rp {{ number_format($revenue, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between gap-4">
            <span>Total Pengeluaran</span>
            <span class="font-semibold">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between gap-4 border-t border-black/20 pt-2 text-sm font-bold">
            <span>Laba Bersih</span>
            <span class="{{ $netProfit < 0 ? 'text-danger' : '' }}">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
        </div>
    </section>

    <p class="text-center text-[10px] text-black/40 mt-5">Dokumen ini dihasilkan otomatis oleh sistem Sumber Urip.</p>
</div>
