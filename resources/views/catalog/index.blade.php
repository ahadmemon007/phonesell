@extends('layouts.app')

@section('title', 'Sell Old Mobile Phone - Instant Cash')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">Sell old mobile phone</span>
        <h1>Get the best price for your phone</h1>
        <p>Search your model, check its condition, and receive an instant estimate.</p>
        <form method="GET" action="{{ route('catalog.index') }}" style="margin-top:20px;display:flex;gap:10px;max-width:620px;">
            <input name="q" value="{{ $query }}" placeholder="Search phone or brand" aria-label="Search phone or brand" style="flex:1;padding:13px;border:0;border-radius:8px;">
            <button class="button" type="submit">Search</button>
        </form>
    </section>

    @if ($query !== '')
        <section class="card" style="margin-bottom:20px;">
            <h2>Search results for "{{ $query }}"</h2>
            @forelse ($searchResults as $model)
                <a href="{{ route('catalog.model', $model->slug) }}" style="display:block;padding:12px;border-bottom:1px solid var(--border);text-decoration:none;">
                    {{ $model->brand->name }} {{ $model->name }}
                </a>
            @empty
                <p>No matching phones found.</p>
            @endforelse
        </section>
    @endif

    <section class="card" style="margin-bottom:20px;">
        <h2>Popular Brands</h2>
        <div class="actions">
            @foreach ($popularBrands as $brand)
                <a class="button secondary" href="{{ route('catalog.brand', $brand->slug) }}">{{ $brand->name }}</a>
            @endforeach
        </div>
    </section>

    <section>
        <h2>Top Selling Phones</h2>
        <div class="grid">
            @foreach ($topModels as $model)
                <article class="card">
                    <h3>{{ $model->brand->name }} {{ $model->name }}</h3>
                    @if ($model->variants->isNotEmpty())
                        <p>Up to ₹{{ number_format($model->variants->max('maximum_price')) }}</p>
                    @endif
                    <a class="button" href="{{ route('catalog.model', $model->slug) }}">Get Exact Value</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
