<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Collection;

class OrderTestSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?: User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $products = Product::take(10)->get();
        if ($products->isEmpty()) {
            for ($i = 1; $i <= 5; $i++) {
                $products->push(Product::create([
                    'name' => 'Sản phẩm test ' . $i,
                    'description' => 'Mô tả sản phẩm test ' . $i,
                    'price' => rand(500000, 5000000),
                ]));
            }
        }

        $statuses = Order::STATUSES;

        for ($i = 1; $i <= 10; $i++) {
            $order = Order::create([
                'user_id' => $user->id,
                'status' => $statuses[array_rand($statuses)],
                'total_price' => 0,
                'notes' => 'Đơn test #' . $i,
            ]);

            $itemsCount = min(rand(1, 3), $products->count());
            $picked = $products->random($itemsCount);
            if (!($picked instanceof Collection)) {
                $picked = collect([$picked]);
            }

            $total = 0;
            foreach ($picked as $p) {
                $qty = rand(1, 3);
                $line = $qty * $p->price;
                $total += $line;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'price' => $p->price,
                ]);
            }

            $order->update(['total_price' => $total]);
        }
    }
}
