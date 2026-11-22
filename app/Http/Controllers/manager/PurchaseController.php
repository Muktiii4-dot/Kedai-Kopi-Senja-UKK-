<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    /**
     * Menampilkan daftar pembelian.
     */
    public function index(Request $request)
    {
        $query = Purchase::with('manager')
            ->withCount('details')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate(
                'tanggal_pembelian',
                $request->tanggal
            );
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('supplier_nama', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhere('id', $search);
            });
        }

        $purchases = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'manager.pembelian.index',
            compact('purchases')
        );
    }

    /**
     * Form pembelian.
     */
    public function create()
    {
        $ingredients = Ingredient::orderBy('nama_bahan')
            ->get();

        return view(
            'manager.pembelian.create',
            compact('ingredients')
        );
    }

    /**
     * Menyimpan pembelian baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePurchase($request);

        DB::transaction(function () use ($validated) {
            $purchase = Purchase::create([
                'id_manager' => auth()->id(),
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_pembelian' => 0,
                'status' => Purchase::STATUS_PENDING,
                'supplier_nama' => $validated['supplier_nama'] ?? null,
                'supplier_ref' => null,
                'sumber_harga' => Purchase::PRICE_MANUAL,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $ingredient = Ingredient::findOrFail(
                    $item['id_bahan']
                );

                $conversion = $this->conversionFactor(
                    $ingredient->satuan_dasar,
                    $item['satuan_pembelian']
                );

                $quantityBase = round(
                    (float) $item['jumlah'] * $conversion,
                    3
                );

                $pricePerBase = (float) $item['harga']
                    / $conversion;

                $subtotal = round(
                    (float) $item['jumlah']
                    * (float) $item['harga'],
                    2
                );

                $total += $subtotal;

                PurchaseDetail::create([
                    'id_pembelian' => $purchase->id,
                    'id_bahan' => $ingredient->id,
                    'jumlah' => $quantityBase,
                    'jumlah_diterima' => 0,
                    'satuan_dasar' => $ingredient->satuan_dasar,
                    'harga_satuan' => round($pricePerBase, 4),
                    'nama_bahan' => $ingredient->nama_bahan,
                    'subtotal' => $subtotal,
                ]);
            }

            $purchase->update([
                'total_pembelian' => $total,
            ]);
        });

        return redirect()
            ->route('manager.pembelian.index')
            ->with('success', 'Pembelian berhasil dibuat.');
    }

    /**
     * Detail pembelian.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load([
            'details.ingredient',
            'manager',
            'stockMovements.ingredient',
        ]);

        return view(
            'manager.pembelian.show',
            compact('purchase')
        );
    }

    /**
     * Form edit.
     */
    public function edit(Purchase $purchase)
    {
        if (!$purchase->isPending()) {
            return redirect()
                ->route('manager.pembelian.show', $purchase)
                ->with('error', 'Pembelian ini tidak dapat diedit.');
        }

        $ingredients = Ingredient::orderBy('nama_bahan')
            ->get();

        $purchase->load('details.ingredient');

        return view(
            'manager.pembelian.edit',
            compact('purchase', 'ingredients')
        );
    }

    /**
     * Update pembelian pending.
     */
    public function update(Request $request, Purchase $purchase)
    {
        if (!$purchase->isPending()) {
            return redirect()
                ->route('manager.pembelian.show', $purchase)
                ->with('error', 'Pembelian tidak dapat diedit.');
        }

        $validated = $this->validatePurchase($request);

        DB::transaction(function () use ($purchase, $validated) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedPurchase->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Status pembelian telah berubah.',
                ]);
            }

            $lockedPurchase->details()->delete();

            $total = 0;

            foreach ($validated['items'] as $item) {
                $ingredient = Ingredient::findOrFail(
                    $item['id_bahan']
                );

                $conversion = $this->conversionFactor(
                    $ingredient->satuan_dasar,
                    $item['satuan_pembelian']
                );

                $quantityBase = round(
                    (float) $item['jumlah'] * $conversion,
                    3
                );

                $pricePerBase = (float) $item['harga']
                    / $conversion;

                $subtotal = round(
                    (float) $item['jumlah']
                    * (float) $item['harga'],
                    2
                );

                $total += $subtotal;

                PurchaseDetail::create([
                    'id_pembelian' => $lockedPurchase->id,
                    'id_bahan' => $ingredient->id,
                    'jumlah' => $quantityBase,
                    'jumlah_diterima' => 0,
                    'satuan_dasar' => $ingredient->satuan_dasar,
                    'harga_satuan' => round($pricePerBase, 4),
                    'nama_bahan' => $ingredient->nama_bahan,
                    'subtotal' => $subtotal,
                ]);
            }

            $lockedPurchase->update([
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'supplier_nama' => $validated['supplier_nama'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'total_pembelian' => $total,
            ]);
        });

        return redirect()
            ->route('manager.pembelian.show', $purchase)
            ->with('success', 'Pembelian berhasil diperbarui.');
    }

    /**
     * Konfirmasi stok masuk.
     */
    public function receive(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedPurchase->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Pembelian bukan berstatus pending.',
                ]);
            }

            $details = $lockedPurchase->details()
                ->orderBy('id_bahan')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Pembelian tidak memiliki detail bahan.',
                ]);
            }

            foreach ($details as $detail) {
                $ingredient = Ingredient::whereKey(
                    $detail->id_bahan
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (float) $detail->jumlah;

                if ($quantity <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Jumlah pembelian tidak valid.',
                    ]);
                }

                $before = (float) $ingredient->stok;
                $after = round($before + $quantity, 3);

                $ingredient->update([
                    'stok' => $after,
                    'harga_satuan' => $detail->harga_satuan,
                    'harga_supplier_terakhir_update' => now()->toDateString(),
                ]);

                $detail->update([
                    'jumlah_diterima' => $quantity,
                ]);

                StockMovement::create([
                    'id_bahan' => $ingredient->id,
                    'id_pembelian' => $lockedPurchase->id,
                    'id_purchase_detail' => $detail->id,
                    'tipe' => 'purchase_in',
                    'jumlah' => $quantity,
                    'stok_sebelum' => $before,
                    'stok_sesudah' => $after,
                    'satuan_dasar' => $ingredient->satuan_dasar,
                    'catatan' => 'Penerimaan pembelian #' .
                        $lockedPurchase->id,
                ]);
            }

            $lockedPurchase->update([
                'status' => Purchase::STATUS_RECEIVED,
                'received_at' => now(),
            ]);
        });

        return redirect()
            ->route('manager.pembelian.show', $purchase)
            ->with('success', 'Stok berhasil diterima.');
    }

    /**
     * Membatalkan pembelian pending.
     */
    public function cancel(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedPurchase->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pembelian pending yang dapat dibatalkan.',
                ]);
            }

            $lockedPurchase->update([
                'status' => Purchase::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);
        });

        return redirect()
            ->route('manager.pembelian.show', $purchase)
            ->with('success', 'Pembelian berhasil dibatalkan.');
    }

    /**
     * Validasi data pembelian.
     */
    private function validatePurchase(Request $request): array
    {
        return $request->validate([
            'tanggal_pembelian' => [
                'required',
                'date',
            ],

            'supplier_nama' => [
                'nullable',
                'string',
                'max:255',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.id_bahan' => [
                'required',
                'integer',
                'exists:ingredients,id',
            ],

            'items.*.jumlah' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999',
            ],

            'items.*.harga' => [
                'required',
                'numeric',
                'gte:0',
                'max:999999999',
            ],

            'items.*.satuan_pembelian' => [
                'required',
                'string',
                'max:20',
            ],
        ]);
    }

    /**
     * Konversi unit input menjadi unit dasar bahan.
     *
     * kg -> g
     * liter -> ml
     * pcs -> pcs
     */
    private function conversionFactor(
        string $baseUnit,
        string $purchaseUnit
    ): float {
        $units = [
            'g' => ['g' => 1, 'kg' => 1000],
            'gram' => ['gram' => 1, 'kg' => 1000],
            'ml' => ['ml' => 1, 'l' => 1000, 'liter' => 1000],
            'pcs' => ['pcs' => 1],
            'buah' => ['buah' => 1],
            'unit' => ['unit' => 1],
        ];

        $base = strtolower(trim($baseUnit));
        $input = strtolower(trim($purchaseUnit));

        if (!isset($units[$base][$input])) {
            throw ValidationException::withMessages([
                'items' => "Konversi {$input} ke {$base} tidak didukung.",
            ]);
        }

        return (float) $units[$base][$input];
    }
}