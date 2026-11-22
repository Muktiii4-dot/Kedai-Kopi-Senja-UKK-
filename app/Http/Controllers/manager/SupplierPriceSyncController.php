<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Services\SupplierPriceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class SupplierPriceSyncController extends Controller
{
    public function sync(SupplierPriceService $supplierService)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Ambil data dari API Supplier
        |--------------------------------------------------------------------------
        */

        try {
            $response = $supplierService->getPrices();
        } catch (Throwable $e) {
            return redirect()
                ->route('manager.kelola-bahan')
                ->with(
                    'error',
                    $e->getMessage()
                );
        }

        $supplierDate = $response['diperbarui'];

        /*
        |--------------------------------------------------------------------------
        | 2. Validasi tanggal pembaruan
        |--------------------------------------------------------------------------
        */

        $dateValidator = Validator::make(
            ['diperbarui' => $supplierDate],
            ['diperbarui' => ['required', 'date']]
        );

        if ($dateValidator->fails()) {
            return redirect()
                ->route('manager.kelola-bahan')
                ->with(
                    'error',
                    'Tanggal pembaruan dari Supplier tidak valid.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Persiapkan laporan sinkronisasi
        |--------------------------------------------------------------------------
        */

        $updated = 0;
        $skipped = 0;
        $unmatched = [];

        /*
        |--------------------------------------------------------------------------
        | 4. Proses setiap bahan dari API
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use (
                $response,
                $supplierDate,
                &$updated,
                &$skipped,
                &$unmatched
            ) {
                foreach ($response['data'] as $item) {

                    /*
                    |--------------------------------------------------------------------------
                    | Validasi struktur setiap bahan
                    |--------------------------------------------------------------------------
                    */

                    $validator = Validator::make(
                        $item,
                        [
                            'kode' => ['required', 'string', 'max:100'],
                            'nama' => ['required', 'string', 'max:255'],
                            'satuan_dasar' => [
                                'required',
                                'in:g,ml,pcs',
                            ],
                            'harga_per_satuan' => [
                                'required',
                                'numeric',
                                'min:0',
                            ],
                        ]
                    );

                    if ($validator->fails()) {
                        $skipped++;
                        continue;
                    }

                    $kode = trim($item['kode']);

                    $nama = Str::lower(
                        Str::squish($item['nama'])
                    );

                    $satuan = $item['satuan_dasar'];

                    $harga = (float) $item['harga_per_satuan'];

                    /*
                    |--------------------------------------------------------------------------
                    | Cari bahan berdasarkan kode supplier
                    |--------------------------------------------------------------------------
                    */

                    $ingredient = Ingredient::where(
                        'kode_supplier',
                        $kode
                    )->lockForUpdate()->first();

                    /*
                    |--------------------------------------------------------------------------
                    | Jika kode belum tersimpan, cocokkan nama dan satuan
                    |--------------------------------------------------------------------------
                    */

                    if (!$ingredient) {
                        $ingredient = Ingredient::query()
                            ->whereNull('kode_supplier')
                            ->whereRaw(
                                'LOWER(TRIM(nama_bahan)) = ?',
                                [$nama]
                            )
                            ->where('satuan_dasar', $satuan)
                            ->lockForUpdate()
                            ->first();
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Bahan tidak ditemukan
                    |--------------------------------------------------------------------------
                    */

                    if (!$ingredient) {
                        $unmatched[] = [
                            'kode' => $kode,
                            'nama' => $item['nama'],
                        ];

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan satuan cocok
                    |--------------------------------------------------------------------------
                    */

                    if ($ingredient->satuan_dasar !== $satuan) {
                        $skipped++;
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Simpan kode supplier dan harga terbaru
                    |--------------------------------------------------------------------------
                    */

                    $ingredient->update([
                        'kode_supplier' => $kode,
                        'harga_satuan' => $harga,
                        'harga_supplier_terakhir_update' => $supplierDate,
                    ]);

                    $updated++;
                }
            });

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('manager.kelola-bahan')
                ->with(
                    'error',
                    'Sinkronisasi gagal. Tidak ada perubahan harga yang diterapkan.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Tampilkan hasil sinkronisasi
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('manager.kelola-bahan')
            ->with('sync_result', [
                'updated' => $updated,
                'skipped' => $skipped,
                'unmatched' => $unmatched,
                'supplier_date' => $supplierDate,
            ]);
    }
}