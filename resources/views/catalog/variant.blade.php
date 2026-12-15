@extends('layouts.app')

@section('title', 'Sell Old '.$model->name.' '.$variant->name)

@section('content')
    <section class="page-hero">
        <span class="eyebrow">{{ $model->brand->name }} / {{ $model->name }}</span>
        <h1>{{ $variant->name }}</h1>
        <p>Get an exact selling price by answering a few device-condition questions.</p>
    </section>
    <article class="card">
        <h2>Estimated Maximum Price</h2>
        <p style="font-size:32px;font-weight:800;color:var(--primary-dark);">₹{{ number_format($variant->maximum_price) }}</p>
        <p>Final price depends on device condition and physical inspection.</p>
        <a class="button" href="{{ url('/sell/calculator/page?pageId=0') }}">Get Exact Value</a>
    </article>
@endsection
