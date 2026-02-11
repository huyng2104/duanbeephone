<?php

namespace App\Http\Controllers\Admin;

use App\Models\Promotion;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::orderByDesc('id')->paginate(15);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.promotions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promotions',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'min_quantity' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
        ]);

        $data = $validated;
        $data['is_active'] = (bool) ($validated['is_active'] ?? false);
        unset($data['products']);
        $promotion = Promotion::create($data);
        if (!empty($validated['products'])) {
            $promotion->products()->sync($validated['products']);
        }
        return redirect('/admin/promotions')->with('success', 'Tạo khuyến mãi thành công');
    }

    public function show(Promotion $promotion)
    {
        $promotion->load(['products', 'usages.user', 'usages.order']);
        return view('admin.promotions.show', compact('promotion'));
    }

    public function edit(Promotion $promotion)
    {
        $products = Product::orderBy('name')->get();
        $selectedProducts = $promotion->products->pluck('id')->toArray();
        return view('admin.promotions.edit', compact('promotion', 'products', 'selectedProducts'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promotions,code,' . $promotion->id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'min_quantity' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
        ]);

        $data = $validated;
        $data['is_active'] = (bool) ($validated['is_active'] ?? false);
        unset($data['products']);
        $promotion->update($data);
        if (array_key_exists('products', $validated)) {
            $promotion->products()->sync($validated['products'] ?? []);
        }
        return redirect('/admin/promotions')->with('success', 'Cập nhật khuyến mãi thành công');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect('/admin/promotions')->with('success', 'Xóa khuyến mãi thành công');
    }
}
