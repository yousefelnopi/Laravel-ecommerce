@extends('Layouts.pages')

@section('title', 'MSG')
@section('page-name', 'UR : MSG')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h4><i class="bi bi-envelope"></i> Send Message</h4>
                    </div>
                    <div class="card-body">

                        {{-- معلومات المستلم --}}
                        <div class="mb-4 text-center">
                            <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/default.png') }}"
                                alt="User Image" class="rounded-circle shadow"
                                style="width: 100px; height: 100px; object-fit: cover;">
                            <h5 class="mt-2">{{ $user->name }}</h5>
                        </div>

                        {{-- فورم الرسالة --}}
                        <form action="{{ route('messages.store', $user->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                    required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea name="message" id="message" rows="5"
                                    class="form-control @error('message') is-invalid @enderror"
                                    required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-send"></i> Send
                                </button>
                                <a href="{{ route('messages.index') }}" class="btn btn-secondary px-4 py-2 rounded-pill">
                                    <i class="bi bi-arrow-left"></i> Cancel
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
