@extends('layouts.app')
@section('title', 'Device Condition - Step '.($pageId + 1))
@section('content')
    <section class="page-hero">
        <span class="eyebrow">Step {{ $pageId + 1 }} of 4</span>
        <h1>Tell us more about your device</h1>
        <p>{{ $variant->mobileModel->brand->name }} {{ $variant->mobileModel->name }} — {{ $variant->name }}</p>
    </section>
    <form class="card" method="POST" action="{{ route('calculator.save', $pageId) }}">
        @csrf
        @foreach ($questions as $question)
            <fieldset style="border:0;border-bottom:1px solid var(--border);padding:18px 0;">
                <legend style="font-weight:700;">{{ $question->title }}</legend>
                @if ($question->description)<p style="color:var(--muted);">{{ $question->description }}</p>@endif
                @foreach ($question->options as $option)
                    <label style="display:block;padding:8px 0;">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                            @checked(($answers[$question->id] ?? null) == $option->id) required>
                        {{ $option->label }}
                    </label>
                @endforeach
            </fieldset>
        @endforeach
        @if ($errors->any())
            <div style="color:#b91c1c;margin:14px 0;">{{ $errors->first() }}</div>
        @endif
        <div class="actions">
            @if ($pageId > 0)
                <button class="button secondary" name="back" value="1" type="submit">Back</button>
            @endif
            <button class="button" type="submit">{{ $pageId === 3 ? 'Calculate Quote' : 'Continue' }}</button>
        </div>
    </form>
@endsection
