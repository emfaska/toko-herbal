<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreInformationController extends Controller
{
    /**
     * Get centralized store information (Name, WhatsApp, Address, Maps URL, Schedule, Status, Services).
     */
    public function index(): JsonResponse
    {
        $storeInfo = Setting::getStoreInformation();

        return response()->json([
            'success' => true,
            'message' => 'Informasi toko berhasil diambil.',
            'data' => $storeInfo,
        ], 200);
    }

    /**
     * Update centralized store information (Protected for Flutter Admin).
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'store_name' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'store_tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'store_address' => ['nullable', 'string'],
            'maps_url' => ['nullable', 'string', 'max:1000'],
            'google_maps_url' => ['nullable', 'string', 'max:1000'],
            'status_mode' => ['nullable', 'string', 'in:auto,open,closed'],
            'mode' => ['nullable', 'string', 'in:auto,open,closed'],
            'status' => ['nullable', 'string', 'in:auto,open,closed'],
            'operational_hours' => ['nullable', 'array'],
            'schedule' => ['nullable', 'array'],
            'services' => ['nullable', 'array'],
        ]);

        $updatedInfo = Setting::updateStoreInformation($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Informasi toko berhasil diperbarui.',
            'data' => $updatedInfo,
        ], 200);
    }
}
