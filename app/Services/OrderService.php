<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderIngredientUsage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param array<int, array{id_menu:int, jumlah:int}> $items
     */
    public function create(
        array $items,
        int $tableNumber,
        string $paymentMethod,
        ?int $customerId = null,
        ?int $cashierId = null,
        string $orderType = 'dine in'
    ): Order {
        return DB::transaction(function () use ($items, $tableNumber, $paymentMethod, $customerId, $cashierId, $orderType) {
            $quantities = collect($items)
                ->groupBy('id_menu')
                ->map(fn (Collection $rows): int => (int) $rows->sum('jumlah'));

            $menus = Menu::with(['recipe.ingredients'])
                ->whereIn('id', $quantities->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($menus->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu menu tidak ditemukan.',
                ]);
            }

            $requirements = [];

            foreach ($menus as $menu) {
                if (! $menu->tersedia) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->nama_menu} sedang dinonaktifkan.",
                    ]);
                }

                if (! $menu->recipe || $menu->recipe->ingredients->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->nama_menu} belum memiliki resep.",
                    ]);
                }

                foreach ($menu->recipe->ingredients as $ingredient) {
                    $ingredientId = (int) $ingredient->id;
                    $requirements[$ingredientId] = ($requirements[$ingredientId] ?? 0)
                        + ((float) $ingredient->pivot->jumlah_bahan * $quantities[$menu->id]);
                }
            }

            ksort($requirements);

            /** @var Collection<int, Ingredient> $lockedIngredients */
            $lockedIngredients = Ingredient::query()
                ->whereIn('id', array_keys($requirements))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $shortages = [];

            foreach ($requirements as $ingredientId => $required) {
                $ingredient = $lockedIngredients->get($ingredientId);

                if (! $ingredient) {
                    throw ValidationException::withMessages([
                        'items' => 'Bahan pada resep tidak ditemukan.',
                    ]);
                }

                if ((float) $ingredient->stok < $required) {
                    $shortages[] = "Stok {$ingredient->nama_bahan} tidak mencukupi. Dibutuhkan "
                        .number_format($required, 3, ',', '.')." {$ingredient->satuan_dasar}, tersedia "
                        .number_format((float) $ingredient->stok, 3, ',', '.')." {$ingredient->satuan_dasar}.";
                }
            }

            if ($shortages !== []) {
                throw ValidationException::withMessages(['stok' => $shortages]);
            }

            $subtotalCents = 0;
            foreach ($menus as $menu) {
                $priceCents = (int) round((float) $menu->harga * 100);
                $subtotalCents += $priceCents * $quantities[$menu->id];
            }

            $serviceCents = (int) round($subtotalCents * 0.05);
            $taxCents = (int) round(($subtotalCents + $serviceCents) * 0.10);
            $totalCents = $subtotalCents + $serviceCents + $taxCents;

            $order = Order::create([
                'id_pelanggan' => $customerId,
                'id_kasir' => $cashierId,
                'nomor_order' => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'nomor_meja' => $tableNumber,
                'jenis_pesanan' => $orderType,
                'metode_pembayaran' => $paymentMethod,
                'status' => 'Baru',
                'subtotal' => $subtotalCents / 100,
                'service_charge' => $serviceCents / 100,
                'pajak' => $taxCents / 100,
                'total' => $totalCents / 100,
            ]);

            foreach ($menus as $menu) {
                $quantity = $quantities[$menu->id];
                $priceCents = (int) round((float) $menu->harga * 100);

                $order->details()->create([
                    'id_menu' => $menu->id,
                    'nama_menu' => $menu->nama_menu,
                    'jumlah' => $quantity,
                    'harga_satuan' => $priceCents / 100,
                    'subtotal' => ($priceCents * $quantity) / 100,
                ]);
            }

            foreach ($requirements as $ingredientId => $required) {
                $ingredient = $lockedIngredients->get($ingredientId);

                $ingredient->decrement('stok', $required);

                OrderIngredientUsage::create([
                    'id_order' => $order->id,
                    'id_bahan' => $ingredient->id,
                    'nama_bahan' => $ingredient->nama_bahan,
                    'jumlah' => $required,
                    'satuan_dasar' => $ingredient->satuan_dasar,
                ]);
            }

            return $order->load(['details', 'ingredientUsages']);
        }, 3);
    }
}