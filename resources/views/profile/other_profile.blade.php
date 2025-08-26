@extends('Layouts.pages')

@section('title', $user->name . ' - Profile')
@section('page-name', 'Profile')

@section('content')
    <div class="container mt-5">
        {{-- User Info --}}
        <div class="card shadow-lg mb-5 text-center p-4">
            <div class="card-body">

                {{-- صورة المستخدم --}}
                <div class="mb-3">
                    <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/default.png') }}"
                        alt="User Image" class="rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover;">
                </div>

                {{-- بيانات المستخدم --}}
                <h3 class="mb-3">User Information</h3>
                <p class="mb-2"><strong>Name:</strong> {{ $user->name }}</p>
                <p class="mb-3"><strong>Email:</strong> {{ $user->email }}</p>

                {{-- زر إرسال الرسالة --}}
                @if (Auth::id() !== $user->id)
                    <a href="{{ route('messages.create', $user->id) }}"
                        class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-envelope"></i> Send Message
                    </a>
                @endif


            </div>
        </div>





        {{-- User Image --}}

        {{-- Categories & Products --}}
        <div class="card shadow-lg mb-5">
            <div class="card-body">
                <h3 class="mb-4">{{ $user->name }}'s Categories & Products</h3>

                @if ($user->categories && $user->categories->count() > 0)
                    @foreach ($user->categories as $category)
                        <div class="mb-5">
                            {{-- Category --}}
                            <h4 class="mb-3">
                                <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none">
                                    {{ $category->name }}
                                </a>
                            </h4>
                            <p class="text-muted">{{ $category->description }}</p>

                            <div class="me-3">
                                <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('assets/img/category-default.jpg') }}"
                                    alt="{{ $category->name }}" class="rounded shadow"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <br>

                            {{-- Products --}}
                            @if ($category->products && $category->products->count() > 0)
                                <div class="row">
                                    @foreach ($category->products as $product)
                                        <div class="col-md-3 mb-4">
                                            <div class="card h-100 shadow-sm">
                                                {{-- Product Image --}}
                                                <a href="{{ route('products.show', $product->id) }}">
                                                    @if ($product->image)
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            class="card-img-top" alt="{{ $product->name }}"
                                                            style="height: 180px; object-fit: cover;">
                                                    @else
                                                        <img src="{{ asset('assets/img/product-default.jpg') }}"
                                                            class="card-img-top" alt="Default Product"
                                                            style="height: 180px; object-fit: cover;">
                                                    @endif
                                                </a>

                                                <div class="card-body">
                                                    <h6 class="card-title">
                                                        <a href="{{ route('products.show', $product->id) }}"
                                                            class="text-dark text-decoration-none">
                                                            {{ $product->name }}
                                                        </a>
                                                    </h6>
                                                    <p class="text-muted mb-2">
                                                        {{ Str::limit($product->description, 80) }}
                                                    </p>
                                                    <p class="fw-bold text-success">${{ $product->price }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No products found in this category.</p>
                            @endif
                        </div>
                        <hr>
                    @endforeach
                @else
                    <p class="text-muted">No categories found.</p>
                @endif
            </div>
        </div>
        {{-- User News --}}
<div class="card shadow-lg mb-5">
    <div class="card-body">
        <h3 class="mb-4">{{ $user->name }}'s News</h3>

        @if ($user->news && $user->news->count() > 0)
            <div class="row">
                @foreach ($user->news as $news)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            {{-- News Image --}}
                            <a href="{{ route('news.show', $news->id) }}">
                                @if ($news->image)
                                    <img src="{{ asset('storage/' . $news->image) }}"
                                         class="card-img-top"
                                         alt="{{ $news->title }}"
                                         style="height: 180px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/img/news-default.jpg') }}"
                                         class="card-img-top"
                                         alt="Default News"
                                         style="height: 180px; object-fit: cover;">
                                @endif
                            </a>

                            <div class="card-body">
                                <h6 class="card-title">
                                    <a href="{{ route('news.show', $news->id) }}"
                                       class="text-dark text-decoration-none">
                                        {{ $news->title }}
                                    </a>
                                </h6>
                                <p class="text-muted mb-2">
                                    {{ Str::limit($news->content, 80) }}
                                </p>
                                <small class="text-muted">
                                    Published: {{ $news->published_at ? $news->published_at->format('M d, Y') : 'Draft' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No news found.</p>
        @endif
    </div>
</div>

    </div>
@endsection
