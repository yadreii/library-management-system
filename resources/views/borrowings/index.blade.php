@extends('layouts.app')

@section('title', 'Borrowings')
@section('page_heading', 'Borrowings')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Circulation</span><h1>Borrowing records</h1><p>Track issued books, returns, and overdue items.</p></div>
        <a class="button" href="{{ route('borrowings.create') }}">＋ Issue book</a>
    </div>

    <div class="toolbar">
        <form class="search-form" method="GET" action="{{ route('borrowings.index') }}">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search member or book" aria-label="Search borrowing records">
            <input type="hidden" name="status" value="{{ $status }}">
            <button class="button" type="submit">Search</button>
        </form>
    </div>

    <div class="filter-tabs" aria-label="Borrowing status filters">
        <a class="filter-tab {{ !$status ? 'is-active' : '' }}" href="{{ route('borrowings.index', request()->except('status')) }}">All records</a>
        <a class="filter-tab {{ $status === 'borrowed' ? 'is-active' : '' }}" href="{{ route('borrowings.index', array_merge(request()->except('status'), ['status' => 'borrowed'])) }}">Borrowed</a>
        <a class="filter-tab {{ $status === 'returned' ? 'is-active' : '' }}" href="{{ route('borrowings.index', array_merge(request()->except('status'), ['status' => 'returned'])) }}">Returned</a>
        <a class="filter-tab {{ $status === 'overdue' ? 'is-active' : '' }}" href="{{ route('borrowings.index', array_merge(request()->except('status'), ['status' => 'overdue'])) }}">Overdue</a>
    </div>

    <div class="surface table-wrap">
        <table class="data-table">
            <thead><tr><th>Member</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($borrowings as $borrowing)
                    <tr>
                        <td><a class="book-title" href="{{ route('members.show', $borrowing->member) }}">{{ $borrowing->member->name }}</a><small class="muted">{{ $borrowing->member->member_number }}</small></td>
                        <td><a class="book-title" href="{{ route('books.show', $borrowing->book) }}">{{ $borrowing->book->title }}</a><small class="muted">{{ $borrowing->book->author }}</small></td>
                        <td class="muted">{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td class="muted">{{ $borrowing->due_at->format('M d, Y') }}</td>
                        <td class="muted">{{ $borrowing->returned_at?->format('M d, Y') ?: '—' }}</td>
                        <td><span class="status-badge status-{{ $borrowing->status }}">{{ ucfirst($borrowing->status) }}</span></td>
                        <td><a class="button secondary" href="{{ route('borrowings.show', $borrowing) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><strong>No borrowing records found</strong>Issue a book to create the first transaction.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($borrowings->hasPages())<div class="pagination">{{ $borrowings->links() }}</div>@endif
@endsection

