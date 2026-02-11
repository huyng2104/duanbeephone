<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = ProductAttribute::withCount('values')->orderBy('name')->paginate(20);
        return view('admin.product-attributes.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.product-attributes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
        ]);

        ProductAttribute::create($data);
        return redirect()->route('product-attributes.index')->with('success', 'Thuộc tính đã được tạo');
    }

    public function edit(ProductAttribute $productAttribute)
    {
        $attribute = $productAttribute->load('values');
        return view('admin.product-attributes.edit', compact('attribute'));
    }

    public function update(Request $request, ProductAttribute $productAttribute)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
        ]);

        $productAttribute->update($data);
        return redirect()->route('product-attributes.index')->with('success', 'Thuộc tính đã được cập nhật');
    }

    public function destroy(ProductAttribute $productAttribute)
    {
        $productAttribute->delete();
        return redirect()->route('product-attributes.index')->with('success', 'Thuộc tính đã được xóa');
    }

    // Values management
    public function addValue(Request $request, ProductAttribute $productAttribute)
    {
        $data = $request->validate([
            'value' => 'required|string|max:191',
            'meta' => 'nullable|string',
        ]);

        ProductAttributeValue::create([
            'attribute_id' => $productAttribute->id,
            'value' => $data['value'],
            'meta' => $data['meta'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Giá trị đã được thêm');
    }

    public function updateValue(Request $request, ProductAttribute $productAttribute, ProductAttributeValue $value)
    {
        $data = $request->validate([
            'value' => 'required|string|max:191',
            'meta' => 'nullable|string',
        ]);

        $value->update(['value' => $data['value'], 'meta' => $data['meta'] ?? null]);
        return redirect()->back()->with('success', 'Giá trị đã được cập nhật');
    }

    public function deleteValue(ProductAttribute $productAttribute, ProductAttributeValue $value)
    {
        $value->delete();
        return redirect()->back()->with('success', 'Giá trị đã được xóa');
    }
}
