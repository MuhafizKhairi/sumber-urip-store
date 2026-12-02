@extends('layouts.app')

@section('title', 'Laporan')

@push('head')
    <style>
        @page {
            margin: 12mm;
        }

        @media print {
            .report-section,
            .report-table tr {
                break-inside: avoid;
            }
        }
    </style>
@endpush

{{-- ponytail: PDF dibuat lewat dialog cetak browser (Simpan sebagai PDF), tanpa library PDF server-side. Tambahkan dompdf/browsershot saat butuh file PDF langsung dari server. --}}
@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Laporan</h1>
        <p class="text-sm text-ink-subtle mt-1">Laporan transaksi, pengeluaran, dan laba bersih sesuai rentang tanggal.</p>
    </div>

    <div
        class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start"
        x-data="{
            start: @js($startDate),
            end: @js($endDate),
            format: 'pdf',
            loading: false,
            async refresh() {
                this.loading = true;
                try {
                    const params = new URLSearchParams({ start_date: this.start, end_date: this.end });
                    const response = await fetch('{{ route('laporan.preview') }}?' + params.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });
                    if (response.ok) {
                        document.getElementById('report-preview').innerHTML = await response.text();
                    }
                } finally {
                    this.loading = false;
                }
            },
            submit() {
                if (this.format === 'pdf') {
                    window.print();
                    return;
                }
                const params = new URLSearchParams({ start_date: this.start, end_date: this.end, format: this.format });
                window.location.href = '{{ route('laporan.export') }}?' + params.toString();
            },
        }"
    >
        <div class="lg:col-span-1 bg-surface-1 border border-hairline rounded-lg p-4 space-y-4 lg:sticky lg:top-6">
            <div>
                <label for="start_date" class="label mb-1">Dari Tanggal</label>
                <input id="start_date" type="date" x-model="start" @change="refresh()" class="input text-sm">
            </div>
            <div>
                <label for="end_date" class="label mb-1">Sampai Tanggal</label>
                <input id="end_date" type="date" x-model="end" @change="refresh()" class="input text-sm">
            </div>
            <div>
                <label for="format" class="label mb-1">Tipe File</label>
                <select id="format" x-model="format" class="input text-sm">
                    <option value="pdf">PDF</option>
                    <option value="csv">CSV</option>
                    <option value="excel">EXCEL</option>
                </select>
            </div>

            <button
                type="button"
                @click="submit()"
                class="w-full bg-primary hover:bg-primary-hover text-on-primary text-sm font-medium rounded-md px-4 py-2.5 min-h-[44px] transition-colors"
                x-text="format === 'pdf' ? 'Cetak PDF' : 'Unduh ' + format.toUpperCase()"
            ></button>

            <p class="text-xs text-ink-subtle leading-relaxed">
                Pratinjau PDF selalu ditampilkan untuk semua tipe file. Untuk PDF, pilih
                <span class="font-medium text-ink-muted">Simpan sebagai PDF</span> pada dialog cetak browser.
            </p>
        </div>

        <div class="lg:col-span-2">
            <div class="flex items-center justify-between gap-3 mb-2">
                <h2 class="text-sm font-semibold text-ink">Pratinjau PDF</h2>
                <span x-show="loading" x-cloak class="text-xs text-ink-subtle">Memuat...</span>
            </div>
            <div id="report-preview" aria-live="polite">
                @include('reports._report')
            </div>
        </div>
    </div>
@endsection
