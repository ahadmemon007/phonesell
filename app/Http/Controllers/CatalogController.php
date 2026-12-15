<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogSearchRequest;
use App\Models\Brand;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function home(CatalogSearchRequest $request): View
    {
        $query = trim((string) $request->validated('q'));

        $popularBrands = Brand::query()
            ->where('is_active', true)
            ->where('is_popular', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(12)
            ->get();

        $topModels = MobileModel::query()
            ->with(['brand', 'variants' => fn ($variants) => $variants->where('is_active', true)->orderBy('maximum_price', 'desc')])
            ->where('is_active', true)
            ->where('is_top_selling', true)
            ->orderBy('sort_order')
            ->limit(12)
            ->get();

        $searchResults = $query !== ''
            ? MobileModel::query()
                ->with(['brand', 'variants' => fn ($variants) => $variants->where('is_active', true)])
                ->where('is_active', true)
                ->where(function ($builder) use ($query) {
                    $builder->where('name', 'like', "%{$query}%")
                        ->orWhere('slug', 'like', "%{$query}%")
                        ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', "%{$query}%"));
                })
                ->orderBy('name')
                ->limit(20)
                ->get()
            : collect();

        return view('catalog.index', compact('popularBrands', 'topModels', 'searchResults', 'query'));
    }

    public function brands(): View
    {
        $brands = Brand::query()
            ->where('is_active', true)
            ->withCount(['models' => fn ($models) => $models->where('is_active', true)])
            ->orderBy('is_popular', 'desc')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(24);

        return view('catalog.brands', compact('brands'));
    }

    public function brand(string $brand): View
    {
        $brand = Brand::query()
            ->where('slug', $brand)
            ->where('is_active', true)
            ->with(['models' => fn ($models) => $models
                ->where('is_active', true)
                ->with(['variants' => fn ($variants) => $variants->where('is_active', true)])
                ->orderBy('is_top_selling', 'desc')
                ->orderBy('sort_order')
                ->orderBy('name')])
            ->firstOrFail();

        return view('catalog.brand', compact('brand'));
    }

    public function model(string $model): View
    {
        $model = MobileModel::query()
            ->where('slug', $model)
            ->where('is_active', true)
            ->with(['brand', 'variants' => fn ($variants) => $variants->where('is_active', true)->orderBy('maximum_price', 'desc')])
            ->firstOrFail();

        return view('catalog.model', compact('model'));
    }

    public function variant(string $model, string $variant): View
    {
        $model = MobileModel::query()
            ->where('slug', $model)
            ->where('is_active', true)
            ->with('brand')
            ->firstOrFail();

        $variant = ModelVariant::query()
            ->where('model_id', $model->id)
            ->where('uuid', $variant)
            ->where('is_active', true)
            ->firstOrFail();

        return view('catalog.variant', compact('model', 'variant'));
    }

    public function suggestions(CatalogSearchRequest $request): JsonResponse
    {
        $query = trim((string) $request->validated('q'));

        if ($query === '') {
            return response()->json([]);
        }

        $models = MobileModel::query()
            ->with('brand')
            ->where('is_active', true)
            ->where(function ($builder) use ($query) {
                $builder->where('name', 'like', "%{$query}%")
                    ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', "%{$query}%"));
            })
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn (MobileModel $model) => [
                'name' => $model->name,
                'brand' => $model->brand?->name,
                'url' => route('catalog.model', $model->slug),
            ]);

        return response()->json($models);
    }
}
