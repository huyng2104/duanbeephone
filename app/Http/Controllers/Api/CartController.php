<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;

class CartController extends Controller
{
    public function show(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cart->load(['items.product.media', 'items.product.brand', 'items.product.categories', 'items.variant']);

        return response()->json([
            'cart' => $cart,
            'items' => $cart->items,
        ]);
    }

    public function sync(Request $request)
    {
        $data = $request->validate([
            'items' => ['array'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.is_selected' => ['nullable', 'boolean'],
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

        $items = $data['items'] ?? [];
        $variantIds = collect($items)->pluck('product_variant_id')->filter()->unique()->all();
        $variants = empty($variantIds)
            ? collect()
            : ProductVariant::whereIn('id', $variantIds)->get()->keyBy('id');

        $incomingKeys = collect($items)->map(function ($item) {
            $variantId = $item['product_variant_id'] ?? null;
            return $item['product_id'] . '|' . ($variantId ?: 0);
        })->all();

        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            if (! $product) {
                continue;
            }
            $variantId = $item['product_variant_id'] ?? null;
            $variant = null;
            if ($variantId) {
                $variant = $variants->get($variantId);
                if (! $variant || $variant->product_id !== $product->id || $variant->is_active === false) {
                    continue;
                }
            }

            $stock = $variant ? $variant->stock : $product->stock;
            $quantity = (int) $item['quantity'];
            if ($stock !== null && (int) $stock > 0) {
                $quantity = min($quantity, (int) $stock);
            }

            CartItem::updateOrCreate(
                [
                    'cart_id' => $cart->id,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => $variant?->id,
                ],
                [
                    'quantity' => max($quantity, 1),
                    'is_selected' => (bool) ($item['is_selected'] ?? false),
                ]
            );
        }

        if (! empty($incomingKeys)) {
            $cart->items()->get()->each(function (CartItem $existing) use ($incomingKeys) {
                $key = $existing->product_id . '|' . ($existing->product_variant_id ?: 0);
                if (! in_array($key, $incomingKeys, true)) {
                    $existing->delete();
                }
            });
        } else {
            CartItem::where('cart_id', $cart->id)->delete();
        }

        $cart->load(['items.product.media', 'items.product.brand', 'items.product.categories', 'items.variant']);

        return response()->json([
            'cart' => $cart,
            'items' => $cart->items,
        ]);
    }
}
