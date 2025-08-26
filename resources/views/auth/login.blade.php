@extends('Layouts.pages')

@section('page-name' , 'Login')

@section('title' , 'Login')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-5" style="max-width: 500px; width: 100%; border-radius: 15px;">
        <h2 class="text-center mb-4 fw-bold">Sign In</h2>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input
                    type="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input
                    type="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    value="1"
                    id="remember"
                    name="remember"
                >
                <label class="form-check-label" for="remember">
                    Remember me
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>

            <!-- Links -->
            <div class="text-center mt-4">
                <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot your password?</a>
                <br>
                <a href="{{ route('register') }}" class="text-decoration-none">Create an account</a>
            </div>
        </form>
    </div>
</div>
@endsection
