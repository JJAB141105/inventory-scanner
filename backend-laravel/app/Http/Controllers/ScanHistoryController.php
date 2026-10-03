<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ScanHistory;
use App\Services\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ScanHistoryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'max:10240'],
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('image');
        $path = $file->store('scans', 'public');

        try {
            $aiService = app(AIService::class);
            $result = $aiService->scanImage(
                Storage::disk('public')->path($path),
                $file->getMimeType()
            );

            $product = Product::with(['subcategory', 'unitOfMeasurement', 'productLocations'])->where('codigo_ia', $result['codigo_ia'])->first();

            $scanHistory = ScanHistory::create([
                'user_id' => $request->user()?->id,
                'product_id' => $product?->id,
                'image_url' => Storage::disk('public')->url($path),
                'confidence' => $result['confianza'],
                'response_time_s' => $result['response_time_s'] ?? 0,
                'scanned_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'scan_id' => $scanHistory->id,
                    'codigo_ia' => $result['codigo_ia'],
                    'confianza' => $result['confianza'],
                    'bounding_box' => $result['bounding_box'] ?? [],
                    'product' => $product ? [
                        'id' => $product->id,
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'subcategory' => $product->subcategory->name,
                        'unitOfMeasurement' => $product->unitOfMeasurement->name,
                        'productLocations' => [
                            $product->productLocations
                        ],
                        'sale_price' => $product->sale_price,
                        'is_active' => $product->is_active ? 'activo' : 'inactivo'
                    ] : null,
                ],
            ]);
        } catch (\RuntimeException $e) {
            Storage::disk('public')->delete($path);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (ValidationException $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }
    }

    public function index(Request $request): JsonResponse
    {
        $query = ScanHistory::with(['user', 'product'])
            ->orderBy('scanned_at', 'desc');

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('from_date')) {
            $query->where('scanned_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('scanned_at', '<=', $request->to_date ?? now());
        }

        $perPage = min($request->get('per_page', 15), 100);
        $scans = $query->paginate($perPage);

        return response()->json($scans);
    }

    public function show(int $id): JsonResponse
    {
        $scan = ScanHistory::with(['user', 'product'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $scan,
        ]);
    }
}