@extends('layouts.app')
@section('title', $book->title)
@section('page_heading', 'Book Details')
@section('content')
    <div class="page-header"><div><span class="eyebrow">Collection</span><h1>Book details</h1></div><a class="button secondary" href="{{ route('books.index') }}">Back to books</a></div>
    <article class="surface detail-card">
        @if ($book->cover_url)<img class="detail-cover" src="{{ $book->cover_url }}" alt="Cover of {{ $book->title }}">@else<span class="detail-cover cover-fallback" aria-label="No cover available">&#9635;</span>@endif
        <div><h1>{{ $book->title }}</h1><p class="detail-meta">Written by <strong>{{ $book->author }}</strong></p><p class="detail-meta">Publication year: <strong>{{ $book->year ?: 'Not specified' }}</strong></p>@if ($book->category)<p class="detail-meta">Category: <strong>{{ $book->category->name }}</strong></p>@endif<div class="detail-actions"><a class="button" href="{{ route('books.edit', $book) }}">Edit book</a><a class="button secondary" href="{{ route('books.index') }}">Return to collection</a></div></div>
    </article>
@endsection

