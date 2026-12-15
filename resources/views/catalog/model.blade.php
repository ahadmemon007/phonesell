@extends('layouts.app')

@section('title', $model->meta_title ?: 'Sell Old '.$model->name)
@section('meta_description', $model->meta_description ?: 'Sell old '.$model->name.' and get an instant quote.')
@section('canonical', route('catalog.model', $model->slug))

@section('content')
    <section class="page-hero">
        <span class="eyebrow">{{ $model->brand->name }}</span>
        <h1>Sell Old {{ $model->name }}</h1>
        <p>{{ $model->meta_description ?: 'Select a variant and answer condition questions for an instant quote.' }}</p>
        @if ($model->image_url)
            <img src="{{ $model->image_url }}" alt="{{ $model->name }}" width="180" height="180" onerror="this.style.display='none'">
        @else
            <div aria-label="{{ $model->name }} image unavailable" style="width:180px;height:180px;border-radius:14px;background:#e2e8f0;display:grid;place-items:center;color:#64748b;">{{ $model->name }}</div>
        @endif
    </section>
    <div class="grid">
        @foreach ($model->variants as $variant)
            <article class="card">
                <h2>{{ $variant->name }}</h2>
                <p>RAM: {{ $variant->ram_gb ?: 'Not specified' }}</p>
                <p>Storage: {{ $variant->storage_gb ?: 'Not specified' }}</p>
                <p>Get up to <strong>₹{{ number_format($variant->maximum_price) }}</strong></p>
                <a class="button" href="{{ route('catalog.variant', [$model->slug, $variant->uuid]) }}">Get Exact Value</a>
            </article>
        @endforeach
    </div>
@endsection
