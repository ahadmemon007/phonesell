<?php

use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/sell-old-mobile-phone', [CatalogController::class, 'home'])->name('catalog.index');
Route::get('/sell-old-mobile-phone/brands', [CatalogController::class, 'brands'])->name('catalog.brands');
Route::get('/sell-old-mobile-phone/sell-{brand}', [CatalogController::class, 'brand'])->name('catalog.brand');
Route::get('/sell-old-mobile-phone/{model}', [CatalogController::class, 'model'])->name('catalog.model');
Route::get('/sell-old-mobile-phone/{model}/{variant}', [CatalogController::class, 'variant'])->name('catalog.variant');
Route::get('/search/suggestions', [CatalogController::class, 'suggestions'])->name('catalog.suggestions');

Route::get('/sell/calculator/page', [CalculatorController::class, 'show'])
    ->name('calculator.show');
Route::post('/sell/calculator/variant/{variant}', [CalculatorController::class, 'selectVariant'])
    ->name('calculator.variant');
Route::post('/sell/calculator/page/{pageId}', [CalculatorController::class, 'save'])
    ->name('calculator.save');
Route::get('/sell/calculator/calculate', [CalculatorController::class, 'calculate'])
    ->name('calculator.calculate');
Route::get('/sell/quote/details/{quote}', [CalculatorController::class, 'quote'])
    ->name('quote.details');
Route::get('/sell/quote/recalculate', [CalculatorController::class, 'recalculate'])
    ->name('quote.recalculate');

Route::prefix('admin/catalog')->name('admin.catalog.')->group(function () {
    Route::get('brands', [AdminCatalogController::class, 'brands'])->name('brands');
    Route::get('brands/create', [AdminCatalogController::class, 'createBrand'])->name('brands.create');
    Route::post('brands', [AdminCatalogController::class, 'storeBrand'])->name('brands.store');
    Route::get('brands/{brand}/edit', [AdminCatalogController::class, 'editBrand'])->name('brands.edit');
    Route::put('brands/{brand}', [AdminCatalogController::class, 'updateBrand'])->name('brands.update');
    Route::delete('brands/{brand}', [AdminCatalogController::class, 'destroyBrand'])->name('brands.destroy');

    Route::get('models', [AdminCatalogController::class, 'models'])->name('models');
    Route::get('models/create', [AdminCatalogController::class, 'createModel'])->name('models.create');
    Route::post('models', [AdminCatalogController::class, 'storeModel'])->name('models.store');
    Route::get('models/{model}/edit', [AdminCatalogController::class, 'editModel'])->name('models.edit');
    Route::put('models/{model}', [AdminCatalogController::class, 'updateModel'])->name('models.update');
    Route::delete('models/{model}', [AdminCatalogController::class, 'destroyModel'])->name('models.destroy');

    Route::get('variants', [AdminCatalogController::class, 'variants'])->name('variants');
    Route::get('variants/create', [AdminCatalogController::class, 'createVariant'])->name('variants.create');
    Route::post('variants', [AdminCatalogController::class, 'storeVariant'])->name('variants.store');
    Route::get('variants/{variant}/edit', [AdminCatalogController::class, 'editVariant'])->name('variants.edit');
    Route::put('variants/{variant}', [AdminCatalogController::class, 'updateVariant'])->name('variants.update');
    Route::delete('variants/{variant}', [AdminCatalogController::class, 'destroyVariant'])->name('variants.destroy');
});

$pageRegistry = require __DIR__.'/page_registry.php';

$uniquePages = collect($pageRegistry)
    ->unique('path')
    ->sort(function (array $a, array $b): int {
        $dynamicDifference = substr_count($a['path'], '{') <=> substr_count($b['path'], '{');

        if ($dynamicDifference !== 0) {
            return $dynamicDifference;
        }

        return strlen($b['path']) <=> strlen($a['path']);
    })
    ->values();

foreach ($uniquePages as $page) {
    if (in_array($page['path'], [
        '/search/suggestions',
        '/sell-old-mobile-phone',
        '/sell-old-mobile-phone/brands',
        '/sell-old-mobile-phone/sell-{brand}',
        '/sell-old-mobile-phone/{model_slug}',
        '/sell-old-mobile-phone/{model_slug}/{variant_slug}',
        '/sell/calculator/page',
        '/sell/quote/details',
        '/sell/quote/recalculate',
        '/admin/catalog/brands',
        '/admin/catalog/brands/create',
        '/admin/catalog/brands/{brand}/edit',
        '/admin/catalog/models',
        '/admin/catalog/models/create',
        '/admin/catalog/models/{model}/edit',
        '/admin/catalog/variants',
        '/admin/catalog/variants/create',
        '/admin/catalog/variants/{variant}/edit',
    ], true)) {
        continue;
    }

    Route::get($page['path'], [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name($page['route_name']);
}

Route::fallback([PageController::class, 'fallback']);
