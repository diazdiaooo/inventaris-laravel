<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini untuk menarik data User Login
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::with(['product', 'supplier']);

        // LOGIKA PRIVASI: Jika bukan admin, hanya tampilkan transaksi miliknya sendiri
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        // Lanjutkan filter bawaanmu (tipe dan pencarian)
        $transactions = $query
            ->when($request->filled('type') && in_array($request->input('type'), ['in', 'out'], true),
                fn (Builder $q) => $q->where('type', $request->input('type')))
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $term = $request->string('q')->trim()->toString();
                $query->where(fn (Builder $q) => $q->where('reference', 'like', "%{$term}%")
                    ->orWhereHas('product', fn (Builder $p) => $p->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")));
            })
            ->latest('transaction_date')->paginate(15)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        return view('transactions.create', [
            'products' => Product::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'unit_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'transaction_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data): void {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);
            $quantity = (int) $data['quantity'];

            if ($data['type'] === 'out' && $product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} hanya {$product->stock} unit. Jumlah keluar melebihi stok tersedia.",
                ]);
            }

            $supplierId = $data['supplier_id'] ?? ($data['type'] === 'in' ? $product->supplier_id : null);
            
            Transaction::create([
                'product_id' => $product->id,
                'supplier_id' => $supplierId,
                'user_id' => Auth::id(), // <-- SIMPAN ID USER YANG SEDANG LOGIN
                'type' => $data['type'],
                'quantity' => $quantity,
                'unit_price' => $data['unit_price'] ?? $product->unit_cost,
                'reference' => $data['reference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'transaction_date' => Carbon::parse($data['transaction_date']),
            ]);

            $data['type'] === 'in'
                ? $product->increment('stock', $quantity)
                : $product->decrement('stock', $quantity);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat dan stok telah diperbarui.');
    }
}