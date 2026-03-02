<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSearchApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_results()
    {
        $category = Category::factory()->create(['name' => 'TestCat']);
        $brand = Brand::factory()->create(['name' => 'TestBrand']);
        $product = Product::factory()->create([
            'title' => 'Test Product',
            'description' => 'A great product',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 100,
            'stock' => 10,
        ]);

        $response = $this->getJson('/api/v1/products/search?q=Test');
        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Test Product']);
    }

    public function test_search_filters_by_category()
    {
        $category = Category::factory()->create(['name' => 'CatA']);
        $product = Product::factory()->create([
            'title' => 'CatA Product',
            'category_id' => $category->id,
        ]);
        $response = $this->getJson('/api/v1/products/search?q=CatA&category_id=' . $category->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'CatA Product']);
    }

    public function test_search_filters_by_brand()
    {
        $brand = Brand::factory()->create(['name' => 'BrandA']);
        $product = Product::factory()->create([
            'title' => 'BrandA Product',
            'brand_id' => $brand->id,
        ]);
        $response = $this->getJson('/api/v1/products/search?q=BrandA&brand_id=' . $brand->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'BrandA Product']);
    }

    public function test_search_pagination()
    {
        Product::factory()->count(25)->create(['title' => 'PaginateMe']);
        $response = $this->getJson('/api/v1/products/search?q=PaginateMe&per_page=20');
        $response->assertStatus(200)
            ->assertJsonPath('meta.per_page', 20);
    }
}
