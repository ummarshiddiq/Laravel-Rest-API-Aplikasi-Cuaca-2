<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class RegionController extends Controller
{
    /**
     * Mengambil data wilayah dari API utama
     * dan API cadangan.
     */
    private function fetchRegions(array $urls): array
    {
        foreach ($urls as $url) {
            try {
                $response = Http::acceptJson()
                    ->connectTimeout(10)
                    ->timeout(25)
                    ->retry(2, 500)
                    ->get($url);

                $response->throw();

                $items = $response->json('data');

                if (!is_array($items)) {
                    throw new \RuntimeException(
                        'Format JSON wilayah tidak valid.'
                    );
                }

                $regions = [];

                foreach ($items as $item) {
                    $code = $item['code']
                        ?? $item['id']
                        ?? null;

                    $name = $item['name'] ?? null;

                    if (!$code || !$name) {
                        continue;
                    }

                    $regions[] = [
                        'code' => (string) $code,
                        'name' => (string) $name,
                    ];
                }

                if (count($regions) === 0) {
                    throw new \RuntimeException(
                        'Data wilayah kosong.'
                    );
                }

                return $regions;

            } catch (Throwable $e) {
                Log::warning(
                    'API wilayah gagal: ' . $url,
                    ['error' => $e->getMessage()]
                );
            }
        }

        throw new \RuntimeException(
            'Semua sumber API wilayah gagal diakses.'
        );
    }

    /**
     * GET /api/wilayah/provinces
     */
    public function provinces(): JsonResponse
    {
        try {
            $data = Cache::remember(
                'wilayah_provinces_v2',
                now()->addHours(12),
                function () {

                    return $this->fetchRegions([
                        'https://www.emsifa.com/api-wilayah-indonesia/v2/provinces.json',
                        'https://wilayah.id/api/provinces.json',
                    ]);

                }
            );

            return response()->json([
                'success' => true,
                'message' => 'Data provinsi berhasil dimuat.',
                'data' => $data,
            ]);

        } catch (Throwable $e) {

            Log::error(
                'Gagal mengambil provinsi',
                ['error' => $e->getMessage()]
            );

            return response()->json([
                'success' => false,
                'message' => 'Data provinsi belum dapat diakses. Periksa koneksi internet atau sertifikat SSL PHP.',
                'data' => [],
            ], 502);
        }
    }

    /**
     * GET /api/wilayah/regencies/{provinceCode}
     */
    public function regencies(
        string $provinceCode
    ): JsonResponse {

        if (!preg_match('/^[0-9]{2}$/', $provinceCode)) {

            return response()->json([
                'success' => false,
                'message' => 'Kode provinsi tidak valid.',
                'data' => [],
            ], 422);
        }

        try {

            $data = Cache::remember(
                'wilayah_regencies_v2_' . $provinceCode,
                now()->addHours(12),
                function () use ($provinceCode) {

                    return $this->fetchRegions([
                        "https://www.emsifa.com/api-wilayah-indonesia/v2/regencies/{$provinceCode}.json",
                        "https://wilayah.id/api/regencies/{$provinceCode}.json",
                    ]);

                }
            );

            return response()->json([
                'success' => true,
                'message' => 'Data kabupaten/kota berhasil dimuat.',
                'data' => $data,
            ]);

        } catch (Throwable $e) {

            Log::error(
                'Gagal mengambil kabupaten/kota',
                [
                    'province_code' => $provinceCode,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Data kabupaten/kota belum dapat diakses.',
                'data' => [],
            ], 502);
        }
    }
}
