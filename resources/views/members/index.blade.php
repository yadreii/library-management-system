@extends('layouts.app')

@section('title', 'Members')
@section('page_heading', 'Members')

@section('content')
    <div class="page-header">
        <div>
            <span class="eyebrow">Directory</span>
            <h1>Members</h1>
            <p>Manage library members and their current account status.</p>
        </div>
        <a class="button" href="{{ route('members.create') }}">＋ Add member</a>
    </div>

    <div class="toolbar">
        <form class="search-form" method="GET" action="{{ route('members.index') }}">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search member ID, name, email, or phone" aria-label="Search members">
            <button class="button" type="submit">Search</button>
        </form>
    </div>

    <div class="surface table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Member ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td><a class="book-title" href="{{ route('members.show', $member) }}">{{ $member->member_number }}</a></td>
                        <td>{{ $member->name }}</td>
                        <td class="muted">{{ $member->email ?: ($member->phone ?: 'No contact details') }}</td>
                        <td><span class="status-badge status-{{ $member->status }}">{{ ucfirst($member->status) }}</span></td>
                        <td class="muted">{{ $member->joined_at?->format('M d, Y') ?: '—' }}</td>
                        <td><div class="actions"><a class="button secondary" href="{{ route('members.show', $member) }}">View</a><a class="button secondary" href="{{ route('members.edit', $member) }}">Edit</a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><strong>No members found</strong>Try a different search or add the first member.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($members->hasPages())
        <div class="pagination">{{ $members->links() }}</div>
    @endif
@endsection

