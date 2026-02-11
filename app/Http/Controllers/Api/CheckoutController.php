<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function applyCoupon(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));

        $items = $this->hydrateItems($data['items']);
        if (count($items) !== count($data['items'])) {
            return response()->json(['message' => 'Biến thể sản phẩm không hợp lệ'], 422);
        }
        $subtotal = $this->calculateSubtotal($items);

        [$promotion, $error] = $this->validatePromotion($data['code'], $items, $subtotal);
        if (!$promotion) {
            return response()->json(['message' => $error ?? 'Mã giảm giá không hợp lệ'], 422);
        }

        $discount = $this->calculateDiscount($promotion, $items, $subtotal);

        return response()->json([
            'promotion' => $promotion,
            'discount_amount' => $discount,
            'subtotal' => $subtotal,
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'shipping_name' => ['nullable', 'string', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address_line' => ['nullable', 'string', 'max:255'],
            'shipping_ward' => ['nullable', 'string', 'max:255'],
            'shipping_district' => ['nullable', 'string', 'max:255'],
            'shipping_province' => ['nullable', 'string', 'max:255'],
            'coupon_code' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'payment_method' => ['required', 'string', Rule::in(Payment::METHODS)],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (!empty($data['coupon_code'])) {
            $data['coupon_code'] = strtoupper(trim($data['coupon_code']));
        }

        $user = $request->user();
        $itemsInput = $data['items'];
        $shippingFee = (float) ($data['shipping_fee'] ?? 0);

        $address = null;
        if (!empty($data['address_id'])) {
            $address = Address::where('user_id', $user->id)->where('id', $data['address_id'])->first();
            if (!$address) {
                return response()->json(['message' => 'Địa chỉ không hợp lệ'], 422);
            }
        }

        return DB::transaction(function () use ($data, $user, $itemsInput, $address, $shippingFee) {
            $productIds = collect($itemsInput)->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');
            $variantIds = collect($itemsInput)->pluck('product_variant_id')->filter()->unique()->all();
            $variants = empty($variantIds)
                ? collect()
                : ProductVariant::whereIn('id', $variantIds)->lockForUpdate()->get()->keyBy('id');

            $items = [];
            $insufficient = [];

            foreach ($itemsInput as $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    continue;
                }
                $variantId = $item['product_variant_id'] ?? null;
                $variant = null;
                if ($variantId) {
                    $variant = $variants->get($variantId);
                    if (!$variant || $variant->product_id !== $product->id || $variant->is_active === false) {
                        return response()->json(['message' => 'Biến thể sản phẩm không hợp lệ'], 422);
                    }
                }
                $quantity = (int) $item['quantity'];
                $stock = $variant ? $variant->stock : $product->stock;
                if ($stock !== null && (int) $stock < $quantity) {
                    $insufficient[] = [
                        'product_id' => $product->id,
                        'product_variant_id' => $variant?->id,
                        'name' => $product->name,
                        'variant' => $this->formatVariantLabel($variant),
                        'stock' => $stock !== null ? (int) $stock : null,
                        'requested' => $quantity,
                    ];
                }
                $items[] = [
                    'product' => $product,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'price' => (float) ($variant && $variant->price !== null ? $variant->price : $product->price),
                ];
            }

            if (!empty($insufficient)) {
                return response()->json([
                    'message' => 'Một số sản phẩm không đủ tồn kho',
                    'items' => $insufficient,
                ], 409);
            }

            $subtotal = $this->calculateSubtotal($items);

            $promotion = null;
            $discount = 0;
            if (!empty($data['coupon_code'])) {
                [$promotion, $error] = $this->validatePromotion($data['coupon_code'], $items, $subtotal);
                if (!$promotion) {
                    return response()->json(['message' => $error ?? 'Mã giảm giá không hợp lệ'], 422);
                }
                $discount = $this->calculateDiscount($promotion, $items, $subtotal);
            }

            $total = max($subtotal + $shippingFee - $discount, 0);

            $shipping = $this->resolveShippingData($data, $address);
            if (!$shipping['shipping_name'] || !$shipping['shipping_phone'] || !$shipping['shipping_address_line']) {
                return response()->json(['message' => 'Vui lòng nhập địa chỉ giao hàng'], 422);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_price' => $total,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'discount_amount' => $discount,
                'coupon_code' => $promotion?->code,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'notes' => $data['notes'] ?? null,
                'shipping_name' => $shipping['shipping_name'],
                'shipping_phone' => $shipping['shipping_phone'],
                'shipping_address_line' => $shipping['shipping_address_line'],
                'shipping_ward' => $shipping['shipping_ward'],
                'shipping_district' => $shipping['shipping_district'],
                'shipping_province' => $shipping['shipping_province'],
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => $item['product_variant_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                if ($item['variant']) {
                    if ($item['variant']->stock !== null) {
                        $item['variant']->decrement('stock', $item['quantity']);
                    }
                } else {
                    if ($item['product']->stock !== null) {
                        $item['product']->decrement('stock', $item['quantity']);
                    }
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $data['payment_method'],
                'amount' => $total,
                'status' => 'pending',
            ]);

            if ($data['payment_method'] === 'wallet') {
                $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);
                if ($wallet->balance < $total) {
                    return response()->json(['message' => 'Số dư ví không đủ.'], 422);
                }
                $wallet->update(['balance' => $wallet->balance - $total]);

                $payment = $order->payments()->orderByDesc('id')->first();
                if ($payment) {
                    $payment->update(['status' => 'completed']);
                }

                WalletTransaction::create([
                    'wallet_id' => $wallet->id,
                    'type' => 'spend',
                    'amount' => $total,
                    'status' => 'completed',
                    'order_id' => $order->id,
                    'payment_id' => $payment?->id,
                    'note' => 'Thanh toán đơn hàng #' . $order->id,
                ]);
            }

            if ($promotion) {
                $promotion->increment('used_count');
                PromotionUsage::create([
                    'promotion_id' => $promotion->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $discount,
                    'used_at' => Carbon::now(),
                ]);
            }

            $cart = Cart::where('user_id', $user->id)->first();
            if ($cart) {
                $cart->items()->where(function ($query) use ($items) {
                    foreach ($items as $item) {
                        $query->orWhere(function ($sub) use ($item) {
                            $sub->where('product_id', $item['product_id']);
                            if ($item['product_variant_id']) {
                                $sub->where('product_variant_id', $item['product_variant_id']);
                            } else {
                                $sub->whereNull('product_variant_id');
                            }
                        });
                    }
                })->delete();
            }

            $order->load(['items.product', 'items.variant', 'payments']);

            $this->notifyAdminsNewOrder($order->id, $total);
            $this->notifyUserOrderPlaced($user->id, $order->id, $total);

            $paymentUrl = null;
            if (in_array($data['payment_method'], ['vnpay', 'momo', 'zalopay'], true)) {
                $frontend = rtrim(config('services.frontend_url'), '/');
                $paymentUrl = $frontend . '/payment?method=' . $data['payment_method'] . '&order_id=' . $order->id . '&amount=' . $total;
            }

            return response()->json([
                'order' => $order,
                'payment' => $order->payments->first(),
                'payment_url' => $paymentUrl,
            ]);
        });
    }

    protected function notifyAdminsNewOrder(int $orderId, float $total): void
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            UserNotification::create([
                'user_id' => $admin->id,
                'title' => 'Đơn hàng mới #' . $orderId,
                'message' => 'Có đơn hàng mới với tổng tiền ' . number_format($total) . ' đ',
                'type' => 'order',
                'data' => [
                    'order_id' => $orderId,
                    'total' => $total,
                ],
            ]);
        }
    }

    protected function notifyUserOrderPlaced(int $userId, int $orderId, float $total): void
    {
        UserNotification::create([
            'user_id' => $userId,
            'title' => 'Đã đặt đơn hàng',
            'message' => 'Cảm ơn bạn đã đặt hàng. Tổng tiền ' . number_format($total) . ' đ',
            'type' => 'order',
            'data' => [
                'order_id' => $orderId,
                'total' => $total,
            ],
        ]);
    }

    private function hydrateItems(array $items): array
    {
        $productIds = collect($items)->pluck('product_id')->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $variantIds = collect($items)->pluck('product_variant_id')->filter()->unique()->all();
        $variants = empty($variantIds)
            ? collect()
            : ProductVariant::whereIn('id', $variantIds)->get()->keyBy('id');

        $result = [];
        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            if (!$product) {
                continue;
            }
            $variantId = $item['product_variant_id'] ?? null;
            $variant = null;
            if ($variantId) {
                $variant = $variants->get($variantId);
                if (!$variant || $variant->product_id !== $product->id || $variant->is_active === false) {
                    continue;
                }
            }
            $result[] = [
                'product' => $product,
                'product_id' => $product->id,
                'product_variant_id' => $variant?->id,
                'variant' => $variant,
                'quantity' => (int) $item['quantity'],
                'price' => (float) ($variant && $variant->price !== null ? $variant->price : $product->price),
            ];
        }
        return $result;
    }

    private function formatVariantLabel(?ProductVariant $variant): ?string
    {
        if (! $variant) {
            return null;
        }

        $attributes = $variant->attributes ?? [];
        if (! is_array($attributes) || empty($attributes)) {
            return $variant->sku ?: null;
        }

        $parts = [];
        foreach ($attributes as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $parts[] = $key . ': ' . $value;
        }

        if (! empty($parts)) {
            return implode(', ', $parts);
        }

        return $variant->sku ?: null;
    }

    private function calculateSubtotal(array $items): float
    {
        return (float) collect($items)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    private function validatePromotion(string $code, array $items, float $subtotal): array
    {
        $promotion = Promotion::where('code', $code)->first();
        if (!$promotion) {
            return [null, 'Mã giảm giá không tồn tại'];
        }

        $now = Carbon::now();
        if ($promotion->is_active === false) {
            return [null, 'Mã giảm giá đang tắt'];
        }
        if ($promotion->start_date && $promotion->start_date->gt($now)) {
            return [null, 'Mã giảm giá chưa đến thời gian sử dụng'];
        }
        if ($promotion->end_date && $promotion->end_date->lt($now)) {
            return [null, 'Mã giảm giá đã hết hạn'];
        }
        if ($promotion->max_uses !== null && $promotion->used_count >= $promotion->max_uses) {
            return [null, 'Mã giảm giá đã hết lượt sử dụng'];
        }
        if ($promotion->min_order_value && $subtotal < $promotion->min_order_value) {
            return [null, 'Đơn hàng chưa đạt giá trị tối thiểu'];
        }

        $totalQty = collect($items)->sum('quantity');
        if ($promotion->min_quantity && $totalQty < $promotion->min_quantity) {
            return [null, 'Số lượng sản phẩm chưa đạt tối thiểu'];
        }

        $promotion->loadMissing('products');
        if ($promotion->products->isNotEmpty()) {
            $eligible = collect($items)->whereIn('product_id', $promotion->products->pluck('id')->all());
            if ($eligible->isEmpty()) {
                return [null, 'Mã giảm giá không áp dụng cho sản phẩm đã chọn'];
            }
        }

        return [$promotion, null];
    }

    private function calculateDiscount(Promotion $promotion, array $items, float $subtotal): float
    {
        $promotion->loadMissing('products');
        $eligibleSubtotal = $subtotal;
        if ($promotion->products->isNotEmpty()) {
            $eligibleSubtotal = (float) collect($items)->whereIn('product_id', $promotion->products->pluck('id')->all())
                ->sum(fn($item) => $item['price'] * $item['quantity']);
        }

        $discount = 0;
        if ($promotion->discount_type === 'percentage') {
            $discount = $eligibleSubtotal * ((float) $promotion->discount_value / 100);
        } else {
            $discount = min((float) $promotion->discount_value, $eligibleSubtotal);
        }

        return round($discount, 2);
    }

    private function resolveShippingData(array $data, ?Address $address): array
    {
        if ($address) {
            return [
                'shipping_name' => $address->name,
                'shipping_phone' => $address->phone,
                'shipping_address_line' => $address->address_line,
                'shipping_ward' => $address->ward,
                'shipping_district' => $address->district,
                'shipping_province' => $address->province,
            ];
        }

        return [
            'shipping_name' => $data['shipping_name'] ?? null,
            'shipping_phone' => $data['shipping_phone'] ?? null,
            'shipping_address_line' => $data['shipping_address_line'] ?? null,
            'shipping_ward' => $data['shipping_ward'] ?? null,
            'shipping_district' => $data['shipping_district'] ?? null,
            'shipping_province' => $data['shipping_province'] ?? null,
        ];
    }
}
