@extends('layouts.app')
@section('title', 'Edit Brand')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Edit Brand</h1></section>
    <form class="card" method="POST" action="{{ route('admin.catalog.brands.update',$brand) }}">
        @csrf @method('PUT')
        <label>Name<br><input name="name" value="{{ old('name',$brand->name) }}" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Logo URL<br><input name="logo_url" value="{{ old('logo_url',$brand->logo_url) }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$brand->is_active))> Active</label><br>
        <label><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular',$brand->is_popular))> Popular</label><br>
        <label>Sort Order<br><input type="number" name="sort_order" value="{{ old('sort_order',$brand->sort_order) }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Meta Title<br><input name="meta_title" value="{{ old('meta_title',$brand->meta_title) }}" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Meta Description<br><textarea name="meta_description" style="width:100%;padding:10px;margin:6px 0 14px;">{{ old('meta_description',$brand->meta_description) }}</textarea></label>
        @if ($errors->any()) <div style="color:#b91c1c;">{{ $errors->first() }}</div> @endif
        <button class="button" type="submit">Update Brand</button>
    </form>
@endsection
