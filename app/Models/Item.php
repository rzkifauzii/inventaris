<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['code', 'name', 'category_id', 'supplier_id', 'initial_stock'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Stok akhir = stok awal + masuk - keluar.
    public function getStockAttribute(): int
    {
        $transactions = $this->transactions;

        return $this->initial_stock
            + $transactions->where('type', 'masuk')->sum('quantity')
            - $transactions->where('type', 'keluar')->sum('quantity');
    }
}
