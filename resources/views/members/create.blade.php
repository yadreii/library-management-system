@extends('layouts.app')

@section('title', 'Add member')
@section('page_heading', 'Add Member')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Directory</span><h1>Add a member</h1><p>A unique member ID will be generated automatically.</p></div>
        <a class="button secondary" href="{{ route('members.index') }}">Back to members</a>
    </div>

    <form class="surface form-card" method="POST" action="{{ route('members.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field full"><label for="name">Full name</label><input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Member full name" required>@error('name')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="email">Email address <span class="muted">(optional)</span></label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="member@example.com">@error('email')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="phone">Phone number <span class="muted">(optional)</span></label><input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+63 ...">@error('phone')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field full"><label for="address">Address <span class="muted">(optional)</span></label><textarea id="address" name="address" rows="4" placeholder="Member address">{{ old('address') }}</textarea>@error('address')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="joined_at">Joined date <span class="muted">(optional)</span></label><input id="joined_at" type="date" name="joined_at" value="{{ old('joined_at') }}">@error('joined_at')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="active" @selected(old('status', 'active') === 'active')>Active</option><option value="inactive" @selected(old('status') === 'inactive')>Inactive</option></select>@error('status')<small class="error-text">{{ $message }}</small>@enderror</div>
        </div>
        <div class="form-actions"><a class="button secondary" href="{{ route('members.index') }}">Cancel</a><button class="button" type="submit">Save member</button></div>
    </form>
@endsection

