@extends('layouts.app')
@section('title', 'Select Your Phone')
@section('content')
    <section class="page-hero">
        <span class="eyebrow">Exact value calculator</span>
        <h1>Select your phone</h1>
        <p>Choose your model and storage variant to begin.</p>
    </section>
    <div class="grid">
        @foreach ($variants as $variant)
            <article class="card">
                <h2>{{ $variant->mobileModel->brand->name }} {{ $variant->mobileModel->name }}</h2>
                <p>{{ $variant->name }}</p>
                <form method="POST" action="{{ route('calculator.variant', $variant->id) }}">
                    @csrf
                    <button class="button" type="submit">Select Phone</button>
                </form>
            </article>
        @endforeach
    </div>
@endsection
