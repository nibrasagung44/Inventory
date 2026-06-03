<?php

namespace App\Http\Controllers;

use App\Models\InventoryNotification;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('inventory.index', [
            'items' => Item::query()->latest()->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:40', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:120'],
        ]);

        $item = Item::create($data);

        StockMovement::create([
            'item_id' => $item->id,
            'type' => 'in',
            'quantity' => $item->stock,
            'reference' => 'STOK-AWAL',
            'notes' => 'Stok awal saat barang dibuat',
        ]);

        $this->notifyIfLowStock($item);

        return back()->with('status', 'Barang berhasil dicatat.');
    }

    public function movement(Request $request, Item $item): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reference' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $newStock = $data['type'] === 'in'
            ? $item->stock + $data['quantity']
            : $item->stock - $data['quantity'];

        if ($newStock < 0) {
            return back()->withErrors(['quantity' => 'Stok tidak cukup untuk transaksi keluar.']);
        }

        $item->update(['stock' => $newStock]);
        $item->movements()->create($data);

        $this->notifyIfLowStock($item->fresh());

        return back()->with('status', 'Mutasi stok berhasil disimpan.');
    }

    private function notifyIfLowStock(Item $item): void
    {
        if ($item->stock > $item->minimum_stock) {
            return;
        }

        InventoryNotification::create([
            'title' => 'Stok minimum tercapai',
            'body' => "{$item->name} tersisa {$item->stock} {$item->unit}.",
            'level' => 'warning',
        ]);
    }
}
