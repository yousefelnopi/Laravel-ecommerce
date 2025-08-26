@extends('Layouts.pages')

@section('page-name', 'Reset Password')

@section('title', 'Reset Password')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-5" style="max-width: 500px; width: 100%; border-radius: 15px;">
        <h2 class="text-center mb-4 fw-bold">Reset Password</h2>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input
                    type="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ $email ?? old('email') }}"
                    required
                    readonly
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">New Password</label>
                <input
                    type="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    placeholder="Enter new password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                <input
                    type="password"
                    class="form-control form-control-lg"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm new password"
                    required
                >
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg w-100">Reset Password</button>

            <!-- Links -->
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
