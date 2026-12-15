@extends('layouts.app')
@section('title', 'Create Variant')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Create Variant</h1></section>
    <form class="card" method="POST" action="{{ route('admin.catalog.variants.store') }}">
        @csrf
        <label>Model<br><select name="model_id" required style="width:100%;padding:10px;margin:6px 0 14px;">@foreach($models as $model)<option value="{{ $model->id }}">{{ $model->brand->name }} {{ $model->name }}</option>@endforeach</select></label>
        <label>Name<br><input name="name" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>RAM<br><input name="ram_gb" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Storage<br><input name="storage_gb" style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Base Price<br><input type="number" step="0.01" name="base_price" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label>Maximum Price<br><input type="number" step="0.01" name="maximum_price" required style="width:100%;padding:10px;margin:6px 0 14px;"></label>
        <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
        <button class="button" type="submit">Save Variant</button>
    </form>
@endsection
