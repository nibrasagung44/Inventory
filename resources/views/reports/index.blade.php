@extends('layouts.app')

@section('content')
    <h1>Cetak Laporan</h1>
    <div class="grid">
        <div class="card"><h2>Total Barang</h2><strong style="font-size:32px">{{ $totalItems }}</strong></div>
        <div class="card"><h2>Stok Minimum</h2><strong style="font-size:32px">{{ $lowStock }}</strong></div>
        <div class="card"><h2>Total Unit Stok</h2><strong style="font-size:32px">{{ $stockValue }}</strong></div>
    </div>
    <p class="actions no-print">
        <a class="button" href="{{ route('reports.stock') }}">Laporan Stok</a>
        <a class="button secondary" href="{{ route('reports.movements') }}">Laporan Mutasi</a>
    </p>
    <h2>Mutasi Terbaru</h2>
    <table>
        <thead><tr><th>Waktu</th><th>Barang</th><th>Tipe</th><th>Qty</th><th>Referensi</th></tr></thead>
        <tbody>
            @forelse ($latestMovements as $movement)
                <tr>
                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $movement->item?->name }}</td>
                    <td>{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->reference ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada mutasi.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
