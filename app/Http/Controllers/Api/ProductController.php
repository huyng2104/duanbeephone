<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with(['brand', 'categories', 'media', 'promotions'])
            ->withAvg('reviews', 'rating');

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        if ($request->boolean('is_new')) {
            $query->where('is_new', true);
        }
        if ($request->boolean('is_bestseller')) {
            $query->where('is_bestseller', true);
        }
        if ($request->boolean('has_promotion')) {
            $query->whereHas('promotions', function ($q) {
                $q->where('is_active', true);
            });
        }

        if ($request->filled('category_id')) {
            $raw = $request->input('category_id');
            $ids = is_array($raw) ? $raw : array_filter(explode(',', (string) $raw));
            $query->whereHas('categories', function ($q) use ($ids) {
                $q->whereIn('categories.id', $ids);
            });
        }

        if ($request->filled('brand_id')) {
            $raw = $request->input('brand_id');
            $ids = is_array($raw) ? $raw : array_filter(explode(',', (string) $raw));
            $query->whereIn('brand_id', $ids);
        }

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                    ->orWhere('description', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->input('price_max'));
        }

        if ($request->filled('rating_min')) {
            $query->having('reviews_avg_rating', '>=', (float) $request->input('rating_min'));
        }

        $sort = $request->input('sort');
        if ($sort === 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($sort === 'best_selling') {
            $query->withSum('orderItems', 'quantity')->orderByDesc('order_items_sum_quantity');
        } elseif ($sort === 'popular') {
            $query->withCount('reviews')->orderByDesc('reviews_count');
        } elseif ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } else {
            $query->orderByDesc('id');
        }

        $perPage = (int) $request->input('per_page', 0);
        if ($perPage > 0) {
            return response()->json($query->paginate($perPage));
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        $product->load([
            'media' => function ($q) {
                $q->orderBy('ordering');
            },
            'variants',
            'attributeValues.attribute',
            'categories',
            'brand',
            'reviews' => function ($q) {
                $q->where('status', 'approved')->orderByDesc('id');
            },
            'reviews.user',
            'reviews.images',
        ]);
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:191',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
        ]);

        $product->update($data);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}
