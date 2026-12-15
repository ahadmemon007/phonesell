<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_lists_active_brands_and_models(): void
    {
        $brand = $this->createBrand();
        $model = $this->createModel($brand);
        $this->createVariant($model);

        $this->get('/sell-old-mobile-phone')
            ->assertOk()
            ->assertSee('Apple')
            ->assertSee('iPhone 13');

        $this->get('/sell-old-mobile-phone/brands')
            ->assertOk()
            ->assertSee('Apple');

        $this->get('/sell-old-mobile-phone/sell-apple')
            ->assertOk()
            ->assertSee('iPhone 13');
    }

    public function test_model_and_variant_pages_render(): void
    {
        $brand = $this->createBrand();
        $model = $this->createModel($brand);
        $variant = $this->createVariant($model);

        $this->get('/sell-old-mobile-phone/iphone-13')
            ->assertOk()
            ->assertSee('Sell Old iPhone 13')
            ->assertSee('128 GB');

        $this->get('/sell-old-mobile-phone/iphone-13/'.$variant->uuid)
            ->assertOk()
            ->assertSee('4 GB / 128 GB')
            ->assertSee('24,400');
    }

    public function test_search_suggestions_return_matching_models(): void
    {
        $brand = $this->createBrand();
        $model = $this->createModel($brand);

        $this->getJson('/search/suggestions?q=iphone')
            ->assertOk()
            ->assertJsonFragment(['name' => $model->name])
            ->assertJsonFragment(['brand' => 'Apple']);
    }

    public function test_admin_can_create_brand_model_and_variant(): void
    {
        $this->post('/admin/catalog/brands', [
            'name' => 'Samsung',
            'is_active' => 1,
            'is_popular' => 1,
            'sort_order' => 2,
        ])->assertRedirect(route('admin.catalog.brands'));

        $brand = Brand::where('name', 'Samsung')->firstOrFail();

        $this->post('/admin/catalog/models', [
            'brand_id' => $brand->id,
            'name' => 'Galaxy S24',
            'is_active' => 1,
            'is_top_selling' => 1,
            'sort_order' => 1,
        ])->assertRedirect(route('admin.catalog.models'));

        $model = MobileModel::where('name', 'Galaxy S24')->firstOrFail();

        $this->post('/admin/catalog/variants', [
            'model_id' => $model->id,
            'name' => '8 GB / 256 GB',
            'ram_gb' => '8 GB',
            'storage_gb' => '256 GB',
            'base_price' => 50000,
            'maximum_price' => 55000,
            'is_active' => 1,
        ])->assertRedirect(route('admin.catalog.variants'));

        $this->assertDatabaseHas('model_variants', [
            'model_id' => $model->id,
            'name' => '8 GB / 256 GB',
            'maximum_price' => 55000,
        ]);
    }

    public function test_inactive_catalog_records_are_not_publicly_visible(): void
    {
        $brand = $this->createBrand(['is_active' => false]);
        $model = $this->createModel($brand, ['is_active' => false]);

        $this->get('/sell-old-mobile-phone/sell-apple')->assertNotFound();
        $this->get('/sell-old-mobile-phone/iphone-13')->assertNotFound();
        $this->getJson('/search/suggestions?q=iphone')->assertExactJson([]);
    }

    private function createBrand(array $attributes = []): Brand
    {
        return Brand::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'name' => 'Apple',
            'slug' => 'apple',
            'is_active' => true,
            'is_popular' => true,
            'sort_order' => 1,
        ], $attributes));
    }

    private function createModel(Brand $brand, array $attributes = []): MobileModel
    {
        return MobileModel::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'brand_id' => $brand->id,
            'name' => 'iPhone 13',
            'slug' => 'iphone-13',
            'is_active' => true,
            'is_top_selling' => true,
            'sort_order' => 1,
        ], $attributes));
    }

    private function createVariant(MobileModel $model, array $attributes = []): ModelVariant
    {
        return ModelVariant::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'model_id' => $model->id,
            'name' => '4 GB / 128 GB',
            'ram_gb' => '4 GB',
            'storage_gb' => '128 GB',
            'base_price' => 22000,
            'maximum_price' => 24400,
            'is_active' => true,
        ], $attributes));
    }
}
