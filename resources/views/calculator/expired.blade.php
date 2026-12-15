@extends('layouts.app')
@section('title', 'Quote Expired')
@section('content')
    <section class="page-hero">
        <span class="eyebrow">Quote expired</span>
        <h1>This quote is no longer valid</h1>
        <p>Recalculate your device condition to receive a fresh quote.</p>
    </section>
    <article class="card">
        <a class="button" href="{{ route('quote.recalculate') }}">Recalculate Quote</a>
    </article>
@endsection
