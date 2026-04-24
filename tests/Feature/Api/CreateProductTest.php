<?php

namespace Tests\Feature\Api;

use App\Models\Category\Category;
use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateProductTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        return $user;
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $this->actingAsUser();
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 99.99,
            'category_id' => $category->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Test Product')
            ->assertJsonPath('data.price', '99.99')
            ->assertJsonPath('data.category.id', $category->id);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'category_id' => $category->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_create_product(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 99.99,
            'category_id' => $category->id,
        ]);

        $response->assertStatus(401);
        $this->assertDatabaseMissing('products', ['name' => 'Test Product']);
    }

    public function test_create_product_fails_without_required_fields(): void
    {
        $this->actingAsUser();

        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'description', 'price', 'category_id']);
    }

    public function test_create_product_fails_with_invalid_price(): void
    {
        $this->actingAsUser();
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => -10,
            'category_id' => $category->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['price']);
    }

    public function test_create_product_fails_with_nonexistent_category(): void
    {
        $this->actingAsUser();

        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 49.99,
            'category_id' => 99999,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category_id']);
    }
}
