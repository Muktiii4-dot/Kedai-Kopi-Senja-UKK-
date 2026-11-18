<?php

namespace App\Http\Controllers\kasir;

use App\Http\Controllers\Controller;
use App\models\Ingredient;
use App\Models\Menu;
use App\models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id_menu' => 'required|integer|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'nomor_meja' => 'nullable|integer',
            'jenis_pesanan' => 'required|in:dine in, takeaway, online',
            'metode_pembayaran' => 'required\in:Cash,Qris',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $qty = collect($data['items'])
                ->groupBy('id_menu')
                ->map(fn ($rows) => (int) $rows->sum('jumlah'));

            $menus = Menu::with('recipe.ingredients')->whereIn('id', $qty->keys())->get()->keyBy('id');

            foreach ($menus as $menu) {
                if (! $menu->tersedia) {
                    throw ValidationException::withMessages(['items' => "Menu{$menu->nama_menu} Tidak dapat dipesan!"]);
                }
                if (! $menu->recipe || $menu->recipe->ingredients->isEmpty()) {
                    throw ValidationException::withMessages(['items' => "menu {$menu->nama_menu} Belum Memiliki resep!"]);
                }
            }

            $kebutuhan = [];
            foreach ($menus as $menu) {
                foreach ($menu->recipe->ingredients as $ingredient) {
                    $kebutuhan[$ingredient->id] = ($kebutuhan[$ingredient->id] ?? 0)
                        + ((float) $ingredient->pivot->jumlah_bahan * $qty[$menu->id]);
                }
            }

            $bahan = Ingredient::whereIn('id', array_keys($kebutuhan))
                ->lockForUpdate()->get()->keyBy('id');

            $kurang = [];
            foreach ($kebutuhan as $id => $butuh) {
                $b = $bahan[$id];
                if ((float) $b->stok < $butuh) {
                    $kurang[] = "Pesanan tidak dapat diproses karena stok {$b->nama_bahan} tidak mencukupi."
                                ."Dibutuhkan {$butuh} {$b->satuan_dasar}, sedangkan stok tersedia"
                                .(float) $b->stok."{$b->satuan_dasar}.";
                }
            }
            if ($kurang) {
                throw ValidationException::withMessages(['stok' => $kurang]);
            }

            $subtotal = $menus->sum(fn ($m) => (float) $m->harga * $qty[$m->id]);
            $service = round($subtotal * 0.05, 2);
            $pajak = round(($subtotal + $service) * 0.10, 2);

            $order = Order::create([
                'id_pelanggan' => null,
                'id_kasir' => $request->user()->id,
                'nomor_order' => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'nomor_meja' => $data['nomor_meja'] ?? null,
                'jenis_pesanan' => $data['jenis_pesanan'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'service_charge' => $service,
                'pajak' => $pajak,
                'total' => $subtotal + $service + $pajak,
            ]);

            foreach ($menus as $menu) {
                $order->details()->create([
                    'id_menu' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'jumlah' => $qty[$menu->id],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => (float) $menu->harga * $qty[$menu->id],
                ]);
            }

            foreach ($kebutuhan as $id => $butuh) {
                $bahan[$id]->decrement('stok', $butuh);
            }

            return $order;
        });

        return redirect()->route('kasir.list-pesanan')->with('success', "Pesanan {$order->nomor_order} berhasil dibuat.");
    }
}
