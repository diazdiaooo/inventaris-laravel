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
        return view('dashboard', [
            'productCount' => Product::count(),
            'supplierCount' => Supplier::count(),
            'stockUnits' => Product::sum('stock'),
            'lowStockCount' => Product::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'lowStockProducts' => Product::with('supplier')
                ->whereColumn('stock', '<=', 'minimum_stock')->orderBy('stock')->limit(6)->get(),
            'recentTransactions' => Transaction::with(['product', 'supplier'])
                ->latest('transaction_date')->limit(7)->get(),
        ]);
    }
}