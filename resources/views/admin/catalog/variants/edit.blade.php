@extends('layouts.app')
@section('title', 'Edit Variant')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Edit Variant</h1></section>
    <form class="card" method="POST" action="{{ route('admin.catalog.variants.update',$variant) }}">
        @csrf @method('PUT')
        <label>Model<br><select name="model_id" required style="width:100%;padding:10px;margin:6px 0 14px;">@foreach($models as $model)<option value="{{ $model->id }}" @selected($model->id==$variant->model_id)>{{ $model->brand->name }} {{ $model->name }}</option>@endforeach</select></label>
        <label>Name<br><input name="name" value="{{ $variant->name }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>RAM<br><input name="ram_gb" value="{{ $variant->ram_gb }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Storage<br><input name="storage_gb" value="{{ $variant->storage_gb }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Base Price<br><input type="number" step="0.01" name="base_price" value="{{ $variant->base_price }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Maximum Price<br><input type="number" step="0.01" name="maximum_price" value="{{ $variant->maximum_price }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label><input type="checkbox" name="is_active" value="1" @checked($variant->is_active)> Active</label>
        <button class="button" type="submit">Update Variant</button>
    </form>
@endsection
