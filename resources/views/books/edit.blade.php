@extends('layouts.app')
@section('title', 'Edit book')
@section('page_heading', 'Edit Book')
@section('content')
    <div class="page-header"><div><span class="eyebrow">Collection</span><h1>Edit book</h1><p>Update the details for {{ $book->title }}.</p></div><a class="button secondary" href="{{ route('books.index') }}">Back to books</a></div>
    <form class="surface form-card" method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-grid">
            @if ($book->cover_url)<div class="field full"><label>Current cover</label><img class="cover-preview" src="{{ $book->cover_url }}" alt="Cover of {{ $book->title }}"></div>@endif
            <div class="field full"><label for="cover">New cover photo <span class="muted">(optional · JPG, PNG, WEBP up to 2 MB)</span></label><input id="cover" type="file" name="cover" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">@error('cover')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="title">Title</label><input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" @error('title') aria-invalid="true" @enderror>@error('title')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="author">Author</label><input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" @error('author') aria-invalid="true" @enderror>@error('author')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="year">Publication year</label><input id="year" type="number" name="year" value="{{ old('year', $book->year) }}" @error('year') aria-invalid="true" @enderror>@error('year')<small class="error-text">{{ $message }}</small>@enderror</div>
            <div class="field"><label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">-- Choose a category --</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<small class="error-text">{{ $message }}</small>@enderror</div>
        </div>
        <div class="form-actions"><a class="button secondary" href="{{ route('books.index') }}">Cancel</a><button class="button" type="submit">Save changes</button></div>
    </form>
@endsection

