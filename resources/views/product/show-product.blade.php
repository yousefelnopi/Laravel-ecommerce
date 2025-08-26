@extends('Layouts.pages')

@section('title', $product->name)
@section('page-name', 'Single Product')

@section('content')
    <!-- single product -->
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <!-- صورة المنتج -->
                <div class="col-md-5">
                    <div class="single-product-img">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <img src="{{ asset('assets/img/feature-bg.jpg') }}" alt="Default Product">
                        @endif
                    </div>
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $product->name }}</h3>
                        <p class="single-product-pricing"><span>Price</span> {{ number_format($product->price, 2) }} EGP</p>
                        <p>{{ $product->description }}</p>

                        @if (Auth::id() === $product->category->user_id)
                        @else
                            <div class="single-product-form mt-3">
                                {{-- ✅ عرض رسائل النجاح أو الخطأ --}}
                                @if (session('error'))
                                    <div class="alert alert-danger rounded-3">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if (session('success'))
                                    <div class="alert alert-success rounded-3">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{ route('cart.items.store', $product->id) }}" method="POST"
                                    class="d-flex flex-column align-items-start gap-2">
                                    @csrf
                                    <!-- Quantity input -->
                                    <input type="number" name="quantity" value="1" min="1"
                                        class="form-control quantity-input"
                                        style="width:80px; border-radius:12px; text-align:center; border:1px solid #ced4da; height:40px;">

                                    <!-- Add to Cart button under the input -->
                                    <button type="submit" class="btn btn-success add-cart-btn"
                                        style="display:flex; align-items:center; gap:5px; background: linear-gradient(45deg, #0c3f18, #093312);
                                    border:none; font-weight:500; padding: 10px 20px; border-radius: 20px;
                                    box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s;">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>
                        @endif
                        <p class="mt-2"><strong>Categories: </strong>
                            <a href="{{ route('categories.show', $product->category->id) }}">
                                {{ $product->category->name }}
                            </a>
                        </p>
                    </div>

                </div>
            </div>

            <style>
                .add-cart-btn:hover {
                    background: linear-gradient(45deg, #218838, #1e7e34);
                    transform: translateY(-2px);
                    box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
                }

                .quantity-input:focus {
                    border-color: #28a745;
                    box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
                    outline: none;
                }
            </style>


            <h4>Share:</h4>
            <ul class="product-share">
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            </ul>
        </div>
    </div>
    </div>
    </div>
    </div>
    <!-- end single product -->

    <!-- more products -->
    <div class="more-products mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Related</span> Products</h3>
                        <p>Check out other products in this category.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($product->category->products->where('id', '!=', $product->id) as $related)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="{{ route('products.show', $related->id) }}">
                                    @if ($related->image)
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
                                    @else
                                        <img src="{{ asset('assets/img/feature-bg.jpg') }}" alt="Default Product">
                                    @endif
                                </a>
                            </div>
                            <h3>{{ $related->name }}</h3>
                            <p class="product-price"><span>Price</span> {{ number_format($related->price, 2) }} EGP</p>
                            @if (Auth::id() === $product->category->user_id)
                                <p>Product</p>
                            @else
                                <a href="{{ route('cart.items.store', $related->id) }}" class="cart-btn"><i
                                        class="fas fa-shopping-cart"></i> Add to Cart</a>
                            @endif
                        </div>
                    </div>
                @endforeach
                @if ($product->category->products->where('id', '!=', $product->id)->count() == 0)
                    <p class="text-muted">No related products found.</p>
                @endif
            </div>
        </div>
    </div>
    <!-- end more products -->
@endsection
