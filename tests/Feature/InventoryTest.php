<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_semua_halaman_bisa_dibuka(): void
    {
        $this->actingAs(User::first());

        foreach (['/', '/categories', '/suppliers', '/items', '/transactions',
            '/categories/create', '/suppliers/create', '/items/create', '/transactions/create',
            '/items/1/edit'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_stok_keluar_tidak_boleh_melebihi_stok(): void
    {
        $this->actingAs(User::first())->post('/transactions', [
            'item_id' => Item::first()->id, 'type' => 'keluar',
            'quantity' => 999, 'date' => today()->toDateString(),
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('transactions', 0);
    }
}
