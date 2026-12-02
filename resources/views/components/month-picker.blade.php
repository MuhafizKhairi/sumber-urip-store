@props([
    'name' => 'month',
    'value' => now()->format('Y-m'),
    'submitOnSelect' => false,
])

@php
    $value = is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)
        ? $value
        : now()->format('Y-m');

    [$initialYear, $initialMonth] = array_map('intval', explode('-', $value));
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<div
    x-data="{
        open: false,
        selectedYear: {{ $initialYear }},
        selectedMonth: {{ $initialMonth }},
        viewYear: {{ $initialYear }},
        months: @js($months),
        get label() {
            return this.months[this.selectedMonth - 1] + ' ' + this.selectedYear;
        },
        get value() {
            return this.selectedYear + '-' + String(this.selectedMonth).padStart(2, '0');
        },
        toggle() {
            if (! this.open) {
                this.viewYear = this.selectedYear;
            }
            this.open = ! this.open;
        },
        select(month) {
            this.selectedMonth = month;
            this.selectedYear = this.viewYear;
            this.open = false;

            this.$nextTick(() => {
                if ({{ $submitOnSelect ? 'true' : 'false' }}) {
                    this.$el.closest('form')?.requestSubmit();
                }
            });
        },
    }"
    @keydown.escape.window="open = false"
    class="relative"
>
    <input type="hidden" name="{{ $name }}" :value="value" value="{{ $value }}">

    <button
        id="{{ $name }}-picker"
        type="button"
        @click="toggle()"
        :aria-expanded="open"
        aria-haspopup="dialog"
        class="input flex w-full items-center justify-between gap-2 text-sm cursor-pointer"
    >
        <span x-text="label">{{ $months[$initialMonth - 1] }} {{ $initialYear }}</span>
        <svg class="w-4 h-4 text-ink-subtle shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"></path>
        </svg>
    </button>

    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition
        role="dialog"
        aria-label="Pilih bulan"
        class="absolute left-0 z-30 mt-2 w-64 bg-surface-1 border border-hairline rounded-xl shadow-lg p-3"
    >
        <div class="flex items-center justify-between mb-3">
            <button type="button" @click="viewYear--" aria-label="Tahun sebelumnya" class="inline-flex items-center justify-center w-8 h-8 rounded-md text-ink-muted hover:bg-surface-2 hover:text-ink transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
            </button>
            <span class="text-sm font-semibold text-ink" x-text="viewYear">{{ $initialYear }}</span>
            <button type="button" @click="viewYear++" aria-label="Tahun berikutnya" class="inline-flex items-center justify-center w-8 h-8 rounded-md text-ink-muted hover:bg-surface-2 hover:text-ink transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
            </button>
        </div>

        <div class="grid grid-cols-3 gap-1.5">
            <template x-for="(monthName, index) in months" :key="index">
                <button
                    type="button"
                    @click="select(index + 1)"
                    x-text="monthName"
                    :aria-pressed="selectedYear === viewYear && selectedMonth === index + 1"
                    :class="selectedYear === viewYear && selectedMonth === index + 1
                        ? 'bg-primary text-on-primary'
                        : 'text-ink hover:bg-surface-2'"
                    class="rounded-md px-2 py-2 text-xs font-medium transition-colors cursor-pointer"
                ></button>
            </template>
        </div>
    </div>
</div>
