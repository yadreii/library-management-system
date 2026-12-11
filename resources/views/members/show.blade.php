@extends('layouts.app')

@section('title', $member->name)
@section('page_heading', 'Member Details')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Directory</span><h1>Member details</h1><p>Review this member's profile and account status.</p></div>
        <a class="button secondary" href="{{ route('members.index') }}">Back to members</a>
    </div>

    <article class="surface member-detail-card">
        <div class="member-profile"><span class="member-avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</span><div><span class="eyebrow">{{ $member->member_number }}</span><h2>{{ $member->name }}</h2><span class="status-badge status-{{ $member->status }}">{{ ucfirst($member->status) }}</span></div></div>
        <div class="member-details-grid">
            <div><span class="eyebrow">Email address</span><strong>{{ $member->email ?: 'Not provided' }}</strong></div>
            <div><span class="eyebrow">Phone number</span><strong>{{ $member->phone ?: 'Not provided' }}</strong></div>
            <div><span class="eyebrow">Joined</span><strong>{{ $member->joined_at?->format('M d, Y') ?: 'Not provided' }}</strong></div>
            <div class="member-address"><span class="eyebrow">Address</span><strong>{{ $member->address ?: 'Not provided' }}</strong></div>
        </div>
        <div class="detail-actions"><a class="button" href="{{ route('members.edit', $member) }}">Edit member</a><a class="button secondary" href="{{ route('members.index') }}">Return to directory</a></div>
    </article>
@endsection

