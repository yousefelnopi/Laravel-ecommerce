@extends('Layouts.pages')

@section('title', 'Shopping Cart')

@section('page-name', 'Cart')

@section('content')
    <div class="container py-5 cart-container">
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success text-center rounded-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger text-center rounded-4">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        @if (!$cart || $cart->cartItems->isEmpty())
            <div class="alert alert-info text-center p-4 rounded-4">
                Your cart is empty.
                <a href="{{ route('home') }}" class="btn btn-custom btn-custom-warning ml-2">Continue Shopping</a>
            </div>
        @else
            <form action="{{ route('cart.items.update') }}" method="POST" id="cart-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-lg-8">
                        <div class="table-responsive mb-4">
                            <table class="table align-middle text-center border cart-table">
                                <thead>
                                    <tr>
                                        <th>Product Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart->cartItems as $item)
                                        <tr>
                                            <td>
                                                @if ($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                        alt="{{ $item->product->name }}" class="cart-product-image">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                                        style="width:70px; height:70px; border-radius: 10px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $item->product->name }}</td>
                                            <td>${{ number_format($item->product->price, 2) }}</td>
                                            <td>
                                                <input type="number" name="quantities[{{ $item->id }}]"
                                                    value="{{ $item->quantity }}" min="1" max="99"
                                                    class="form-control text-center" style="width:70px; margin:auto;">
                                            </td>
                                            <td>${{ number_format($item->quantity * $item->product->price, 2) }}</td>
                                            <td>
                                                <button type="button" class="remove-item btn-remove-x"
                                                    data-url="{{ route('cart.items.destroy', $item->id) }}">
                                                    ×
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-custom btn-custom-warning">Continue Shopping</a>
                            <button type="submit" form="cart-form" class="btn btn-custom btn-custom-warning">Update
                                Cart</button>
                        </div>
                    </div>
            </form>
            {{--  --}}
            <div class="col-lg-4">
                <form action="{{ route('orders.store') }}" method="POST" class="mt-3">
                    <div class="cart-summary mb-4">
                        <h5 class="mb-3">Total</h5>
                        <div class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span>${{ number_format($cart->cartItems->sum(fn($item) => $item->quantity * $item->product->price), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Shipping:</span>
                            <span>$45</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>${{ number_format($cart->cartItems->sum(fn($item) => $item->quantity * $item->product->price) + 45, 2) }}</span>
                        </div>
                        @csrf
                        <button type="submit" class="btn btn-custom btn-custom-warning w-100">Check Out</button>
                    </div>

                    <div class="cart-summary">
                        <h6>Apply Coupon</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Coupon">
                            <button class="btn btn-custom btn-custom-warning" type="button">APPLY</button>
                        </div>
                    </div>
            </div>
            </form>
    </div>
    @endif
    </div>

    <style>
        /* تكبير وتوسيط الحاوية */
        .cart-container {
            background-color: #fdfdfd;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0px 5px 25px rgba(0, 0, 0, 0.05);
            max-width: 1400px;
            /* قللنا العرض */
            min-height: 70vh;
            /* الطول النسبي */
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* توسيط رأسي */
        }

        /* العناوين */
        .cart-container h5,
        .cart-container h6 {
            font-weight: 400;
            color: #333;
        }

        /* الجدول في المنتصف */
        .cart-table {
            margin: 0 auto;
            /* توسيط أفقي */
        }

        .cart-table th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 500;
            padding: 15px;
        }

        .cart-table td {
            vertical-align: middle;
            padding: 15px;
        }

        /* الصور */
        .cart-product-image {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.05);
        }

        /* الأزرار */
        .btn-custom {
            border-radius: 30px !important;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-custom-warning {
            background-color: #09422f;
            color: #fff;
            border: none;
        }

        .btn-custom-warning:hover {
            background-color: #1baf7e;
            color: #fff;
        }

        /* زر الحذف كـ X صغيرة */
        .btn-remove-x {
            background: none;
            border: none;
            font-size: 20px;
            color: #aaa;
            cursor: pointer;
            padding: 4px;
            transition: color 0.3s ease, transform 0.2s ease;
            outline: none;
        }

        .btn-remove-x:hover {
            color: #e74c3c;
            transform: scale(1.2);
        }

        .btn-remove-x:active {
            transform: scale(0.9);
            color: #c0392b;
            outline: none;
        }

        /* صندوق الإجمالي */
        .cart-summary {
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0px 3px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-top: 40px;
        }

        /* إدخال الكوبون وزر الـ Apply تحت بعض */
        .input-group {
            display: flex;
            flex-direction: column;
            /* تحت بعض */
            align-items: stretch;
            margin-top: 20px;
        }

        .input-group input {
            border-radius: 30px !important;
            padding: 10px 15px;
            margin-bottom: 10px;
            /* مسافة بين الحقل والزر */
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .input-group .btn {
            border-radius: 30px !important;
            padding: 10px 20px;
        }

        /* زرار الـ checkout */
        .btn-checkout {
            margin-top: 30px;
            /* نزله شوية */
        }
    </style>



    <form id="delete-item-form" action="" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.remove-item').forEach(function(button) {
                button.addEventListener('click', function() {
                    const url = this.getAttribute('data-url');
                    const form = document.getElementById('delete-item-form');
                    if (confirm('Are you sure you want to remove this item from your cart?')) {
                        form.action = url;
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
