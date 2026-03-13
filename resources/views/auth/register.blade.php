@extends('layouts.auth')
@section('title', 'Register')
@section('subtitle', 'Create a new account')
@section('content')
@if(session('error'))
    <p class="error-text" style="text-align:center;margin-bottom:.8rem">{{ session('error') }}</p>
@endif
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required>
        @error('name') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Minimum 8 characters" required>
        @error('password') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Repeat password" required>
    </div>
    <button type="submit" class="btn btn-primary">Create Account</button>
</form>
<div class="auth-link">Already have an account? <a href="{{ route('login') }}">Sign In</a></div>
@endsection