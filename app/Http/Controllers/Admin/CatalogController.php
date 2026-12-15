<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\StoreModelRequest;
use App\Http\Requests\StoreVariantRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Http\Requests\UpdateModelRequest;
use App\Http\Requests\UpdateVariantRequest;
use App\Models\Brand;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function brands(): View
    {
        $brands = Brand::query()->withCount('models')->orderBy('name')->paginate(25);

        return view('admin.catalog.brands.index', compact('brands'));
    }

    public function createBrand(): View
    {
        return view('admin.catalog.brands.create');
    }

    public function storeBrand(StoreBrandRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['uuid'] = (string) Str::uuid();
        $data['slug'] = Str::slug($data['name']);

        Brand::create($data);

        return redirect()->route('admin.catalog.brands')->with('success', 'Brand created successfully.');
    }

    public function editBrand(Brand $brand): View
    {
        return view('admin.catalog.brands.edit', compact('brand'));
    }

    public function updateBrand(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $brand->update($data);

        return redirect()->route('admin.catalog.brands')->with('success', 'Brand updated successfully.');
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()->route('admin.catalog.brands')->with('success', 'Brand deleted successfully.');
    }

    public function models(): View
    {
        $models = MobileModel::query()->with('brand')->withCount('variants')->orderBy('name')->paginate(25);

        return view('admin.catalog.models.index', compact('models'));
    }

    public function createModel(): View
    {
        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.catalog.models.create', compact('brands'));
    }

    public function storeModel(StoreModelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['uuid'] = (string) Str::uuid();
        $data['slug'] = Str::slug($data['name']);

        MobileModel::create($data);

        return redirect()->route('admin.catalog.models')->with('success', 'Model created successfully.');
    }

    public function editModel(MobileModel $model): View
    {
        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.catalog.models.edit', compact('model', 'brands'));
    }

    public function updateModel(UpdateModelRequest $request, MobileModel $model): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $model->update($data);

        return redirect()->route('admin.catalog.models')->with('success', 'Model updated successfully.');
    }

    public function destroyModel(MobileModel $model): RedirectResponse
    {
        $model->delete();

        return redirect()->route('admin.catalog.models')->with('success', 'Model deleted successfully.');
    }

    public function variants(): View
    {
        $variants = ModelVariant::query()->with('mobileModel.brand')->orderBy('name')->paginate(25);

        return view('admin.catalog.variants.index', compact('variants'));
    }

    public function createVariant(): View
    {
        $models = MobileModel::query()->with('brand')->where('is_active', true)->orderBy('name')->get();

        return view('admin.catalog.variants.create', compact('models'));
    }

    public function storeVariant(StoreVariantRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['uuid'] = (string) Str::uuid();

        ModelVariant::create($data);

        return redirect()->route('admin.catalog.variants')->with('success', 'Variant created successfully.');
    }

    public function editVariant(ModelVariant $variant): View
    {
        $models = MobileModel::query()->with('brand')->where('is_active', true)->orderBy('name')->get();

        return view('admin.catalog.variants.edit', compact('variant', 'models'));
    }

    public function updateVariant(UpdateVariantRequest $request, ModelVariant $variant): RedirectResponse
    {
        $variant->update($request->validated());

        return redirect()->route('admin.catalog.variants')->with('success', 'Variant updated successfully.');
    }

    public function destroyVariant(ModelVariant $variant): RedirectResponse
    {
        $variant->delete();

        return redirect()->route('admin.catalog.variants')->with('success', 'Variant deleted successfully.');
    }
}
