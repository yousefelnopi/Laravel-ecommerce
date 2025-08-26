{{-- resources/views/admin/show-orders.blade.php --}}
@extends('Layouts.pages')

@section('title', 'Pending Orders')
@section('page-name', 'Orders')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4 fw-bold text-primary">Pending Orders</h1>

        {{-- رسائل نجاح / خطأ --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($orders->count() > 0)
            <div class="accordion" id="ordersAccordion">
                @foreach ($orders as $ord)
                    <div class="accordion-item mb-3 shadow-sm">
                        <h2 class="accordion-header" id="heading-{{ $ord->id }}">
                            <button class="accordion-button @if (!$loop->first) collapsed @endif"
                                type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $ord->id }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="collapse-{{ $ord->id }}">
                                Order #{{ $ord->id }} — {{ $ord->user->name }}
                            </button>
                        </h2>

                        <div id="collapse-{{ $ord->id }}"
                            class="accordion-collapse collapse @if ($loop->first) show @endif"
                            aria-labelledby="heading-{{ $ord->id }}" data-bs-parent="#ordersAccordion">

                            <div class="accordion-body">
                                {{-- User Info --}}
                                <h5>User Info</h5>
                                <img src="{{ asset('storage/' . $ord->image) }}" alt="Order Image" class="rounded-circle"
                                    style="width:120px; height:120px; object-fit:cover;">

                                <p><strong>Name:</strong> {{ $ord->user->name }}</p>
                                <p><strong>Email:</strong> {{ $ord->user->email }}</p>
                                <p><strong>phone:</strong> {{ $ord->user->phone }}</p>

                                {{-- Order Details --}}
                                <h5>Order Details</h5>
                                <p><strong>Total:</strong> {{ $ord->total_price ?? 'N/A' }}</p>
                                <p><strong>Status:</strong>
                                    <span class="badge bg-warning text-dark">
                                        {{ $ord->status }}
                                    </span>
                                </p>

                                {{-- Products --}}
                                <h5>Products</h5>
                                <ul>
                                    @foreach ($ord->orderItems as $item)
                                        <li>
                                            {{ $item->product->name }} (x{{ $item->quantity }}) —
                                            {{ number_format($item->price * $item->quantity, 2) }} EGP
                                        </li>
                                    @endforeach
                                </ul>

                                {{-- Total Price --}}
                                <div class="alert alert-success fw-bold fs-5 mt-3">
                                    Total Price:
                                    {{ number_format($ord->orderItems->sum(fn($i) => $i->price * $i->quantity), 2) }} EGP
                                </div>

                                {{-- زرار إنهاء الأوردر --}}
                                <form action="{{ route('admin.finishOrder', $ord->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        ✅ Mark as Paid
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning shadow-sm rounded-3">
                No pending orders available at the moment.
            </div>
        @endif
    </div>
@endsection
