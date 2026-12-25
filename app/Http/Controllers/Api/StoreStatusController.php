<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreStatusController extends Controller
{
    /**
     * Get the current store status, active mode, and operational schedule.
     */
    public function index(): JsonResponse
    {
        $statusInfo = self::calculateStoreStatus();

        return response()->json([
            'success' => true,
            'data' => $statusInfo,
        ], 200);
    }

    /**
     * Update the store status mode (auto, open, closed).
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['nullable', 'string', 'in:auto,open,closed'],
            'status_mode' => ['nullable', 'string', 'in:auto,open,closed'],
            'status' => ['nullable', 'string', 'in:auto,open,closed'],
        ]);

        $mode = $validated['mode'] ?? $validated['status_mode'] ?? $validated['status'] ?? 'auto';

        $statusInfo = Setting::updateStoreInformation(['status_mode' => $mode]);

        return response()->json([
            'success' => true,
            'message' => 'Status toko berhasil diperbarui.',
            'data' => $statusInfo,
        ], 200);
    }

    /**
     * Helper to compute dynamic and override status in Asia/Jakarta timezone.
     */
    public static function calculateStoreStatus(): array
    {
        return Setting::getStoreInformation();
    }
}
