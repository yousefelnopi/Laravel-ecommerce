@extends('Layouts.pages')

@section('title', 'Create Product')

@section('page-name', 'create product')




@section('content')
    @php
        $category_id = $category->id;
    @endphp
    <div class="container mt-5" style="max-width:700px;">
        <div class="card shadow-lg border-0 rounded-4 p-4" style="background: #fdf9f3;">
            <h2 class="text-center mb-4" style="color: #143b15; font-family: 'Georgia', serif;">
                Add New Product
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
            <form action="{{ route('products.store', $category->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                {{-- اسم المنتج --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Product Name <span class="text-danger">category</span></label>
                    <input type="text" name="name" id="name"
                        class="form-control rounded-pill border-2 p-3 shadow-sm" value="{{ old('name') }}"
                        placeholder="Enter product name" required>
                </div>

                {{-- الوصف --}}
                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea name="description" id="description" class="form-control rounded-3 p-3 shadow-sm" rows="4"
                        placeholder="Describe your product...">{{ old('description') }}</textarea>
                </div>

                {{-- السعر --}}
                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Price <span class="text-danger">product</span></label>
                    <input type="number" name="price" id="price" class="form-control rounded-pill p-3 shadow-sm"
                        step="0.01" min="0" value="{{ old('price') }}" placeholder="0.00" required>
                </div>

                {{-- المخزون --}}
                <div class="mb-3">
                    <label for="stock" class="form-label fw-bold">Stock <span class="text-danger">product</span></label>
                    <input type="number" name="stock" id="stock" class="form-control rounded-pill p-3 shadow-sm"
                        min="0" value="{{ old('stock') }}" placeholder="Quantity" required>
                </div>

                {{-- الصورة --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Product Image</label><br>
                    <label class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
                        Image
                        <input type="file" name="image" id="image" hidden>
                    </label>
                    <small class="text-muted d-block mt-1">Leave empty if you don't want to add an image.</small>
                </div>

                {{-- الحالة --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-bold">Status</label>
                    <select name="status" id="status" class="form-select rounded-pill shadow-sm p-2">
                        <option value="1" {{ old('status') == 1 ? 'selected' : '' }} >Active</option>
                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- زر الحفظ --}}
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                        style="background: linear-gradient(45deg, #062e17, #052e16); font-weight:bold;">
                        Add Product
                    </button>
                    <a href="{{ route('categories.show', $category->id) }}"
                        class="btn btn-outline-secondary rounded-pill px-4 py-2 shadow-sm">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <br><br>
@endsection
