@extends('layouts.app')

@section('title', 'Edit member')
@section('page_heading', 'Edit Member')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Directory</span><h1>Edit member</h1><p>Update {{ $member->member_number }} without changing its history.</p></div>
        <a class="button secondary" href="{{ route('members.show', $member) }}">Back to details</a>
    </div>

    <form class="surface form-card" method="POST" action="{{ route('members.update', $member) }}">
        @csrf
        @method('PUT')
        <div class="member-id-panel"><span class="eyebrow">Member ID</span><strong>{{ $member->member_number }}</strong><small>This ID is permanent.</small></div>
        <div class="form-grid">
            <div class="field full"><label for="name">Full name</label><input id="name" type="text" name="name" value="{{ old('name', $member->name) }}" required>@error('name')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="email">Email address <span class="muted">(optional)</span></label><input id="email" type="email" name="email" value="{{ old('email', $member->email) }}">@error('email')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="phone">Phone number <span class="muted">(optional)</span></label><input id="phone" type="text" name="phone" value="{{ old('phone', $member->phone) }}">@error('phone')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field full"><label for="address">Address <span class="muted">(optional)</span></label><textarea id="address" name="address" rows="4">{{ old('address', $member->address) }}</textarea>@error('address')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="joined_at">Joined date</label><input id="joined_at" type="date" name="joined_at" value="{{ old('joined_at', $member->joined_at?->format('Y-m-d')) }}">@error('joined_at')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="active" @selected(old('status', $member->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $member->status) === 'inactive')>Inactive</option></select>@error('status')<small class="error-text">{{ $message }}</small>@enderror</div>
        </div>
        <div class="form-actions"><a class="button secondary" href="{{ route('members.show', $member) }}">Cancel</a><button class="button" type="submit">Save changes</button></div>
    </form>
@endsection

