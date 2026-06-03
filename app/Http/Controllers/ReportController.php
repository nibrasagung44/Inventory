<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', [
            'totalItems' => Item::count(),
            'lowStock' => Item::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'stockValue' => Item::sum('stock'),
            'latestMovements' => StockMovement::with('item')->latest()->limit(8)->get(),
        ]);
    }

    public function stock(): View
    {
        return view('reports.stock', [
            'items' => Item::query()->orderBy('name')->get(),
        ]);
    }

    public function movements(): View
    {
        return view('reports.movements', [
            'movements' => StockMovement::with('item')->latest()->paginate(25),
        ]);
    }
}
