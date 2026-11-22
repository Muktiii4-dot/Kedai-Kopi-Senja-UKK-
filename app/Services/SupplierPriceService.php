<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SupplierPriceService
{
    /**
     * Mengambil daftar harga bahan dari API Supplier.
     */
    public function getPrices(): array
    {
        $url = rtrim(
            (string) config('services.supplier.url'),
            '/'
        );

        $apiKey = config('services.supplier.key');

        if (empty($url) || empty($apiKey)) {
            throw new RuntimeException(
                'Konfigurasi API Supplier belum lengkap.'
            );
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => $apiKey,
                ])
                ->timeout(
                    (int) config('services.supplier.timeout', 15)
                )
                ->get($url . '/harga-bahan');

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Layanan Supplier tidak dapat diakses. HTTP ' .
                    $response->status()
                );
            }

            $json = $response->json();

            if (
                !is_array($json) ||
                !isset($json['data']) ||
                !is_array($json['data'])
            ) {
                throw new RuntimeException(
                    'Format respons API Supplier tidak valid.'
                );
            }

            if (empty($json['diperbarui'])) {
                throw new RuntimeException(
                    'Tanggal pembaruan supplier tidak tersedia.'
                );
            }

            return $json;

        } catch (Throwable $e) {
            Log::warning('Supplier API gagal diakses.', [
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Tidak dapat mengambil harga dari Supplier. ' .
                'Harga terakhir di database tetap digunakan.',
                previous: $e
            );
        }
    }
}