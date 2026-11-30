<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagination_preserves_filters_and_returns_the_next_products(): void
    {
        $category = Category::create(['name' => 'Pantry', 'slug' => 'pantry']);
        for ($index = 1; $index <= 25; $index++) {
            Product::create([
                'name' => 'Rice '.$index, 'slug' => 'rice-'.$index,
                'category_id' => $category->id, 'price' => $index, 'stock' => 5,
            ]);
        }
        $response = $this->get('/browse?category='.$category->id.'&sort=price_asc&in_stock=1&page=2');
        $response->assertOk()->assertSee('aria-label="Pagination"', false)->assertSee('data-list-region', false);
        $response->assertViewHas('products', function ($products) {
            return $products->currentPage() === 2
                && $products->total() === 25
                && $products->first()->name === 'Rice 13'
                && str_contains($products->nextPageUrl(), 'sort=price_asc');
        });
        $this->get('/recommendations?page=2')->assertOk()->assertViewHas('recommendations', fn ($products) => $products->currentPage() === 2);
    }

    public function test_demo_data_can_be_seeded_twice_without_duplicating_or_deducting_stock_again(): void
    {
        $this->seed(DemoSeeder::class);
        $stocks = Product::orderBy('id')->pluck('stock', 'id')->all();
        $this->seed(DemoSeeder::class);
        $this->assertDatabaseCount('products', 48);
        $this->assertDatabaseCount('orders', 36);
        $this->assertDatabaseCount('users', 13);
        $this->assertSame($stocks, Product::orderBy('id')->pluck('stock', 'id')->all());
        $shopper = User::where('email', 'demo.customer@example.test')->firstOrFail();
        $this->assertSame(18, $shopper->orders()->count());
        $this->actingAs($shopper)->get('/orders?page=2')->assertOk()->assertSee('DEMO-');
        $this->assertSame(0, Product::where('stock', '<', 0)->count());
        $this->assertSame('paid', Order::where('status', 'delivered')->first()->payment_status);
    }
}
