<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShippingController extends Controller
{
    public function quote(Request $request)
    {
        if ($request->filled('pricing_code')) {
            $data = $request->validate([
                'pricing_code' => ['required', 'string'],
                'area_type' => ['required', 'in:phuong,xa'],
                'weight_kg' => ['required', 'numeric', 'min:0.1'],
            ]);

            $pricing = [
                'noi_tinh' => ['base_weight' => 3.0, 'phuong' => 22000, 'xa' => 30000, 'extra' => 2500],
                'noi_mien' => ['base_weight' => 0.5, 'phuong' => 30000, 'xa' => 35000, 'extra' => 2500],
                'lien_mien_gan' => ['base_weight' => 0.5, 'phuong' => 30000, 'xa' => 37000, 'extra' => 5000],
                'lien_mien_xa' => ['base_weight' => 0.5, 'phuong' => 32000, 'xa' => 40000, 'extra' => 5000],
                'dac_biet_tieu_chuan' => ['base_weight' => 0.5, 'phuong' => 30000, 'xa' => 40000, 'extra' => 5000],
                'dac_biet_nhanh' => ['base_weight' => 0.5, 'phuong' => 40000, 'xa' => 50000, 'extra' => 10000],
            ];

            if (! isset($pricing[$data['pricing_code']])) {
                return response()->json(['message' => 'Bảng giá không hợp lệ.'], 422);
            }

            $rule = $pricing[$data['pricing_code']];
            $base = $rule[$data['area_type']];
            $extraWeight = max((float) $data['weight_kg'] - (float) $rule['base_weight'], 0);
            $steps = $extraWeight > 0 ? (int) ceil($extraWeight / 0.5) : 0;
            $total = (int) ($base + ($steps * $rule['extra']));

            return response()->json([
                'data' => [
                    'total' => $total,
                    'pricing_code' => $data['pricing_code'],
                    'area_type' => $data['area_type'],
                    'weight_kg' => (float) $data['weight_kg'],
                    'steps' => $steps,
                ],
            ]);
        }

        $data = $request->validate([
            'to_district_id' => ['required', 'integer'],
            'to_ward_code' => ['required', 'string'],
            'weight' => ['required', 'integer', 'min:1'],
            'insurance_value' => ['nullable', 'integer', 'min:0'],
        ]);

        $token = env('GHN_TOKEN');
        $shopId = env('GHN_SHOP_ID');
        $fromDistrict = (int) env('GHN_FROM_DISTRICT_ID', 0);
        $fromWard = env('GHN_FROM_WARD_CODE');
        $serviceId = (int) env('GHN_SERVICE_ID', 0);

        if (! $token || ! $shopId || ! $fromDistrict || ! $fromWard || ! $serviceId) {
            return response()->json(['message' => 'Chưa cấu hình GHN.'], 422);
        }

        $payload = [
            'service_id' => $serviceId,
            'insurance_value' => (int) ($data['insurance_value'] ?? 0),
            'from_district_id' => $fromDistrict,
            'from_ward_code' => (string) $fromWard,
            'to_district_id' => (int) $data['to_district_id'],
            'to_ward_code' => (string) $data['to_ward_code'],
            'weight' => (int) $data['weight'],
        ];

        $response = Http::withHeaders([
            'Token' => $token,
            'ShopId' => $shopId,
        ])->post(env('GHN_API_URL', 'https://online-gateway.ghn.vn/shiip/public-api') . '/v2/shipping-order/fee', $payload);

        if (! $response->successful()) {
            return response()->json(['message' => 'Không thể lấy phí ship.'], 422);
        }

        return response()->json($response->json());
    }
}
