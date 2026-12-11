@extends('layouts.app')
@section('title', 'Create account')
@section('content')
    <h1>Create an account</h1>
    <p>Set up your staff access to the library system.</p>
    <form class="auth-form" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field"><label for="name">Full name</label><input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your full name"></div>
        @error('name')
            <small class="error-text">{{ $message }}</small>
        @enderror
        <div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"></div>
        @error('email')
            <small class="error-text">{{ $message }}</small>
        @enderror
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" placeholder="Minimum 8 characters"></div>
        @error('password')
            <small class="error-text">{{ $message }}</small>
        @enderror
        <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat your password"></div>
        <button class="button" type="submit">Create account</button>
    </form>
    <p class="auth-footer">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
