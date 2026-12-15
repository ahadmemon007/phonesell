@extends('layouts.app')

@section('title', $brand->name.' Mobile Models')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">Sell old {{ $brand->name }}</span>
        <h1>{{ $brand->name }} mobile models</h1>
        <p>Choose your model and storage variant to get an exact selling price.</p>
    </section>
    <div class="grid">
        @foreach ($brand->models as $model)
            <article class="card">
                <h2>{{ $model->name }}</h2>
                @foreach ($model->variants as $variant)
                    <p>{{ $variant->ram_gb }} / {{ $variant->storage_gb }} — Up to ₹{{ number_format($variant->maximum_price) }}</p>
                @endforeach
                <a class="button" href="{{ route('catalog.model', $model->slug) }}">View Model</a>
            </article>
        @endforeach
    </div>
@endsection
