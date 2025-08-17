@extends('layouts.front')

@section('title', 'Freelancer Login - AS-Tech Community')

@section('content')
<style>
/* Login form specific styles to prevent conflicts */
.login-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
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
    background: linear-gradient(to right, #3b82f6, #2563eb);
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
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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
    background: linear-gradient(to right, #3b82f6, #2563eb);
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
    background: linear-gradient(to right, #2563eb, #1d4ed8);
    transform: translateY(-1px);
}
.login-footer {
    text-align: center;
    font-size: 0.875rem;
    color: #6b7280;
}
.login-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}
.login-link:hover {
    color: #2563eb;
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
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
            </svg>
        </div>
        
        <h2 class="login-title">Freelancer Login</h2>
        <p class="login-subtitle">Access your freelancer dashboard</p>
        
        @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                    <p style="margin: 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('freelancer.authenticate') }}" method="POST">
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
            <a href="{{ route('freelancer.form') }}" class="login-link">
                Register as Freelancer
            </a>
        </div>
    </div>
</div>
@endsection
