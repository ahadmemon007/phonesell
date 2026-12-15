@extends('layouts.app')
@section('title', 'Admin - Brands')
@section('content')
    <div class="breadcrumb"><a href="{{ url('/admin') }}">Admin</a> / Catalog / Brands</div>
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Brands</h1><p>Manage supported mobile brands.</p></section>
    @if (session('success')) <div class="card" style="margin-bottom:16px;color:#047857;">{{ session('success') }}</div> @endif
    <div class="card">
        <div class="actions"><a class="button" href="{{ route('admin.catalog.brands.create') }}">Add Brand</a></div>
        <table style="width:100%;border-collapse:collapse;margin-top:16px;">
            <thead><tr><th align="left">Name</th><th>Status</th><th>Popular</th><th>Models</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($brands as $brand)
                <tr><td style="padding:12px 4px;">{{ $brand->name }}</td><td>{{ $brand->is_active ? 'Active':'Inactive' }}</td><td>{{ $brand->is_popular?'Yes':'No' }}</td><td>{{ $brand->models_count }}</td><td><a href="{{ route('admin.catalog.brands.edit',$brand) }}">Edit</a></td></tr>
            @endforeach
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $brands->links() }}</div>
    </div>
@endsection
