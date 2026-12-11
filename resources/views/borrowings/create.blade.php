@extends('layouts.app')

@section('title', 'Issue book')
@section('page_heading', 'Issue Book')

@section('content')
    <div class="page-header">
        <div><span class="eyebrow">Circulation</span><h1>Issue a book</h1><p>Choose an active member and an available physical book record.</p></div>
        <a class="button secondary" href="{{ route('borrowings.index') }}">Back to records</a>
    </div>

    <form class="surface form-card" method="POST" action="{{ route('borrowings.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field full">
                <label for="member_search">Active member</label>
                <div class="issue-autocomplete" data-issue-autocomplete data-suggestions-url="{{ route('borrowings.member-suggestions') }}" data-empty-message="No matching members found">
                    <input type="hidden" id="member_id" name="member_id" value="{{ old('member_id', $selectedMember?->id) }}" required>
                    <input id="member_search" type="search" value="{{ $selectedMember ? $selectedMember->member_number . ' — ' . $selectedMember->name : '' }}" placeholder="Search active members..." autocomplete="off" data-issue-search aria-controls="member-suggestions" aria-expanded="false" role="combobox">
                    <div class="issue-autocomplete-menu" id="member-suggestions" data-issue-menu role="listbox" hidden></div>
                </div>
                @if (! $hasMembers)<small class="error-text">There are no active members available.</small>@endif
                @error('member_id')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            <div class="field full">
                <label for="book_search">Available book</label>
                <div class="issue-autocomplete" data-issue-autocomplete data-suggestions-url="{{ route('borrowings.book-suggestions') }}" data-empty-message="No available books found">
                    <input type="hidden" id="book_id" name="book_id" value="{{ old('book_id', $selectedBook?->id) }}" required>
                    <input id="book_search" type="search" value="{{ $selectedBook ? $selectedBook->title . ' — ' . $selectedBook->author : '' }}" placeholder="Search available books..." autocomplete="off" data-issue-search aria-controls="book-suggestions" aria-expanded="false" role="combobox">
                    <div class="issue-autocomplete-menu" id="book-suggestions" data-issue-menu role="listbox" hidden></div>
                </div>
                @if (! $hasBooks)<small class="error-text">There are no available books to issue.</small>@endif
                @error('book_id')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            <div class="field"><label for="borrowed_at">Borrow date</label><input id="borrowed_at" type="date" name="borrowed_at" value="{{ old('borrowed_at', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('borrowed_at')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="due_at">Due date</label><input id="due_at" type="date" name="due_at" value="{{ old('due_at', now()->addDays(14)->toDateString()) }}" min="{{ old('borrowed_at', now()->toDateString()) }}" required>@error('due_at')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field full"><label for="notes">Notes <span class="muted">(optional)</span></label><textarea id="notes" name="notes" rows="4" placeholder="Add a note about this transaction">{{ old('notes') }}</textarea>@error('notes')<small class="error-text">{{ $message }}</small>@enderror</div>
        </div>
        <div class="form-actions"><a class="button secondary" href="{{ route('borrowings.index') }}">Cancel</a><button class="button" type="submit" {{ ! $hasMembers || ! $hasBooks ? 'disabled' : '' }}>Issue book</button></div>
    </form>
@endsection
