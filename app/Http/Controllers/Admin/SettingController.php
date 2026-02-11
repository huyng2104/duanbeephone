<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\ActivityLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $history = ActivityLog::where('action', 'settings.update')
            ->with('actor')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
        return view('admin.settings.index', compact('settings', 'history'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'nullable|string|max:191',
            'shop_email' => 'nullable|email',
            'shop_phone' => 'nullable|string',
            'shop_address' => 'nullable|string',
            'shop_description' => 'nullable|string',
            'shipping_fee' => 'nullable|numeric|min:0',
            'shipping_provider' => 'nullable|string|max:191',
            'brand_name' => 'nullable|string|max:191',
            'brand_logo_url' => 'nullable|url',
            'system_email' => 'nullable|email',
            'ai_recommend_enabled' => 'nullable|boolean',
            'ai_recommend_provider' => 'nullable|string|max:191',
            'ai_recommend_api_key' => 'nullable|string|max:191',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        ActivityLog::create([
            'actor_id' => session('admin_id'),
            'action' => 'settings.update',
            'meta' => json_encode(['status' => 'success']),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect('/admin/settings')->with('success', 'Cập nhật cài đặt thành công');
    }
}
