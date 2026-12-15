@extends('layouts.app')
@section('title', 'Your Selling Price')
@section('content')
    <section class="page-hero">
        <span class="eyebrow">Quote generated</span>
        <h1>Your selling price</h1>
        <p>{{ $quote->variant->mobileModel->brand->name }} {{ $quote->variant->mobileModel->name }} — {{ $quote->variant->name }}</p>
    </section>
    <article class="card">
        <h2>₹{{ number_format($quote->final_price) }}</h2>
        <p>Quote expires: {{ $quote->expires_at->format('d M Y, h:i A') }}</p>
        <h3>Price Summary</h3>
        <p>Base price: ₹{{ number_format($quote->base_price) }}</p>
        <p>Condition deduction: -₹{{ number_format($quote->condition_deduction) }}</p>
        <p>Accessory bonus: +₹{{ number_format($quote->accessory_bonus) }}</p>
        <p>Processing fee: -₹{{ number_format($quote->processing_fee) }}</p>
        <p>IMEI validation fee: -₹{{ number_format($quote->imei_validation_fee) }}</p>
        <p><strong>Total: ₹{{ number_format($quote->final_price) }}</strong></p>
        <p>Final value will be confirmed after physical inspection.</p>
        <div class="actions">
            <a class="button" href="{{ url('/sell/checkout/address/local') }}">Sell Now</a>
            <a class="button secondary" href="{{ route('quote.recalculate') }}">Recalculate</a>
        </div>
    </article>
@endsection
