<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductImageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    private function product(array $attributes = []): Product
    {
        $category = Category::create(['name' => 'Image category', 'slug' => 'image-category-'.uniqid()]);

        return Product::create(array_merge([
            'name' => 'Image product',
            'slug' => 'image-product-'.uniqid(),
            'category_id' => $category->id,
            'price' => '3.00',
            'stock' => 4,
        ], $attributes));
    }

    private function payload(Product $product, array $overrides = []): array
    {
        return array_merge([
            'name' => $product->name,
            'category_id' => $product->category_id,
            'price' => $product->price,
            'stock' => $product->stock,
            'is_active' => '1',
            'image_url' => '',
        ], $overrides);
    }

    public function test_editing_a_product_keeps_its_uploaded_image_when_the_url_field_is_blank(): void
    {
        $product = $this->product(['image_url' => '/uploads/products/existing.jpg']);

        $this->actingAs($this->admin())
            ->patch('/admin/products/'.$product->id, $this->payload($product, ['stock' => 9]))
            ->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame(9, $product->stock);
        $this->assertSame('/uploads/products/existing.jpg', $product->image_url);
    }

    public function test_editing_a_product_can_replace_or_clear_a_remote_image_url(): void
    {
        $product = $this->product(['image_url' => 'https://example.test/old.jpg']);
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->patch('/admin/products/'.$product->id, $this->payload($product, [
            'image_url' => 'https://example.test/new.jpg',
        ]))->assertRedirect('/admin/products');
        $this->assertSame('https://example.test/new.jpg', $product->fresh()->image_url);

        $this->patch('/admin/products/'.$product->id, $this->payload($product))
            ->assertRedirect('/admin/products');
        $this->assertNull($product->fresh()->image_url);
    }

    public function test_admin_can_explicitly_remove_a_managed_image(): void
    {
        $product = $this->product(['image_url' => '/uploads/products/remove-me.jpg']);

        $this->actingAs($this->admin())
            ->patch('/admin/products/'.$product->id, $this->payload($product, ['remove_image' => '1']))
            ->assertRedirect('/admin/products');

        $this->assertNull($product->fresh()->image_url);
    }
}
