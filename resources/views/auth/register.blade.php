@extends('Layouts.pages')

@section('page-name', 'Register')
@section('title', 'Register')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-5" style="max-width: 500px; width: 100%; border-radius: 15px;">
        <h2 class="text-center mb-4 fw-bold">Create Account</h2>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">Full Name</label>
                <input type="text"
                       class="form-control form-control-lg @error('name') is-invalid @enderror"
                       id="name" name="name"
                       placeholder="Enter your full name"
                       value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input type="email"
                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                       id="email" name="email"
                       placeholder="Enter your email"
                       value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                <input type="tel"
                       class="form-control form-control-lg @error('phone') is-invalid @enderror"
                       id="phone" name="phone"
                       placeholder="Enter your phone number"
                       value="{{ old('phone') }}" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Profile Image (as button) -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Profile Image</label><br>
                <input type="file"
                       class="d-none @error('image') is-invalid @enderror"
                       id="image" name="image"
                       accept="image/jpeg,image/png,image/jpg,image/webp">
                <button type="button" class="btn btn-sm btn-primary"
                        onclick="document.getElementById('image').click();">
                    Upload Image
                </button>
                <span id="file-name" class="ms-2 text-muted small"></span>
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password"
                       class="form-control form-control-lg @error('password') is-invalid @enderror"
                       id="password" name="password"
                       placeholder="Enter your password"
                       required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                <input type="password"
                       class="form-control form-control-lg"
                       id="password_confirmation" name="password_confirmation"
                       placeholder="Confirm your password"
                       required>
            </div>

            <!-- Seller Option -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" value="1" id="is_seller" name="is_seller">
                <label class="form-check-label" for="is_seller">
                    Register as a seller
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg w-100">Register</button>

            <!-- Links -->
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none">Already have an account? Sign in</a>
            </div>
        </form>
    </div>
</div>

<!-- Small Script to Show File Name -->
<script>
    document.getElementById('image').addEventListener('change', function(){
        const fileName = this.files[0] ? this.files[0].name : '';
        document.getElementById('file-name').textContent = fileName;
    });
</script>
@endsection
