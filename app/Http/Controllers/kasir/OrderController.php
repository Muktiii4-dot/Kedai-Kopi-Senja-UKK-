<?php

namespace App\Http\Controllers\kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function inputPesanan(): View
    {
        $menus = Menu::with(['kategori', 'recipe.ingredients'])
            ->where('tersedia', true)
            ->whereHas('recipe.ingredients')
            ->orderBy('nama_menu')
            ->get();

        $menuOptions = $menus->map(function (Menu $menu): array {
            return [
                'id' => $menu->id,
                'name' => $menu->nama_menu,
                'price' => (float) $menu->harga,
                'category' => $menu->kategori->nama_kategori ?? 'Lainnya',
                'image' => null,
                'available' => $menu->porsiTersedia() > 0,
            ];
        })->values();

        $categories = $menus->pluck('kategori.nama_kategori')->filter()->unique()->values();

        return view('kasir.input-pesanan', compact('menuOptions', 'categories'));
    }

    public function store(Request $request, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:99'],
            'nomor_meja' => ['required', 'integer', 'between:1,10'],
            'metode_pembayaran' => ['required', Rule::in(['Cash', 'Qris'])],
        ]);

        $order = $orderService->create(
            $data['items'],
            (int) $data['nomor_meja'],
            $data['metode_pembayaran'],
            null,
            (int) $request->user()->id
        );

        return redirect()->route('kasir.list-pesanan')
            ->with('success', "Pesanan {$order->nomor_order} berhasil dibuat.");
    }

    public function listpesanan(): View
    {
        $orders = Order::with('details')
            ->latest()
            ->paginate(10);

        return view('kasir.list-pesanan', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['details', 'pelanggan', 'kasir']);

        return view('kasir.detail-pesanan', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['Diproses', 'Selesai', 'Dibatalkan'])],
        ]);

        DB::transaction(function () use ($order, $data): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $nextStatus = $data['status'];

            $allowed = match ($lockedOrder->status) {
                'Baru' => ['Diproses', 'Dibatalkan'],
                'Diproses' => ['Selesai'],
                default => [],
            };

            if (! in_array($nextStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak diizinkan.',
                ]);
            }

            if ($nextStatus === 'Dibatalkan') {
                $usages = $lockedOrder->ingredientUsages()
                    ->orderBy('id_bahan')
                    ->lockForUpdate()
                    ->get();

                if ($usages->isEmpty() && $lockedOrder->details()->exists()) {
                    throw ValidationException::withMessages([
                        'status' => 'Snapshot pemakaian stok untuk pesanan lama tidak tersedia. Pesanan tidak dibatalkan agar stok tidak menjadi tidak akurat.',
                    ]);
                }

                foreach ($usages as $usage) {
                    if ($usage->id_bahan !== null) {
                        $ingredient = \App\Models\Ingredient::query()
                            ->lockForUpdate()
                            ->find($usage->id_bahan);

                        if ($ingredient) {
                            $ingredient->increment('stok', $usage->jumlah);
                        }
                    }
                }
            }

            $lockedOrder->update(['status' => $nextStatus]);
        }, 3);

        return back()->with('success', "Status pesanan {$order->nomor_order} berhasil diperbarui.");
    }
}
