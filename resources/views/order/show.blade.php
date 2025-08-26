@extends('Layouts.pages')

@section('title', 'Order Details')

@section('banar-name', 'Your Order Details')
@section('page-name', 'Order')

@section('content')
    <!-- order details section -->
    <div class="checkout-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="order-info-card mb-5">
                        <h4 class="mb-4">Order Information</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order ID:</strong> # : {{ $order->id }}</p>
                                <p><strong>Order Date : </strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                                <p><strong>Status : </strong>
                                    <span
                                        class="badge
                                    @if ($order->status == 'pending') badge-warning
                                    @elseif($order->status == 'completed') badge-success
                                    @elseif($order->status == 'cancelled') badge-danger @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Customer : </strong> {{ $order->user->name }}</p>
                                <p><strong>Email : </strong> {{ $order->user->email }}</p>
                                <p><strong>phone : </strong> {{ $order->user->phone }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="shipping-info-card">
                        <h4 class="mb-4">Shipping Information</h4>
                        <p>Shipping address will be displayed here once implemented...</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-details-wrap">
                        <table class="order-details">
                            <thead>
                                <tr>
                                    <th colspan="2" style="color: black">Your Order Details</th>
                                </tr>
                            </thead>
                            <tbody class="order-details-body">
                                <tr>
                                    <td>Product</td>
                                    <td>Total</td>
                                </tr>
                                @foreach ($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->product->name }} × {{ $item->quantity }}</td>
                                        <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tbody class="checkout-details">
                                <tr>
                                    <td>Subtotal</td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Shipping</td>
                                    <td>$45.00</td>
                                </tr>
                                <tr>
                                    <td><strong>Total</strong></td>
                                    <td><strong>${{ number_format($order->total + 45, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>

                        @if ($order->status == 'pending')
                            <div class="mt-4">
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-danger w-100">
                                        Cancel Order
                                    </button>
                                </form>
                            </div>
                        @endif
                        <div class="mt-3">
                            <form action="{{ route('admin.order', $order->id) }}" method="POST">
                                <a href="{{ route('home') }}" class="boxed-btn"
                                    style="background-color: rgb(8, 122, 107); border-color: rgb(8, 94, 97);">
                                    Place Order
                                </a>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .order-info-card,
        .shipping-info-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .order-details-wrap {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .order-details {
            width: 100%;
            border-collapse: collapse;
        }

        .order-details th {
            background-color: #09422f;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 500;
        }

        .order-details td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .checkout-details td {
            font-weight: 500;
        }

        .checkout-details tr:last-child td {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1em;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
        }

        .badge-warning {
            background-color: #f0ad4e;
            color: white;
        }

        .badge-success {
            background-color: #5cb85c;
            color: white;
        }

        .badge-danger {
            background-color: #d9534f;
            color: white;
        }
    </style>
@endsection
