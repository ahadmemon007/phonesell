@extends('layouts.app')

@section('title', 'Mobile Phone Brands')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">All brands</span>
        <h1>Choose a mobile brand</h1>
        <p>Browse supported mobile brands and their available models.</p>
    </section>
    <div class="grid">
        @foreach ($brands as $brand)
            <article class="card">
                <h2>{{ $brand->name }}</h2>
                <p>{{ $brand->models_count }} active models</p>
                <a class="button" href="{{ route('catalog.brand', $brand->slug) }}">View Models</a>
            </article>
        @endforeach
    </div>
    <div style="margin-top:20px;">{{ $brands->links() }}</div>
@endsection
