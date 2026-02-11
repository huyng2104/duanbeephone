<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::truncate();

        Product::create([
            'name' => 'Sofa Minimal',
            'description' => 'Sofa 3 chỗ, vải cao cấp, màu xám.',
            'price' => 499.99,
        ]);

        Product::create([
            'name' => 'Bàn ăn gỗ',
            'description' => 'Bàn ăn 6 chỗ bằng gỗ sồi.',
            'price' => 899.00,
        ]);
    }
}
