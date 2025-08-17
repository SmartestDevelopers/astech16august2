@extends('layouts.front')

@section('title', 'Client Login - AS-Tech Community')

@section('content')
<style>
/* Login form specific styles to prevent conflicts */
.login-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
    font-family: system-ui, -apple-system, sans-serif;
}
.login-form-card {
    max-width: 28rem;
    width: 100%;
    background: white;
    border-radius: 1rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    padding: 2rem;
}
.login-icon {
    width: 3rem;
    height: 3rem;
    background: linear-gradient(to right, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}
.login-title {
    font-size: 1.875rem;
    font-weight: 800;
    text-align: center;
    color: #111827;
    margin: 1.5rem 0 0.5rem;
}
.login-subtitle {
    text-align: center;
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 2rem;
}
.login-inputs {
    margin: 2rem 0;
}
.login-input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    font-size: 0.875rem;
    color: #111827;
    background: white;
    margin-bottom: 0.5rem;
}
.login-input:focus {
    outline: none;
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}
.login-input:first-child {
    border-top-left-radius: 0.375rem;
    border-top-right-radius: 0.375rem;
}
.login-input:last-child {
    border-bottom-left-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
    margin-bottom: 0;
}
.login-button {
    width: 100%;
    background: linear-gradient(to right, #10b981, #059669);
    color: white;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 0.375rem;
    font-weight: 500;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 1.5rem 0;
}
.login-button:hover {
    background: linear-gradient(to right, #059669, #047857);
    transform: translateY(-1px);
}
.login-footer {
    text-align: center;
    font-size: 0.875rem;
    color: #6b7280;
}
.login-link {
    color: #10b981;
    text-decoration: none;
    font-weight: 500;
}
.login-link:hover {
    color: #059669;
}
.error-message {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    margin-bottom: 1rem;
    font-size: 0.875rem;
}
@media (max-width: 640px) {
    .login-container {
        padding: 1rem;
    }
    .login-form-card {
        padding: 1.5rem;
    }
}
</style>

<div class="login-container">
    <div class="login-form-card">
        <div class="login-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: white;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 10-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
        </div>
        
        <h2 class="login-title">Client Login</h2>
        <p class="login-subtitle">Access your client dashboard</p>
        
        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <p style="margin: 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('client.authenticate') }}" method="POST">
            @csrf
            <div class="login-inputs">
                <input id="email" name="email" type="email" required 
                       class="login-input" 
                       placeholder="Email address" 
                       value="{{ old('email') }}">
                <input id="password" name="password" type="password" required 
                       class="login-input" 
                       placeholder="Password">
            </div>

            <button type="submit" class="login-button">
                Sign in
            </button>
        </form>
        
        <div class="login-footer">
            Don't have an account?
            <a href="{{ route('client.form') }}" class="login-link">
                Register as Client
            </a>
        </div>
    </div>
</div>
@endsection
