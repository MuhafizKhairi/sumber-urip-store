@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Tambah Pengeluaran</h1>
        <p class="text-sm text-ink-subtle mt-1">Biaya ini akan dihitung setiap bulan sampai diubah atau dihapus.</p>
    </div>

    <div class="max-w-xl bg-surface-1 border border-hairline rounded-lg p-5 md:p-6">
        <form method="POST" action="{{ route('pengeluaran.store') }}">
            @csrf
            @include('expenses._form')
        </form>
    </div>
@endsection
