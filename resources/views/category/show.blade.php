@extends('Layouts.pages')

@section('title', $category['name'])

@section('page-name', 'Section : ' . $category['name'])

@section('content')
    <div class="container mt-5">
        {{-- عرض بيانات الكاتيجوري --}}
        <div class="Categories-section mt-150 mb-150">
            <div class="container">
                <div class="row align-items-center">
                    <!-- النصوص -->
                    <div class="col-md-6">
                        <div class="section-title text-left">
                            <h3>
                                <span class="orange-text">Section :</span> {{ $category->name }}
                            </h3>
                            <p>
                                <span style="color: rgb(214, 164, 27)">Desc :</span> {{ $category->description }}
                            </p>

                            <a href="{{ route('users.other.profile', $category->user->id) }}" style="text-decoration: none;">
                                <div style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <!-- الدائرة -->
                                    <div
                                        style="
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #143b15;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        ">
                                        {{ strtoupper(substr($category->user->name ?? 'U', 0, 1)) }}
                                    </div>

                                    <!-- الاسم -->
                                    <span style="color: #143b15; font-weight: 600;">
                                        {{ $category->user->name ?? 'Unknown Owner' }}
                                    </span>
                                </div>
                            </a>

                            {{-- ازرار التعديل والحذف --}}
                            @if (Auth::check() && Auth::id() == $category->user_id)
                                <div class="mt-2 d-flex gap-2">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="btn btn-sm btn-success">Edit</a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this category?');">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- الصورة -->
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                            class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>
        </div>

        <hr>

        {{-- زرار إضافة منتج --}}
        <div class="my-4 text-center">
            @if (Auth::check() && Auth::id() == $category->user_id)
                <a href="{{ route('products.create', [$category->id]) }}"
                    class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                    style="font-weight:bold; background: linear-gradient(45deg, #0a4723, #0c4e28);">
                    Add Product
                </a>
            @endif
        </div>
        <hr>

        {{-- عرض المنتجات --}}
        <div class="more-products mb-150">
            <div class="container">
                {{-- Section Title --}}
                <div class="row">
                    <div class="col-lg-8 offset-lg-2 text-center">
                        <div class="section-title">
                            <h3>
                                <span class="orange-text">{{ $category->name }}</span> Products
                            </h3>
                            <p>
                                Explore all products under this category.
                            </p>
                            <span class="badge bg-success fs-6 px-3 py-2" style="border-radius: 20px;">
                                Count: {{ $category->products->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Products List --}}
                {{-- Products List --}}
                @if ($category->products->count() > 0)
                    <div class="row">
                        @foreach ($category->products as $product)
                            <div class="col-lg-4 col-md-6 text-center mb-4">
                                <div class="single-product-item shadow-sm position-relative"
                                    style="border-radius: 15px; transition: 0.3s; background: #fff;">

                                    {{-- أزرار التحكم (Edit / Delete) لصاحب الكاتيجوري --}}
                                    @if (Auth::check() && Auth::id() == $category->user_id)
                                        <div class="position-absolute d-flex gap-2"
                                            style="top:12px; right:12px; z-index:10;">
                                            <a href="{{ route('products.edit', $product->id) }}"
                                                class="btn btn-sm btn-outline-success rounded-circle px-2 py-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-circle px-2 py-1">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    {{-- صورة المنتج --}}
                                    <div class="product-image" style="border-radius: 15px 15px 0 0; overflow: hidden;">
                                        <a href="{{ route('products.show', $product->id) }}">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    style="height: 220px; object-fit: cover; width: 100%;">
                                            @else
                                                <img src="{{ asset('assets/img/feature-bg.jpg') }}" alt="Default Product"
                                                    style="height: 220px; object-fit: cover; width: 100%;">
                                            @endif
                                        </a>
                                    </div>

                                    {{-- محتوى الكارت --}}
                                    <div class="p-3">
                                        <h4 class="fw-bold">{{ $product->name }}</h4>
                                        <p class="product-price text-success fw-bold fs-5 mb-1">
                                            {{ number_format($product->price, 2) }} EGP
                                        </p>
                                        <p class="text-muted" style="font-size: 14px;">
                                            {{ Str::limit($product->description, 80) }}
                                        </p>

                                        {{-- Add to Cart (لو المستخدم مش هو صاحب الكاتيجوري) --}}
                                        @if (Auth::check() && Auth::id() !== $category->user_id)
                                            <form action="{{ route('cart.items.store', $product->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn text-white px-4 py-2"
                                                    style="background-color: #0d6e33; border-radius: 25px;">
                                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-muted mt-4">No Products Available</p>
                @endif

            </div>
        </div>

        {{-- Extra CSS --}}
        <style>
            .single-product-item:hover {
                transform: translateY(-8px);
                box-shadow: 0px 8px 18px rgba(0, 0, 0, 0.15);
            }

            .single-product-item h4 {
                min-height: 48px;
                /* يظبط لو الاسم طويل */
            }
        </style>

    </div>

    </div>
@endsection
