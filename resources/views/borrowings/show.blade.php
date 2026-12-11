@extends('layouts.app')

@section('title', 'Borrowing details')
@section('page_heading', 'Transaction Details')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Circulation</span><h1>Transaction details</h1><p>Review the borrowing and return history for this book.</p></div>
        <a class="button secondary" href="{{ route('borrowings.index') }}">Back to records</a>
    </div>

    <article class="surface transaction-detail">
        <div class="transaction-header"><div><span class="eyebrow">Transaction #{{ $borrowing->id }}</span><h1>{{ $borrowing->book->title }}</h1><p class="detail-meta">Borrowed by {{ $borrowing->member->name }} · {{ $borrowing->member->member_number }}</p></div><span class="status-badge status-{{ $borrowing->status }}">{{ ucfirst($borrowing->status) }}</span></div>
        <div class="transaction-grid">
            <div><span class="eyebrow">Book</span><strong>{{ $borrowing->book->title }} by {{ $borrowing->book->author }}</strong></div>
            <div><span class="eyebrow">Member</span><strong>{{ $borrowing->member->name }} ({{ $borrowing->member->member_number }})</strong></div>
            <div><span class="eyebrow">Borrow date</span><strong>{{ $borrowing->borrowed_at->format('M d, Y') }}</strong></div>
            <div><span class="eyebrow">Due date</span><strong>{{ $borrowing->due_at->format('M d, Y') }}</strong></div>
            <div><span class="eyebrow">Return date</span><strong>{{ $borrowing->returned_at?->format('M d, Y') ?: 'Not returned' }}</strong></div>
            <div><span class="eyebrow">Issued by</span><strong>{{ $borrowing->issuer?->name ?: 'Former user' }}</strong></div>
            @if ($borrowing->returner)<div><span class="eyebrow">Returned by</span><strong>{{ $borrowing->returner->name }}</strong></div>@endif
            @if ($borrowing->notes)<div class="transaction-notes"><span class="eyebrow">Notes</span><strong>{{ $borrowing->notes }}</strong></div>@endif
        </div>
        @if (! $borrowing->returned_at)
            <form class="return-panel" method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                @csrf
                @method('PATCH')
                <div class="field"><label for="returned_at">Return date</label><input id="returned_at" type="date" name="returned_at" value="{{ old('returned_at', now()->toDateString()) }}" min="{{ $borrowing->borrowed_at->format('Y-m-d') }}" max="{{ now()->toDateString() }}" required>@error('returned_at')<small class="error-text">{{ $message }}</small>@enderror</div>
                <button class="button" type="submit">Record return</button>
            </form>
        @endif
    </article>
@endsection

