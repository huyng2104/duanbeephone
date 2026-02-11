<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promotion;
use App\Models\Product;
use Carbon\Carbon;

class PromotionTestSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $products = Product::orderBy('id')->take(5)->get();

        $samples = [
            [
                'code' => 'NOITHAT10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_order_value' => 1000000,
                'min_quantity' => 1,
                'max_uses' => 100,
                'used_count' => 3,
                'start_date' => $now->copy()->subDays(5),
                'end_date' => $now->copy()->addDays(30),
                'is_active' => true,
            ],
            [
                'code' => 'SOFA200K',
                'discount_type' => 'fixed',
                'discount_value' => 200000,
                'min_order_value' => 2000000,
                'min_quantity' => 1,
                'max_uses' => 50,
                'used_count' => 12,
                'start_date' => $now->copy()->subDays(1),
                'end_date' => $now->copy()->addDays(15),
                'is_active' => true,
            ],
            [
                'code' => 'GHE5',
                'discount_type' => 'percentage',
                'discount_value' => 5,
                'min_order_value' => null,
                'min_quantity' => 2,
                'max_uses' => null,
                'used_count' => 0,
                'start_date' => $now->copy()->subDays(2),
                'end_date' => null,
                'is_active' => true,
            ],
            [
                'code' => 'TUDO100K',
                'discount_type' => 'fixed',
                'discount_value' => 100000,
                'min_order_value' => 1500000,
                'min_quantity' => 1,
                'max_uses' => 20,
                'used_count' => 5,
                'start_date' => $now->copy()->subDays(10),
                'end_date' => $now->copy()->addDays(5),
                'is_active' => true,
            ],
            [
                'code' => 'TET2026',
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'min_order_value' => 3000000,
                'min_quantity' => 1,
                'max_uses' => 200,
                'used_count' => 40,
                'start_date' => $now->copy()->subDays(20),
                'end_date' => $now->copy()->addDays(10),
                'is_active' => false,
            ],
        ];

        foreach ($samples as $data) {
            $promotion = Promotion::create($data);
            if ($products->count()) {
                $promotion->products()->sync($products->pluck('id')->toArray());
            }
        }
    }
}
