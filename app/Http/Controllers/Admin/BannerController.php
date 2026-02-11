<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::paginate(15);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'image' => 'required|image|max:4096',
            'link' => 'nullable|url',
            'position' => 'required|in:home,category,product',
            'active' => 'required|boolean',
        ]);
        $path = $request->file('image')->store('banners', 'public');
        $validated['image_url'] = '/storage/' . $path;

        Banner::create($validated);
        return redirect('/admin/banners')->with('success', 'Tạo banner thành công');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'image' => 'nullable|image|max:4096',
            'link' => 'nullable|url',
            'position' => 'required|in:home,category,product',
            'active' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            if (!empty($banner->image_url) && str_starts_with($banner->image_url, '/storage/')) {
                $oldPath = ltrim(str_replace('/storage/', '', $banner->image_url), '/');
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('banners', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $banner->update($validated);
        return redirect('/admin/banners')->with('success', 'Cập nhật banner thành công');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect('/admin/banners')->with('success', 'Xóa banner thành công');
    }
}
