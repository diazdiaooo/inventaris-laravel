<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InventoryApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function products()
    {
        return response()->json(Product::with('supplier')->orderBy('name')->get());
    }

   public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku',
            'name' => 'required|string|max:255',
            'supplier_id' => 'nullable|integer|exists:suppliers,id',
            'unit_cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $initialStock = (int) $data['stock'];
        $product = Product::create([
            'sku' => $data['sku'],
            'name' => $data['name'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'unit_cost' => $data['unit_cost'],
            'stock' => 0,
        ]);

        if ($initialStock > 0) {
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => 'in',
                'quantity' => $initialStock,
                'stock_before' => 0,
                'stock_after' => $initialStock,
                'unit_price' => $product->unit_cost,
                'notes' => 'Stok awal produk baru',
                'transaction_date' => now(),
            ]);

            $product->refresh();
            if ((int) $product->stock === 0) {
                $product->update(['stock' => $initialStock]);
            }
        }

        return response()->json($product->fresh(), 201);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'supplier_id' => 'nullable|integer|exists:suppliers,id',
            'unit_cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $oldStock = (int) $product->stock;
        $newStock = (int) $data['stock'];
        $diff = $newStock - $oldStock;

        $product->update([
            'sku' => $data['sku'],
            'name' => $data['name'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'unit_cost' => $data['unit_cost'],
        ]);

        if ($diff !== 0) {
            Transaction::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => $diff > 0 ? 'in' : 'out',
                'quantity' => abs($diff),
                'stock_before' => $oldStock,
                'stock_after' => $newStock,
                'unit_price' => $product->unit_cost,
                'notes' => $diff > 0
                    ? 'Penambahan stok dari halaman edit produk'
                    : 'Pengurangan stok dari halaman edit produk',
                'transaction_date' => now(),
            ]);

            $product->refresh();
            if ((int) $product->stock !== $newStock) {
                $product->update(['stock' => $newStock]);
            }
        }

        return response()->json($product->fresh());
    }
    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'Produk berhasil dihapus']);
    }

    public function suppliers()
    {
        return response()->json(Supplier::orderBy('name')->get());
    }

    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $supplier = Supplier::create($data);
        return response()->json($supplier, 201);
    }

    public function transactions(Request $request)
    {
        $products = Product::pluck('stock', 'id')->toArray();
        $allTrx = Transaction::with('product.supplier')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $runningStock = $products;

        foreach ($allTrx as $trx) {
            $pid = $trx->product_id;
            $currentAfter = $runningStock[$pid] ?? 0;

            if ($trx->stock_before == 0 && $trx->stock_after == 0) {
                $trx->stock_after = $currentAfter;
                $trx->stock_before = $trx->type === 'in'
                    ? max(0, $currentAfter - $trx->quantity)
                    : $currentAfter + $trx->quantity;
            }

            $runningStock[$pid] = $trx->stock_before;
        }

        if ($request->user()->role !== 'admin') {
            $allTrx = $allTrx->where('user_id', $request->user()->id)->values();
        }

        return response()->json($allTrx);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil keluar']);
    }

    public function storeTransaction(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($data['type'] === 'out' && $product->stock < $data['quantity']) {
            return response()->json(['message' => 'Stok tidak mencukupi'], 422);
        }

        if ($request->user()->role !== 'admin' && $request->type === 'in') {
            return response()->json(['message' => 'Hanya admin yang dapat mencatat stok masuk'], 403);
        }
        
        $stockBefore = (int) $product->stock;
        $stockAfter = $data['type'] === 'in'
            ? $stockBefore + $data['quantity']
            : $stockBefore - $data['quantity'];

        $transaction = Transaction::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'type' => $data['type'],
            'quantity' => $data['quantity'],
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'unit_price' => $product->unit_cost,
            'notes' => $data['notes'] ?? null,
            'transaction_date' => now(),
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dicatat',
            'data' => $transaction,
        ], 201);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Kata sandi berhasil diperbarui']);
    }

    public function downloadReportPdf(Request $request)
    {
        $products = Product::with('supplier')->orderBy('name')->get();
        $trxQuery = Transaction::with('product.supplier');

        if ($request->user()->role !== 'admin') {
            $trxQuery->where('user_id', $request->user()->id);
        }

        $transactions = $trxQuery->latest('transaction_date')->get();

        $pdf = Pdf::loadView('reports.inventory_pdf', [
            'products' => $products,
            'transactions' => $transactions,
            'user' => $request->user(),
            'printed_at' => now()->format('d-m-Y H:i'),
        ]);

        return $pdf->download('laporan-inventaris.pdf');
    }
}