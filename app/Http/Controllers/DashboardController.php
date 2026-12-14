<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ---- Data grafik pergerakan stok: 30 hari terakhir ----
        $rows = Transaction::where('transaction_date', '>=', now()->subDays(29)->startOfDay())
            ->get(['product_id', 'type', 'quantity', 'transaction_date']);

        $days = collect(range(29, 0))->map(fn ($i) => now()->subDays($i));
        $chartLabels = $days->map(fn ($d) => $d->format('d M'))->all();

        // Hitung total masuk/keluar per hari untuk satu kumpulan transaksi
        $series = function ($subset) use ($days) {
            $in = [];
            $out = [];
            foreach ($days as $d) {
                $day = $subset->filter(
                    fn ($t) => $t->transaction_date->toDateString() === $d->toDateString()
                );
                $in[] = (int) $day->where('type', 'in')->sum('quantity');
                $out[] = (int) $day->where('type', 'out')->sum('quantity');
            }
            return ['in' => $in, 'out' => $out];
        };

        $productList = Product::orderBy('name')->get(['id', 'name', 'sku', 'stock', 'minimum_stock']);

        // 'all' = semua produk, lalu satu entri per produk (kunci = id produk)
        $chartSeries = ['all' => $series($rows)];
        foreach ($productList as $p) {
            $chartSeries[$p->id] = $series($rows->where('product_id', $p->id));
        }

        return view('dashboard', [
            'productCount' => Product::count(),
            'supplierCount' => Supplier::count(),
            'stockUnits' => Product::sum('stock'),
            'lowStockCount' => Product::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'lowStockProducts' => Product::with('supplier')
                ->whereColumn('stock', '<=', 'minimum_stock')->orderBy('stock')->limit(6)->get(),
            'recentTransactions' => Transaction::with(['product', 'supplier'])
                ->latest('transaction_date')->limit(7)->get(),

            // grafik pergerakan stok
            'chartLabels' => $chartLabels,
            'chartSeries' => $chartSeries,
            'chartProducts' => $productList->pluck('name', 'id')->all(),

            // grafik stok saat ini per produk
            'stockNames' => $productList->pluck('name')->all(),
            'stockNow' => $productList->pluck('stock')->map(fn ($v) => (int) $v)->all(),
            'stockMin' => $productList->pluck('minimum_stock')->map(fn ($v) => (int) $v)->all(),
        ]);
    }
}