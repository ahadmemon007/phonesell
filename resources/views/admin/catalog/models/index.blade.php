@extends('layouts.app')
@section('title', 'Admin - Models')
@section('content')
    <section class="page-hero"><span class="eyebrow">Catalog</span><h1>Models</h1></section>
    @if (session('success')) <div class="card" style="margin-bottom:16px;color:#047857;">{{ session('success') }}</div> @endif
    <div class="card"><a class="button" href="{{ route('admin.catalog.models.create') }}">Add Model</a>
        @foreach ($models as $model)<p><strong>{{ $model->brand->name }} {{ $model->name }}</strong> — {{ $model->variants_count }} variants — <a href="{{ route('admin.catalog.models.edit',$model) }}">Edit</a></p>@endforeach
        {{ $models->links() }}
    </div>
@endsection
