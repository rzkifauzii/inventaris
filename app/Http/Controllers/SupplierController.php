<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        return view('crud.index', $this->meta() + ['rows' => Supplier::latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('crud.form', $this->meta() + ['row' => new Supplier]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('crud.form', $this->meta() + ['row' => $supplier]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validated($request, $supplier));

        return redirect()->route('suppliers.index')->with('success', 'Supplier diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->items()->exists()) {
            return back()->with('error', 'Supplier masih dipakai oleh barang.');
        }
        $supplier->delete();

        return back()->with('success', 'Supplier dihapus.');
    }

    private function validated(Request $request, ?Supplier $supplier = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('suppliers')->ignore($supplier)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);
    }

    private function meta(): array
    {
        return ['title' => 'Supplier', 'route' => 'suppliers', 'fields' => ['name' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Telepon', 'text'], 'address' => ['Alamat', 'text']]];
    }
}
