@extends('Layouts.pages')

@section('title', 'Edit Profile')
@section('page-name', 'Profile')

@section('content')
    <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
        <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 600px; width: 100%;">
            <h3 class="text-center mb-4 fw-bold text-primary">Edit Your Profile</h3>

            {{-- Success & Error Messages --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Edit Profile Form --}}
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Profile Image --}}
                <div class="text-center mb-4">
                    <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/default-user.png') }}"
                        alt="Profile Image" class="rounded-circle shadow" width="120" height="120">

                    <div class="mt-3">
                        <label for="image" class="btn btn-outline-primary rounded-3 fw-semibold px-4">
                            <i class="bi bi-upload"></i> Upload New Image
                        </label>
                        <input type="file" id="image" name="image"
                            class="d-none @error('image') is-invalid @enderror"
                            onchange="document.getElementById('file-name').textContent = this.files[0]?.name || ''">

                        <div id="file-name" class="mt-2 text-muted small"></div>

                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Old Password --}}
                <div class="mb-3">
                    <label for="old_password" class="form-label fw-semibold">Current Password</label>
                    <input id="old_password" type="password" name="old_password"
                        class="form-control rounded-3 @error('old_password') is-invalid @enderror" required>
                    @error('old_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- New Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">New Password</label>
                    <input id="password" type="password" name="password"
                        class="form-control rounded-3 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="form-control rounded-3">
                </div>

                {{-- Role (Read-Only) --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="role" name="role"
                        value="{{ \App\Models\User::ROLE_SELLER }}" @if ($user->role == \App\Models\User::ROLE_SELLER) checked @endif>
                    <label class="form-check-label fw-semibold" for="role">update as Seller</label>
                </div>


                {{-- Submit --}}
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">
                    Update Profile
                </button>

                <p class="text-center mt-3 mb-0">
                    <a href="{{ route('users.profile') }}"
                        class="text-decoration-none text-secondary fw-semibold">Cancel</a>
                </p>
            </form>
        </div>
    </div>
@endsection
