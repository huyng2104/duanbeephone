<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductVariantApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_variant_with_token()
    {
        // create user and token
        $user = User::factory()->create(['role' => 'admin', 'password' => bcrypt('secret')]);
        $token = $user->createToken('test')->plainTextToken;

        $product = Product::factory()->create();

        // create variant
        $resp = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/products/' . $product->id . '/variants', [
                'sku' => 'SKU123',
                'price' => 9.99,
                'stock' => 10,
                'attributes' => ['Color' => 'Red'],
            ]);

        $resp->assertStatus(201)->assertJsonFragment(['sku' => 'SKU123']);

        $id = $resp->json('id');

        // duplicate sku should fail
        $resp2 = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/products/' . $product->id . '/variants', [
                'sku' => 'SKU123',
            ]);
        $resp2->assertStatus(422);

        // update variant
        $resp3 = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/variants/' . $id, [
                'price' => 12.5,
            ]);
        $resp3->assertStatus(200)->assertJsonFragment(['price' => 12.5]);

        // delete
        $resp4 = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/variants/' . $id);
        $resp4->assertStatus(204);
    }
}
