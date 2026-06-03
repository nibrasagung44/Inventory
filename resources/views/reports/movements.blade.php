@extends('layouts.app')

@section('content')
    <h1>Laporan Mutasi</h1>
    <p class="no-print"><button onclick="window.print()">Cetak</button></p>
    <table>
        <thead><tr><th>Waktu</th><th>SKU</th><th>Barang</th><th>Tipe</th><th>Qty</th><th>Referensi</th><th>Catatan</th></tr></thead>
        <tbody>
            @foreach ($movements as $movement)
                <tr>
                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $movement->item?->sku }}</td>
                    <td>{{ $movement->item?->name }}</td>
                    <td>{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->reference ?: '-' }}</td>
                    <td>{{ $movement->notes ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>{{ $movements->links() }}</p>
@endsection
