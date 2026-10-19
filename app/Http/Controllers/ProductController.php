<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        // Semua user boleh melihat daftar produk
        $products = Product::with('supplier')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->trim()->toString();
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%"));
            })
            ->orderBy('name')->paginate(12)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Anda bukan Admin.');
        }

        return view('products.form', ['product' => new Product, 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Anda bukan Admin.');
        }

        $data = $this->validated($request);
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan. Catat stok awal melalui transaksi stok masuk.');
    }

    public function edit(Product $product): View
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Anda bukan Admin.');
        }

        return view('products.form', ['product' => $product, 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Anda bukan Admin.');
        }

        $product->update($this->validated($request, $product));

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Anda bukan Admin.');
        }

        if ($product->transactions()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'unit_cost' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);
    }
}