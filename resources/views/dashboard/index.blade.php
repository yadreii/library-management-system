@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@php
    $availablePercent = $stats['total_books'] > 0 ? round(($stats['available_books'] / $stats['total_books']) * 100) : 0;
    $borrowedPercent = 100 - $availablePercent;
@endphp

@section('content')
    <div class="dashboard-hero">
        <div><span class="eyebrow">Library overview</span><h1>Welcome back, {{ auth()->user()->name }}!</h1><p>Manage your library efficiently.</p></div>
        <div class="hero-date"><span class="hero-date-icon">&#9783;</span><span>{{ now()->format('F d, Y') }}<small>{{ now()->format('h:i A') }}</small></span></div>
    </div>

    <section class="reference-stats" aria-label="Library statistics">
        @foreach ([['Total Books','total_books','red','book'],['Total Members','total_members','blue','members'],['Books Borrowed','borrowed_books','green','exchange'],['Overdue Books','overdue_books','orange','alert']] as [$label,$key,$tone,$icon])
            <article class="reference-stat reference-stat-{{ $tone }}"><span class="reference-stat-icon icon-{{ $icon }}" aria-hidden="true"></span><div><span>{{ $label }}</span><strong>{{ number_format($stats[$key]) }}</strong></div></article>
        @endforeach
    </section>

    <section class="dashboard-reference-grid">
        <article class="panel reference-panel transactions-panel">
            <div class="reference-panel-heading"><div><span class="eyebrow">Circulation</span><h2>Recent transactions</h2></div><a class="panel-link" href="{{ route('borrowings.index') }}">View all <span>&rarr;</span></a></div>
            @if ($recentBorrowings->isEmpty())
                <p class="empty-state">No borrowing activity is available yet.</p>
            @else
                <div class="reference-table-wrap"><table class="data-table reference-table"><thead><tr><th>Borrower</th><th>Book title</th><th>Date</th><th>Status</th></tr></thead><tbody>
                    @foreach ($recentBorrowings->take(5) as $borrowing)
                        <tr><td><strong>{{ $borrowing->member->name }}</strong><small>{{ $borrowing->member->member_number }}</small></td><td>{{ $borrowing->book->title }}</td><td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td><td><span class="reference-status reference-status-{{ $borrowing->status }}">{{ ucfirst($borrowing->status) }}</span></td></tr>
                    @endforeach
                </tbody></table></div>
            @endif
        </article>

        <article class="panel reference-panel overview-panel">
            <div class="reference-panel-heading"><div><span class="eyebrow">Collection</span><h2>Library overview</h2></div><span class="overview-book-icon">&#9635;</span></div>
            <div class="donut-layout"><div class="donut-chart" style="--available: {{ $availablePercent }}%; --borrowed: {{ $borrowedPercent }}%;"><div><strong>{{ number_format($stats['total_books']) }}</strong><small>Books</small></div></div><div class="donut-legend"><span><i class="legend-dot legend-red"></i><b>Available</b><small>{{ number_format($stats['available_books']) }}</small></span><span><i class="legend-dot legend-blue"></i><b>Borrowed</b><small>{{ number_format($stats['borrowed_books']) }}</small></span></div></div>
        </article>
    </section>

    <section class="dashboard-lower-grid">
        <article class="panel dashboard-panel analytics-panel"><div class="panel-heading"><div><span class="eyebrow">Analytics</span><h2>Monthly borrowing summary</h2></div><span class="panel-meta">Last 12 months</span></div><div class="bar-chart" aria-label="Monthly borrowing transactions">@foreach ($monthlyValues as $index => $value)<div class="bar-column"><span class="bar-value">{{ $value }}</span><div class="bar-track"><span class="bar-fill" style="height: {{ max(4, ($value / $monthlyMax) * 100) }}%"></span></div><span class="bar-label">{{ $monthlyLabels[$index] }}</span></div>@endforeach</div><div class="analytics-summary"><span><i class="dot dot-red"></i> Borrowed <strong>{{ number_format($stats['borrowed_books']) }}</strong></span><span><i class="dot dot-blue"></i> Returned <strong>{{ number_format($stats['returned_books']) }}</strong></span><span><i class="dot dot-orange"></i> Overdue <strong>{{ number_format($stats['overdue_books']) }}</strong></span></div></article>
        <article class="panel dashboard-panel quick-panel"><div class="panel-heading"><div><span class="eyebrow">Workspace</span><h2>Quick actions</h2></div></div><div class="quick-actions"><a class="quick-action primary" href="{{ route('books.create') }}">Add Book <span>+</span></a><a class="quick-action" href="{{ route('members.create') }}">Add Member <span>+</span></a><a class="quick-action" href="{{ route('borrowings.create') }}">Issue Book <span>&rarr;</span></a><a class="quick-action" href="{{ route('borrowings.index', ['status' => 'overdue']) }}">Overdue records <span>&rarr;</span></a></div></article>
    </section>

    @if ($overdueBorrowings->isNotEmpty() || $mostBorrowedBooks->isNotEmpty())
        <section class="dashboard-lower-grid dashboard-insights-grid">
            @if ($overdueBorrowings->isNotEmpty())<article class="panel dashboard-panel"><div class="panel-heading"><div><span class="eyebrow">Attention needed</span><h2>Overdue monitoring</h2></div><a class="panel-link" href="{{ route('borrowings.index', ['status' => 'overdue']) }}">View all &rarr;</a></div><div class="overdue-list">@foreach ($overdueBorrowings as $borrowing)<a class="overdue-item" href="{{ route('borrowings.show', $borrowing) }}"><span><strong>{{ $borrowing->book->title }}</strong><small>{{ $borrowing->member->name }}</small></span><em>Due {{ $borrowing->due_at->format('M j, Y') }}</em></a>@endforeach</div></article>@endif
            @if ($mostBorrowedBooks->isNotEmpty())<article class="panel dashboard-panel"><div class="panel-heading"><div><span class="eyebrow">Collection insights</span><h2>Most borrowed books</h2></div></div><div class="most-borrowed-list">@foreach ($mostBorrowedBooks as $book)<div class="most-borrowed-item"><span class="rank">{{ $loop->iteration }}</span><span><strong>{{ $book->title }}</strong><small>{{ $book->author }}</small></span><b>{{ number_format($book->borrowings_count) }} {{ Str::plural('borrow', $book->borrowings_count) }}</b></div>@endforeach</div></article>@endif
        </section>
    @endif
@endsection
