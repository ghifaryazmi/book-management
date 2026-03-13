@extends('layouts.auth')
@section('title', 'Login')
@section('subtitle', 'Sign in to your account')
@section('content')
@if(session('error'))
    <p class="error-text" style="text-align:center;margin-bottom:.8rem">{{ session('error') }}</p>
@endif
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
        @error('password') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Sign In</button>
    @if($errors->any() && !$errors->has('email') && !$errors->has('password'))
    <p class="error-text" style="text-align:center;margin-top:.8rem">{{ $errors->first() }}</p>
    @endif
</form>
<div class="auth-link">Don't have an account? <a href="{{ route('register') }}">Register</a></div>
@endsection