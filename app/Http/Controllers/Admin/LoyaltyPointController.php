<?php

namespace App\Http\Controllers\Admin;

use App\Models\LoyaltyPoint;
use App\Models\LoyaltyRedemption;
use App\Models\Promotion;
use App\Models\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoyaltyPointController extends Controller
{
    public function index()
    {
        $loyaltyPoints = LoyaltyPoint::with('user')->orderByDesc('id')->paginate(15);
        $redemptions = LoyaltyRedemption::with(['user', 'promotion'])->orderByDesc('id')->paginate(15, ['*'], 'redemptions');
        $promotions = Promotion::orderBy('code')->get();

        $earnRate = (float) (Setting::where('key', 'loyalty_earn_rate')->value('value') ?? 0);
        $redeemRate = (float) (Setting::where('key', 'loyalty_redeem_rate')->value('value') ?? 0);

        $totalIssued = (int) LoyaltyPoint::where('points', '>', 0)->sum('points');
        $totalRedeemed = (int) abs((int) LoyaltyPoint::where('points', '<', 0)->sum('points'));
        $activeCustomers = (int) LoyaltyPoint::distinct('user_id')->count('user_id');
        $topCustomers = LoyaltyPoint::selectRaw('user_id, SUM(points) as total_points')
            ->groupBy('user_id')
            ->orderByDesc('total_points')
            ->with('user')
            ->take(3)
            ->get();

        return view('admin.loyalty-points.index', compact(
            'loyaltyPoints',
            'redemptions',
            'promotions',
            'earnRate',
            'redeemRate',
            'totalIssued',
            'totalRedeemed',
            'activeCustomers',
            'topCustomers'
        ));
    }

    public function create()
    {
        return view('admin.loyalty-points.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'points' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        LoyaltyPoint::create($validated);
        return redirect('/admin/loyalty-points')->with('success', 'Thêm điểm thưởng thành công');
    }

    public function saveConfig(Request $request)
    {
        $validated = $request->validate([
            'earn_rate' => 'required|numeric|min:0',
            'redeem_rate' => 'required|numeric|min:0',
        ]);

        Setting::updateOrCreate(['key' => 'loyalty_earn_rate'], ['value' => $validated['earn_rate']]);
        Setting::updateOrCreate(['key' => 'loyalty_redeem_rate'], ['value' => $validated['redeem_rate']]);

        return redirect()->back()->with('success', 'Cập nhật cấu hình điểm thưởng thành công');
    }

    public function redeem(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:' . implode(',', LoyaltyRedemption::TYPES),
            'title' => 'nullable|string|max:191',
            'points' => 'required|integer|min:1',
            'promotion_id' => 'nullable|exists:promotions,id',
            'note' => 'nullable|string',
        ]);

        if ($validated['type'] !== 'voucher') {
            $validated['promotion_id'] = null;
        }

        LoyaltyRedemption::create([
            'user_id' => $validated['user_id'],
            'type' => $validated['type'],
            'title' => $validated['title'],
            'points' => $validated['points'],
            'promotion_id' => $validated['promotion_id'] ?? null,
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Đã tạo yêu cầu đổi điểm');
    }

    public function approveRedemption(Request $request, LoyaltyRedemption $redemption)
    {
        if ($redemption->status !== 'pending') {
            return redirect()->back()->with('error', 'Yêu cầu đã được xử lý');
        }

        $currentPoints = (int) LoyaltyPoint::where('user_id', $redemption->user_id)->sum('points');
        if ($currentPoints < $redemption->points) {
            return redirect()->back()->with('error', 'Không đủ điểm để duyệt');
        }

        LoyaltyPoint::create([
            'user_id' => $redemption->user_id,
            'points' => -1 * $redemption->points,
            'reason' => 'Đổi điểm: ' . ($redemption->title ?: $redemption->type_label),
        ]);

        $redemption->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Đã duyệt đổi điểm');
    }

    public function rejectRedemption(Request $request, LoyaltyRedemption $redemption)
    {
        if ($redemption->status !== 'pending') {
            return redirect()->back()->with('error', 'Yêu cầu đã được xử lý');
        }

        $redemption->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Đã từ chối yêu cầu đổi điểm');
    }

    public function show(LoyaltyPoint $loyaltyPoint)
    {
        $loyaltyPoint->load('user');
        return view('admin.loyalty-points.show', compact('loyaltyPoint'));
    }

    public function edit(LoyaltyPoint $loyaltyPoint)
    {
        return view('admin.loyalty-points.edit', compact('loyaltyPoint'));
    }

    public function update(Request $request, LoyaltyPoint $loyaltyPoint)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        $loyaltyPoint->update($validated);
        return redirect('/admin/loyalty-points')->with('success', 'Cập nhật điểm thưởng thành công');
    }

    public function destroy(LoyaltyPoint $loyaltyPoint)
    {
        $loyaltyPoint->delete();
        return redirect('/admin/loyalty-points')->with('success', 'Xóa điểm thưởng thành công');
    }
}
