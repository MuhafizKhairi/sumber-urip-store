@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">Edit Pengeluaran</h1>
        <p class="text-sm text-ink-subtle mt-1">{{ $expense->name }}</p>
    </div>

    <div class="max-w-xl bg-surface-1 border border-hairline rounded-lg p-5 md:p-6">
        <form method="POST" action="{{ route('pengeluaran.update', $expense) }}">
            @csrf
            @method('PUT')
            @include('expenses._form')
        </form>
    </div>
@endsection
