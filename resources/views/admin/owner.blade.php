@extends('Layouts.pages')

@section('title', 'Create Owner Data')
@section('page-name', 'Create Owner Data')

@section('content')
    <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
        <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 600px; width: 100%;">
            <h3 class="text-center mb-4 fw-bold text-primary">Add Owner Information</h3>

            @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('owners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                        class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Note --}}
                <div class="mb-3">
                    <label for="note" class="form-label fw-semibold">About</label>
                    <textarea id="note" name="note" rows="3"
                        class="form-control rounded-3 @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Social Links --}}
                <div class="mb-3">
                    <label for="facebook" class="form-label fw-semibold">Facebook</label>
                    <input id="facebook" type="text" name="facebook" value="{{ old('facebook') }}"
                        class="form-control rounded-3 @error('facebook') is-invalid @enderror">
                    @error('facebook')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="instagram" class="form-label fw-semibold">Instagram</label>
                    <input id="instagram" type="text" name="instagram" value="{{ old('instagram') }}"
                        class="form-control rounded-3 @error('instagram') is-invalid @enderror">
                    @error('instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="linkedin" class="form-label fw-semibold">LinkedIn</label>
                    <input id="linkedin" type="text" name="linkedin" value="{{ old('linkedin') }}"
                        class="form-control rounded-3 @error('linkedin') is-invalid @enderror">
                    @error('linkedin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">Profile Picture</label>
                    <div class="input-group">
                        <label for="image" class="btn btn-primary rounded-3 px-4">Upload</label>
                        <input id="image" type="file" name="image"
                            class="d-none @error('image') is-invalid @enderror">
                    </div>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-3">
                    Save Data
                </button>
            </form>
        </div>
    </div>
@endsection
