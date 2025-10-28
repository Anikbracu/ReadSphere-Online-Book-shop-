@extends('layouts.app')

{{-- Push custom styles for this page to the layout's 'styles' stack --}}
@push('styles')
<style>
    /* Import a Google Font for better typography */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap');

    /* Basic resets and body styling */
    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Poppins', sans-serif;
        overflow: hidden; /* Hide scrollbars */
    }

    /* Main container for the background image */
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        width: 100vw;
        
        /* * Set your background image here! 
         * Make sure the image is in your `public/images` folder.
        */
        background-image: url("{{ asset('images/background.jpg') }}");
        
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    
    /* Add a dark overlay to make the form pop */
    .login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
    }

    /* Styling for the login form box */
    .login-box {
        position: relative; /* Ensure it's above the overlay */
        max-width: 420px;
        width: 100%;
        padding: 40px;
        background-color: rgba(255, 255, 255, 0.1); /* Semi-transparent white */
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px); /* Frosted glass effect */
        -webkit-backdrop-filter: blur(10px);
        color: white;
        text-align: center;
    }

    .login-box h2 {
        margin-bottom: 10px;
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    .login-box p {
        margin-bottom: 30px;
        color: #eee;
    }

    /* Input field styling */
    .input-field {
        width: 100%;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 8px;
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        font-size: 1rem;
        box-sizing: border-box; /* Important for padding */
    }

    .input-field::placeholder {
        color: #ddd;
    }

    .input-field:focus {
        outline: none;
        border-color: white;
    }
    
    /* Button styling */
    .btn {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-sizing: border-box;
    }

    .btn-login {
        background-color: #007bff;
        margin-bottom: 15px;
    }

    .btn-login:hover {
        background-color: #0056b3;
    }
    
    .btn-register {
        background-color: #28a745;
    }

    .btn-register:hover {
        background-color: #1e7e34;
    }

    /* Links and error messages */
    .forgot-password {
        display: block;
        margin-top: 20px;
        color: #eee;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .forgot-password:hover {
        text-decoration: underline;
    }

    .error-message {
        color: #ff7675; /* A softer red for errors */
        margin-bottom: 15px;
        text-align: left;
        font-size: 0.9rem;
    }

</style>
@endpush

@section('content')
<div class="login-container">
    <div class="login-box">
        <h2>ReadSphere</h2>
        <p>Sign in to start your session</p>

        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email Input --}}
            <div>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="input-field" required>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Password Input --}}
            <div>
                <input type="password" name="password" placeholder="Password" class="input-field" required>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-login">Login</button>
            
            <a href="{{ route('register') }}" class="btn btn-register">
                Register a new membership
            </a>

        </form>

        <a href="#" class="forgot-password">I forgot my password</a>
    </div>
</div>
@endsection
