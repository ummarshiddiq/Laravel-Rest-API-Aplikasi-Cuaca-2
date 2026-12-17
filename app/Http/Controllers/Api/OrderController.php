<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'province_code' => 'required|string|max:10',
            'province_name' => 'required|string|max:255',
            'city_code' => 'required|string|max:20',
            'city_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi pesanan gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $orderId = DB::table('orders')->insertGetId([
                'customer_name' => $request->customer_name,
                'email' => $request->email,
                'address' => $request->address,
                'province_code' => $request->province_code,
                'province_name' => $request->province_name,
                'city_code' => $request->city_code,
                'city_name' => $request->city_name,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil disimpan.',
                'data' => [
                    'id' => $orderId,
                ],
            ], 201);

        } catch (Throwable $e) {

            Log::error('Gagal menyimpan pesanan', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pesanan. Periksa log Laravel.',
            ], 500);
        }
    }
}
