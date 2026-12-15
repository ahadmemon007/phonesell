@extends('layouts.app')
@section('title', 'Admin - Variants')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Variants</h1></section>
    @if (session('success')) <div class="card" style="margin-bottom:16px;color:#047857;">{{ session('success') }}</div> @endif
    <div class="card"><a class="button" href="{{ route('admin.catalog.variants.create') }}">Add Variant</a>
        @foreach ($variants as $variant)<p><strong>{{ $variant->mobileModel->brand->name }} {{ $variant->mobileModel->name }} — {{ $variant->name }}</strong> — ₹{{ number_format($variant->maximum_price) }} — <a href="{{ route('admin.catalog.variants.edit',$variant) }}">Edit</a></p>@endforeach
        {{ $variants->links() }}
    </div>
@endsection
