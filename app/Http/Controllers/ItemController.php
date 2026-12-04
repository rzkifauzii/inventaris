<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index()
    {
        return view('crud.index', $this->meta() + [
            'rows' => Item::with(['category', 'supplier', 'transactions'])->latest('id')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('crud.form', $this->meta() + ['row' => new Item]);
    }

    public function store(Request $request)
    {
        Item::create($this->validated($request));

        return redirect()->route('items.index')->with('success', 'Barang ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('crud.form', $this->meta() + ['row' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validated($request, $item);
        $movement = $item->stock - $item->initial_stock;

        if ($data['initial_stock'] + $movement < 0) {
            return back()->withInput()->withErrors(['initial_stock' => 'Stok akhir tidak boleh negatif.']);
        }
        $item->update($data);

        return redirect()->route('items.index')->with('success', 'Barang diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->transactions()->exists()) {
            return back()->with('error', 'Barang sudah memiliki transaksi.');
        }
        $item->delete();

        return back()->with('success', 'Barang dihapus.');
    }

    private function validated(Request $request, ?Item $item = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('items')->ignore($item)],
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'initial_stock' => 'required|integer|min:0|max:1000000',
        ]);
    }

    private function meta(): array
    {
        return ['title' => 'Barang', 'route' => 'items', 'fields' => [
            'code' => ['Kode', 'text'],
            'name' => ['Nama', 'text'],
            'category_id' => ['Kategori', 'select', Category::orderBy('name')->pluck('name', 'id'), 'category.name'],
            'supplier_id' => ['Supplier', 'select', Supplier::orderBy('name')->pluck('name', 'id'), 'supplier.name'],
            'initial_stock' => ['Stok Awal', 'number'],
        ]];
    }
}
