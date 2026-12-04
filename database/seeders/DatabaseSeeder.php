<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo untuk pengujian lokal.
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        $category = Category::firstOrCreate(['name' => 'Elektronik']);
        $supplier = Supplier::firstOrCreate(
            ['email' => 'supplier@example.com'],
            ['name' => 'Supplier Contoh', 'phone' => '080000000000']
        );
        Item::firstOrCreate(['code' => 'BRG-001'], [
            'name' => 'Mouse', 'category_id' => $category->id,
            'supplier_id' => $supplier->id, 'initial_stock' => 10,
        ]);
    }
}
