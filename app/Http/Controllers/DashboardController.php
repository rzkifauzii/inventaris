<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totals' => [
                'Kategori' => Category::count(),
                'Supplier' => Supplier::count(),
                'Barang' => Item::count(),
                'Transaksi' => Transaction::count(),
            ],
            'lowStock' => Item::with('category')->get()->filter(fn ($item) => $item->stock <= 5),
        ]);
    }
}
