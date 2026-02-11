<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyRedemption;
use App\Models\Promotion;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        $points = LoyaltyPoint::where('user_id', $user->id)->orderByDesc('id')->get();
        $redemptions = LoyaltyRedemption::with('promotion')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        $earnRate = (float) (Setting::where('key', 'loyalty_earn_rate')->value('value') ?? 0);
        $redeemRate = (float) (Setting::where('key', 'loyalty_redeem_rate')->value('value') ?? 0);

        $now = Carbon::now();
        $promotions = Promotion::query()
            ->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->orderBy('code')
            ->get();

        return response()->json([
            'points_balance' => (int) $points->sum('points'),
            'points' => $points,
            'redemptions' => $redemptions,
            'earn_rate' => $earnRate,
            'redeem_rate' => $redeemRate,
            'promotions' => $promotions,
        ]);
    }

    public function redeem(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:' . implode(',', LoyaltyRedemption::TYPES),
            'title' => 'nullable|string|max:191',
            'points' => 'required|integer|min:1',
            'promotion_id' => 'nullable|exists:promotions,id',
            'note' => 'nullable|string|max:500',
        ]);

        if ($validated['type'] === 'voucher' && empty($validated['promotion_id'])) {
            return response()->json(['message' => 'Vui lòng chọn mã giảm giá.'], 422);
        }

        $user = $request->user();
        $currentPoints = (int) LoyaltyPoint::where('user_id', $user->id)->sum('points');
        if ($currentPoints < $validated['points']) {
            return response()->json(['message' => 'Bạn không đủ điểm để đổi.'], 422);
        }

        $redemption = LoyaltyRedemption::create([
            'user_id' => $user->id,
            'type' => $validated['type'],
            'title' => $validated['title'] ?? null,
            'points' => $validated['points'],
            'promotion_id' => $validated['type'] === 'voucher' ? $validated['promotion_id'] : null,
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return response()->json([
            'redemption' => $redemption->load('promotion'),
        ], 201);
    }
}
