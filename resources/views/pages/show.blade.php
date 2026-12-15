@extends('layouts.app')

@section('title', $page['title'].' - '.config('app.name', 'Mobile Sell'))

@section('content')
    <div class="breadcrumb">
        <a href="{{ url('/') }}">Home</a> / {{ $page['section'] }}
    </div>

    <section class="page-hero">
        <span class="eyebrow">{{ $page['section'] }}</span>
        <h1>{{ $page['title'] }}</h1>
        <p>{{ $page['purpose'] }}</p>
    </section>

    <div class="grid">
        <article class="card">
            <span class="status">Page Ready</span>
            <h2>Page Details</h2>
            <p>This route is generated from the complete page inventory and is ready for feature-specific implementation.</p>
            <code class="route-code">{{ request()->path() === '/' ? '/' : '/'.request()->path() }}</code>
        </article>

        <article class="card">
            <h2>Current State</h2>
            <p>Use this page for loading, empty, error, success, confirmation, and permission-denied states.</p>
            <div class="actions">
                <a class="button" href="{{ url('/sell-old-mobile-phone') }}">Start Selling</a>
                <a class="button secondary" href="{{ url('/') }}">Back Home</a>
            </div>
        </article>

        <article class="card">
            <h2>Implementation Notes</h2>
            <p>Page number: {{ $page['number'] }}</p>
            <p>Original route: <code>{{ $page['url'] }}</code></p>
            @if (!empty($routeParameters))
                <p>Route parameters: <code>{{ json_encode($routeParameters) }}</code></p>
            @endif
        </article>
    </div>
@endsection
