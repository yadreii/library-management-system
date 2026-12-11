@extends('layouts.app')
@section('title', 'Sign in')
@section('auth_page_class', 'login-page')
@section('auth_background', 'images/login-background.webp')
@section('content')
    <h1>Welcome back</h1>
    <p>Sign in to manage your library collection.</p>
    <form class="auth-form" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" @error('email') aria-invalid="true" @enderror></div>
        @error('email')
            <small class="error-text">{{ $message }}</small>
        @enderror
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" placeholder="Enter your password"></div>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p class="auth-footer">New to the library? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
