@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); width: 100%; max-width: 400px;">
        <h1 style="font-size: 28px; font-weight: bold; margin-bottom: 30px; text-align: center; color: #1a8917;">Login</h1>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Login</button>
        </form>

        <div style="text-align: center; margin-top: 20px; color: #666;">
            Don't have an account? <a href="{{ route('register') }}" style="color: #1a8917; text-decoration: none; font-weight: 600;">Register here</a>
        </div>

        <div style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 6px; font-size: 13px; color: #666;">
            <strong>Demo credentials:</strong><br>
            Email: test@example.com<br>
            Password: password
        </div>
    </div>
</div>
@endsection
