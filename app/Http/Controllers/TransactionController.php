<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\TransactionDetail;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini untuk menarik data User Login
use Barryvdh\DomPDF\Facade\Pdf; // paket laporan PDF
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = TransactionDetail::query();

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
                // Kolom produk sudah ada di view, jadi tidak perlu relasi
                $query->where(fn (Builder $q) => $q->where('reference', 'like', "%{$term}%")
                    ->orWhere('product_name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%"));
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

        // Hanya admin yang boleh menambah stok (transaksi masuk)
        if ($data['type'] === 'in' && Auth::user()->role !== 'admin') {
            return back()
                ->withErrors(['type' => 'Hanya admin yang boleh menambah stok.'])
                ->withInput();
        }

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

        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat dan stok telah diperbarui.');
    }

    /**
     * Laporan transaksi stok per bulan.
     * ?bulan=2026-11  -> periode (default: bulan ini)
     * ?mode=print     -> tampilan cetak di browser (tanpa paket PDF)
     * tanpa mode      -> unduh file PDF
     */
    public function report(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m']]);

        $month = Carbon::createFromFormat('!Y-m', $request->input('bulan', now()->format('Y-m')));

        $query = TransactionDetail::query()
            ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);

        // Bukan admin: hanya transaksi miliknya sendiri
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $rows = $query->orderBy('transaction_date')->orderBy('id')->get();

        $data = [
            'rows' => $rows,
            'month' => $month,
            'totalIn' => (int) $rows->where('type', 'in')->sum('quantity'),
            'totalOut' => (int) $rows->where('type', 'out')->sum('quantity'),
            'perProduct' => $rows->groupBy('product_name')->map(fn ($g) => [
                'in' => (int) $g->where('type', 'in')->sum('quantity'),
                'out' => (int) $g->where('type', 'out')->sum('quantity'),
            ]),
            'printedBy' => Auth::user()->name,
        ];

        if ($request->query('mode') === 'print') {
            return view('transactions.report', $data + ['print' => true]);
        }

        return Pdf::loadView('transactions.report', $data + ['print' => false])
            ->setPaper('a4', 'portrait')
            ->download('laporan-transaksi-' . $month->format('Y-m') . '.pdf');
    }
}