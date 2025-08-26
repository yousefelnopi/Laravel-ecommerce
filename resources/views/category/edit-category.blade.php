@extends('Layouts.pages')

@section('title', $category['name'])

@section('page-name', 'Section : ' . $category['name'])

@section('content')
    <div class="container mt-5" style="max-width:700px;">
        <div class="card shadow-lg border-0 rounded-4 p-4" style="background: #fefaf3;">
            <h2 class="text-center mb-4" style="color: #143b15; font-family: 'Georgia', serif;">
                Edit Category
            </h2>

            {{-- رسائل النجاح --}}
            @if (session('success'))
                <div class="alert alert-success rounded-pill text-center">
                    {{ session('success') }}
                </div>
            @endif

            {{-- أخطاء الفاليديشن --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-pill">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- الفورم --}}
            <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- اسم الكاتيجوري --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Category Name <span
                            class="text-danger"></span></label>
                    <input type="text" name="name" id="name"
                        class="form-control rounded-pill border-2 p-3 shadow-sm" value="{{ old('name', $category->name) }}"
                        placeholder="Enter category name" required>
                </div>

                {{-- الوصف --}}
                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea name="description" id="description" class="form-control rounded-3 p-3 shadow-sm" rows="4"
                        placeholder="Describe your category...">{{ old('description', $category->description) }}</textarea>
                </div>

                {{-- الصورة --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Category Image</label>
                    @if ($category->image)
                        <div class="mb-3 text-center">
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                class="img-fluid rounded" style="max-width:180px; border:1px solid #ccc;">
                        </div>
                    @endif

                    {{-- زر اختيار الصورة --}}
                    <label class="btn btn-success">
                        Image
                        <input type="file" name="image" id="image" hidden>
                    </label>
                    <small class="text-muted d-block mt-1">Leave empty if you don't want to change the image.</small>
                </div>


                {{-- الحالة --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-bold">Status <span class="text-danger"></span></label>
                    <select name="status" id="status" class="form-select rounded-pill shadow-sm p-2" required>
                        <option value="1" {{ old('status', $category->is_active) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', $category->is_active) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>

                {{-- أزرار --}}
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                        style="background: linear-gradient(45deg, #2ecc71, #27ae60); font-weight:bold;">
                        Update
                    </button>
                    <a href="{{ route('categories.index') }}"
                        class="btn btn-outline-secondary rounded-pill px-4 py-2 shadow-sm">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <br><br>
@endsection
