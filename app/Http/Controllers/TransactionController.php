<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        return view('crud.index', $this->meta() + ['rows' => Transaction::with('item')->latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('crud.form', $this->meta() + ['row' => new Transaction]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $transaction = Transaction::create($data);
            $this->ensureStock($transaction->item_id);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi ditambahkan.');
    }

    public function edit(Transaction $transaction)
    {
        return view('crud.form', $this->meta() + ['row' => $transaction]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $transaction) {
            $oldItemId = $transaction->item_id;
            $transaction->update($data);
            $this->ensureStock($oldItemId);
            $this->ensureStock($transaction->item_id);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $transaction->delete();
            $this->ensureStock($transaction->item_id);
        });

        return back()->with('success', 'Transaksi dihapus.');
    }

    // Membatalkan transaksi database jika stok menjadi negatif.
    private function ensureStock(int $itemId): void
    {
        if (Item::lockForUpdate()->findOrFail($itemId)->stock < 0) {
            throw ValidationException::withMessages(['quantity' => 'Stok tidak mencukupi.']);
        }
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1|max:1000000',
            'date' => 'required|date|before_or_equal:today',
            'note' => 'nullable|string|max:255',
        ]);
    }

    private function meta(): array
    {
        return ['title' => 'Transaksi', 'route' => 'transactions', 'fields' => [
            'item_id' => ['Barang', 'select', Item::orderBy('name')->pluck('name', 'id'), 'item.name'],
            'type' => ['Jenis', 'select', ['masuk' => 'Stok Masuk', 'keluar' => 'Stok Keluar']],
            'quantity' => ['Jumlah', 'number'],
            'date' => ['Tanggal', 'date'],
            'note' => ['Catatan', 'text'],
        ]];
    }
}
