@extends('layouts.app')
@section('title', 'Create Model')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Create Model</h1></section>
    <form class="card" method="POST" action="{{ route('admin.catalog.models.store') }}">
        @csrf
        <label>Brand<br><select name="brand_id" required style="width:100%;padding:10px;margin:6px 0 14px;">@foreach($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></label>
        <label>Name<br><input name="name" value="{{ old('name') }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Image URL<br><input name="image_url" value="{{ old('image_url') }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label><input type="checkbox" name="is_active" value="1" checked> Active</label><br>
        <label><input type="checkbox" name="is_top_selling" value="1"> Top Selling</label><br>
        <label>Sort Order<br><input type="number" name="sort_order" value="0" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <button class="button" type="submit">Save Model</button>
    </form>
@endsection
