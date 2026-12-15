@extends('layouts.app')
@section('title', 'Edit Model')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Edit Model</h1></section>
    <form class="card" method="POST" action="{{ route('admin.catalog.models.update',$model) }}">
        @csrf @method('PUT')
        <label>Brand<br><select name="brand_id" required style="width:100%;padding:10px;margin:6px 0 14px;">@foreach($brands as $brand)<option value="{{ $brand->id }}" @selected($brand->id==$model->brand_id)>{{ $brand->name }}</option>@endforeach</select></label>
        <label>Name<br><input name="name" value="{{ old('name',$model->name) }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Image URL<br><input name="image_url" value="{{ old('image_url',$model->image_url) }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label><input type="checkbox" name="is_active" value="1" @checked($model->is_active)> Active</label><br>
        <label><input type="checkbox" name="is_top_selling" value="1" @checked($model->is_top_selling)> Top Selling</label><br>
        <label>Sort Order<br><input type="number" name="sort_order" value="{{ $model->sort_order }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <button class="button" type="submit">Update Model</button>
    </form>
@endsection
