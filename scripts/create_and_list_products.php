<?php
// Script to create a test product and list products via Eloquent (no HTTP)
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

// Create test product if not exists
$existing = Product::where('name', 'Test Sofa')->first();
if (! $existing) {
    $product = Product::create([
        'name' => 'Test Sofa',
        'description' => 'Sample product for Vue test',
        'price' => 1500000,
    ]);
    echo "Created product id: {$product->id}\n";
} else {
    echo "Test product already exists (id: {$existing->id})\n";
}

$all = Product::with('media')->orderBy('id', 'desc')->get();
echo json_encode($all->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
