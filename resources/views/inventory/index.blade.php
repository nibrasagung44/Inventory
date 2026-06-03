@extends('layouts.app')

@section('content')
    <h1>Pencatatan Barang</h1>
    <div class="grid">
        <section class="card">
            <h2>Barang Baru</h2>
            <form method="post" action="{{ route('inventory.store') }}">
                @csrf
                <div class="grid">
                    <label>SKU <input name="sku" required></label>
                    <label>Nama <input name="name" required></label>
                    <label>Kategori <input name="category"></label>
                    <label>Satuan <input name="unit" value="pcs" required></label>
                    <label>Stok <input type="number" name="stock" min="0" value="0" required></label>
                    <label>Minimum <input type="number" name="minimum_stock" min="0" value="5" required></label>
                    <label>Lokasi <input name="location"></label>
                </div>
                <p><button>Simpan Barang</button></p>
            </form>
        </section>
    </div>

    <h2 style="margin-top:24px">Daftar Stok</h2>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Barang</th>
                <th>Stok</th>
                <th>Lokasi</th>
                <th>Mutasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->sku }}</td>
                    <td>
                        <strong>{{ $item->name }}</strong><br>
                        <span class="muted">{{ $item->category ?: '-' }}</span>
                    </td>
                    <td>
                        {{ $item->stock }} {{ $item->unit }}
                        @if ($item->stock <= $item->minimum_stock)
                            <span class="badge warn">minimum</span>
                        @endif
                    </td>
                    <td>{{ $item->location ?: '-' }}</td>
                    <td>
                        <form method="post" action="{{ route('inventory.movement', $item) }}" class="actions">
                            @csrf
                            <select name="type">
                                <option value="in">Masuk</option>
                                <option value="out">Keluar</option>
                            </select>
                            <input type="number" name="quantity" min="1" value="1" required>
                            <input name="reference" placeholder="Referensi">
                            <input name="notes" placeholder="Catatan">
                            <button class="secondary">Catat</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada barang.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p>{{ $items->links() }}</p>
@endsection
