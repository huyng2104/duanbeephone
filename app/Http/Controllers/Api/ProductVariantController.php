<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        // allow only admin users
        if (auth()->check() && auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $variants = $product->variants()->orderBy('id', 'asc')->get();
        return response()->json($variants);
    }

    public function store(Request $request, Product $product)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $data = $request->validate([
            'sku' => 'nullable|string|max:191|unique:product_variants,sku',
            'price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'attributes' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ]);

        $variant = $product->variants()->create([
            'sku' => $data['sku'] ?? null,
            'price' => $data['price'] ?? null,
            'stock' => $data['stock'] ?? 0,
            'attributes' => $data['attributes'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return response()->json($variant, 201);
    }

    public function show(ProductVariant $variant)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json($variant);
    }

    public function update(Request $request, ProductVariant $variant)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $data = $request->validate([
            'sku' => 'nullable|string|max:191|unique:product_variants,sku,' . $variant->id,
            'price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'attributes' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ]);

        $variant->update($data);
        return response()->json($variant);
    }

    public function destroy(ProductVariant $variant)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $variant->delete();
        return response()->json(null, 204);
    }
}
