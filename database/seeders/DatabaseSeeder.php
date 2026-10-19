<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $supplierA = Supplier::firstOrCreate(['email' => 'sales@nusantarasupply.test'], [
            'name' => 'Nusantara Supply', 'contact_person' => 'Dina Putri',
            'phone' => '021-555-0101', 'address' => 'Jakarta, Indonesia',
        ]);
        $supplierB = Supplier::firstOrCreate(['email' => 'hello@kantorkita.test'], [
            'name' => 'Kantor Kita', 'contact_person' => 'Rizky Pratama',
            'phone' => '022-555-0102', 'address' => 'Bandung, Indonesia',
        ]);

        $products = [
            ['sku' => 'ATK-001', 'name' => 'Kertas A4 80gsm', 'supplier_id' => $supplierA->id, 'unit_cost' => 58000, 'minimum_stock' => 10, 'qty' => 42],
            ['sku' => 'ATK-002', 'name' => 'Pulpen Gel Hitam', 'supplier_id' => $supplierB->id, 'unit_cost' => 4500, 'minimum_stock' => 20, 'qty' => 12],
            ['sku' => 'ATK-003', 'name' => 'Buku Catatan A5', 'supplier_id' => $supplierB->id, 'unit_cost' => 12000, 'minimum_stock' => 8, 'qty' => 26],
            ['sku' => 'ATK-004', 'name' => 'Tinta Printer Hitam', 'supplier_id' => $supplierA->id, 'unit_cost' => 95000, 'minimum_stock' => 5, 'qty' => 3],
        ];

        foreach ($products as $item) {
            $product = Product::firstOrCreate(['sku' => $item['sku']], [
                'supplier_id' => $item['supplier_id'], 'name' => $item['name'],
                'unit_cost' => $item['unit_cost'], 'minimum_stock' => $item['minimum_stock'],
            ]);

            if (! Transaction::where('product_id', $product->id)->exists()) {
                Transaction::create([
                    'product_id' => $product->id, 'supplier_id' => $item['supplier_id'],
                    'type' => 'in', 'quantity' => $item['qty'], 'unit_price' => $item['unit_cost'],
                    'reference' => 'OPENING-'.$item['sku'], 'notes' => 'Saldo awal demo',
                    'transaction_date' => Carbon::now()->subDays(2),
                ]);
                $product->increment('stock', $item['qty']);
            }
        }
    }
}
