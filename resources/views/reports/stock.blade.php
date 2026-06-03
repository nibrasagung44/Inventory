@extends('layouts.app')

@section('content')
    <h1>Laporan Stok</h1>
    <p class="no-print"><button onclick="window.print()">Cetak</button></p>
    <table>
        <thead><tr><th>SKU</th><th>Barang</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Lokasi</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category ?: '-' }}</td>
                    <td>{{ $item->stock }} {{ $item->unit }}</td>
                    <td>{{ $item->minimum_stock }} {{ $item->unit }}</td>
                    <td>{{ $item->location ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
