@extends('layouts.app')
@section('title', 'Books')
@section('page_heading', 'Books')
@section('content')
    <div class="page-header"><div><span class="eyebrow">Collection</span><h1>Books</h1><p>Browse and maintain the library collection.</p></div><a class="button" href="{{ route('books.create') }}">＋ Add book</a></div>
    <div class="toolbar"><form class="search-form book-search-form" method="GET" action="{{ route('books.index') }}" data-book-autocomplete data-suggestions-url="{{ route('books.suggestions') }}" autocomplete="off"><div class="search-input-wrap"><input type="search" name="search" value="{{ request('search') }}" placeholder="Search by title or author" aria-label="Search books" data-autocomplete-input aria-controls="book-suggestions" aria-expanded="false" role="combobox"><div class="autocomplete-menu" id="book-suggestions" data-autocomplete-menu role="listbox" hidden></div></div><button class="button" type="submit">Search</button></form></div>
    <div class="surface table-wrap"><table class="data-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Availability</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>
                        @if ($book->cover_url)
                            <img class="book-cover" src="{{ $book->cover_url }}" alt="Cover of {{ $book->title }}" loading="lazy">
                        @else
                            <span class="book-cover cover-fallback">▥</span>
                        @endif
                    </td>
                    <td><a class="book-title" href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td class="muted">{{ $book->author }}</td>
                    <td class="muted">{{ $book->year ?: '—' }}</td>
                    <td><span class="availability-badge {{ $book->is_available ? 'is-available' : 'is-unavailable' }}">{{ $book->is_available ? 'Available' : 'Borrowed' }}</span></td>
                    <td>
                        <div class="actions"><a class="button secondary" href="{{ route('books.edit', $book) }}">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form data-confirm-delete method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button danger" type="submit">Delete</button>
                            </form>
                        @endif
                        </div>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table></div>
    @if ($books->hasPages())<div class="pagination">{{ $books->links() }}</div>@endif
@endsection
