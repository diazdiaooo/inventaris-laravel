<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_in_transaction_increases_product_stock(): void
    {
        $product = Product::create(['sku' => 'SKU-1', 'name' => 'Kertas', 'unit_cost' => 1000, 'minimum_stock' => 2]);

        $this->post(route('transactions.store'), [
            'product_id' => $product->id, 'type' => 'in', 'quantity' => 8,
            'unit_price' => 1000, 'transaction_date' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 8]);
        $this->assertDatabaseHas('transactions', ['product_id' => $product->id, 'type' => 'in', 'quantity' => 8]);
    }

    protected function setUp(): void
{
    parent::setUp();

    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $this->actingAs($admin);
}

    public function test_stock_out_cannot_exceed_available_quantity(): void
    {
        $product = Product::create(['sku' => 'SKU-2', 'name' => 'Pulpen', 'unit_cost' => 500, 'minimum_stock' => 2]);
        $product->stock = 3;
        $product->save();

        $this->from(route('transactions.create'))->post(route('transactions.store'), [
            'product_id' => $product->id, 'type' => 'out', 'quantity' => 4,
            'transaction_date' => now()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_inventory_pages_render_successfully(): void
    {
        $this->get(route('products.index'))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->get(route('suppliers.index'))->assertOk();
        $this->get(route('suppliers.create'))->assertOk();
        $this->get(route('transactions.index'))->assertOk();
        $this->get(route('transactions.create'))->assertOk();
    }
}
