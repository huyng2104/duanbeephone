<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $items = Wishlist::with(['product.media', 'product.categories', 'product.brand'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $item = Wishlist::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $validated['product_id'],
        ]);

        $item->load(['product.media', 'product.categories', 'product.brand']);

        return response()->json([
            'item' => $item,
        ], 201);
    }

    public function destroy(Request $request, Product $product)
    {
        $user = $request->user();
        Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->delete();

        return response()->json(['success' => true]);
    }
}
