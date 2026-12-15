<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PageRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sell your old phone');
    }

    public function test_public_page_renders(): void
    {
        $response = $this->get('/sell-old-mobile-phone');

        $response->assertOk();
        $response->assertSee('Get the best price');
    }

    public function test_calculator_page_uses_query_page_id(): void
    {
        $response = $this->get('/sell/calculator/page?pageId=2');

        $response->assertOk();
        $response->assertSee('Select your phone');
    }

    public function test_dynamic_page_renders(): void
    {
        $response = $this->get('/brands/apple');

        $response->assertOk();
        $response->assertSee('Brand Detail');
    }

    public function test_admin_page_renders_with_admin_layout(): void
    {
        $response = $this->get('/admin/orders');

        $response->assertOk();
        $response->assertSee('Admin Menu');
        $response->assertSee('Order List');
    }

    public function test_unknown_page_returns_404(): void
    {
        $response = $this->get('/page-that-does-not-exist');

        $response->assertNotFound();
        $response->assertSee('404 Not Found');
    }

    public function test_generated_page_routes_are_registered(): void
    {
        $this->assertTrue(Route::has('page.1'));
        $this->assertTrue(Route::has('page.371'));
        $this->assertTrue(Route::has('page.179'));
    }
}
