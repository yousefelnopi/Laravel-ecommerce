@extends('Layouts.pages')

@section('page-name', 'Forgot Password')

@section('title', 'Forgot Password')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-5" style="max-width: 500px; width: 100%; border-radius: 15px;">
        <h2 class="text-center mb-4 fw-bold">Reset Password</h2>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <p class="text-center mb-4">Enter your email address and we'll send you a link to reset your password.</p>

        <form action="{{ route('password.email') }}" method="POST">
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

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg w-100">Send Reset Link</button>

            <!-- Links -->
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
