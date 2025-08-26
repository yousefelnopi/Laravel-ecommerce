@extends('Layouts.pages')

@section('title', 'Create News')
@section('page-name', 'Create News')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg p-4">
                    <h2 class="mb-4 text-center">Create New News</h2>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">News Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                name="title" value="{{ old('title') }}" placeholder="Enter news title" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label for="content" class="form-label">News Content</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6"
                                placeholder="Write your news here..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">News Image</label>

                            <div class="custom-file-upload">
                                <input type="file" class="d-none @error('image') is-invalid @enderror" id="image"
                                    name="image" accept="image/*" required>
                                <label for="image" class="btn btn-success px-4 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-upload"></i> Upload Image
                                </label>
                            </div>

                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- Submit --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-5">Publish News</button>
                            <a href="{{ route('news.index') }}" class="btn btn-secondary px-5 ms-2">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
