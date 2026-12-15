@extends('layouts.app')

@section('title', 'Sell Old Mobile Phone - Mobile Sell')

@section('content')
    <section class="page-hero">
        <span class="eyebrow">Instant mobile resale</span>
        <h1>Sell your old phone at the best value</h1>
        <p>Select your phone, answer a few condition questions, receive an instant quote, and schedule a free doorstep pickup.</p>
        <div class="actions">
            <a class="button" href="{{ url('/sell-old-mobile-phone') }}">Sell Your Phone</a>
            <a class="button secondary" href="{{ url('/check-pincode') }}">Check Pickup Availability</a>
        </div>
    </section>

    <div class="grid">
        <article class="card">
            <h2>1. Select Device</h2>
            <p>Choose a brand, model, RAM, and storage variant.</p>
        </article>
        <article class="card">
            <h2>2. Check Condition</h2>
            <p>Answer device-condition questions to calculate an accurate quote.</p>
        </article>
        <article class="card">
            <h2>3. Schedule Pickup</h2>
            <p>Choose an address and convenient pickup slot.</p>
        </article>
    </div>

    <section class="card" style="margin-top: 20px;">
        <h2>Popular Brands</h2>
        <div class="actions">
            <a class="button secondary" href="{{ url('/sell-old-mobile-phone/sell-apple') }}">Apple</a>
            <a class="button secondary" href="{{ url('/sell-old-mobile-phone/sell-xiaomi') }}">Xiaomi</a>
            <a class="button secondary" href="{{ url('/sell-old-mobile-phone/sell-samsung') }}">Samsung</a>
            <a class="button secondary" href="{{ url('/sell-old-mobile-phone/sell-vivo') }}">Vivo</a>
            <a class="button secondary" href="{{ url('/sell-old-mobile-phone/brands') }}">More Brands</a>
        </div>
    </section>
@endsection
