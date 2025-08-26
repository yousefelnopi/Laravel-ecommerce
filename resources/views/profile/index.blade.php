@extends('Layouts.pages')

@section('title', 'My Profile')
@section('page-name', 'Profile')

@section('content')
    <div class="container mt-5">

        {{-- User Info --}}
        <div class="card shadow-lg mb-5">
            <div class="card-body d-flex align-items-center justify-content-between">

                {{-- User Info --}}
                <div>
                    <h3 class="mb-3">User Information</h3>
                    <p><strong>Name:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>

                    {{-- Buttons --}}
                    @if (Auth::check() && Auth::id() == $user->id)
                        <a href="{{ route('users.edit', $user->id) }}"
                            class="btn btn-primary mt-3 px-4 py-2 rounded-pill shadow-sm"
                            style="max-width: 250px; margin: auto;">
                            Edit Profile
                        </a>

                        <a href="{{ route('messages.index') }}" class="btn btn-success mt-3 px-4 py-2 rounded-pill shadow-sm"
                            style="max-width: 250px; margin: auto;">
                            My Messages
                        </a>
                        {{-- Delete My Account --}}
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                            onsubmit="return confirm('⚠️ Are you sure you want to delete your account? This action cannot be undone!')"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 shadow-sm"
                                style="font-weight:bold; background: linear-gradient(45deg, #8b0000, #b22222);max-width: 250px; margin: auto;">
                                <i class="bi bi-trash"></i> Delete My Account
                            </button>
                        </form>
                    @endif
                </div>

                {{-- User Image --}}
                <div>
                    <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/default.png') }}"
                        alt="User Image" class="rounded-circle shadow"
                        style="width: 120px; height: 120px; object-fit: cover;">
                </div>
            </div>
        </div>

        {{-- Categories --}}
        @if (Auth::check() && Auth::user()->role !== \App\Models\User::ROLE_USER)
            <div class="card shadow-lg mb-5">
                <div class="card-body">

                    <h3 class="mb-4">My Categories</h3>

                    @if ($user->categories->count() > 0)
                        <div class="row">
                            @foreach ($user->categories as $category)
                                <div class="col-md-4 mb-4">
                                    <a href="{{ route('categories.show', $category->id) }}">
                                        <div class="card h-100 shadow-sm">

                                            {{-- Category Image --}}
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}" class="card-img-top"
                                                    alt="{{ $category->name }}" style="height: 200px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('assets/img/feature-bg.jpg') }}" class="card-img-top"
                                                    alt="Default Category" style="height: 200px; object-fit: cover;">
                                            @endif

                                            <div class="card-body">
                                                <h5 class="card-title">{{ $category->name }}</h5>
                                                <p class="card-text text-muted">
                                                    {{ Str::limit($category->description, 100) }}
                                                </p>

                                                {{-- Owner Button --}}
                                                <a href="{{ route('users.other.profile', $category->user->id) }}"
                                                    class="btn btn-outline-dark btn-sm mb-2">
                                                    Owner: {{ $category->user->name ?? 'Unknown' }}
                                                </a>

                                                {{-- Edit & Delete (only if user owns it) --}}
                                                @if (Auth::check() && Auth::id() == $category->user_id)
                                                    <div class="d-flex gap-2 mt-2">
                                                        <a href="{{ route('categories.edit', $category->id) }}"
                                                            class="btn btn-sm btn-primary">Edit</a>
                                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this category?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-danger">Delete</button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No categories found.</p>
                    @endif

                    {{-- Add New Category --}}
                    <div class="text-center mt-4">
                        <a href="{{ route('categories.create') }}" class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                            style="font-weight:bold; background: linear-gradient(45deg, #0a4723, #0c4e28);">
                            + Add Category
                        </a>
                    </div>

                </div>
            </div>
        @endif
        {{-- News (only for sellers) --}}
@if (Auth::check() && Auth::user()->role !== \App\Models\User::ROLE_USER)
    <div class="card shadow-lg mb-5">
        <div class="card-body">
            <h3 class="mb-4">📰 My News</h3>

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

                                    {{-- Edit & Delete (لو هو صاحبها) --}}
                                    @if (Auth::id() == $news->user_id)
                                        <div class="d-flex gap-2 mt-2">
                                            <a href="{{ route('news.edit', $news->id) }}"
                                               class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('news.destroy', $news->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this news?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">No news found.</p>
            @endif

            {{-- Add New News --}}
            <div class="text-center mt-4">
                <a href="{{ route('news.create') }}"
                   class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                   style="font-weight:bold; background: linear-gradient(45deg, #01180a, #0c4e28);">
                    + Add News
                </a>
            </div>
        </div>
    </div>
@endif


        {{-- Orders --}}
        <div class="card shadow-lg mb-5">
            <div class="card-body">
                <h3 class="mb-4">🛒 My Orders</h3>
                @if ($user->orders->count() > 0)
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Items</th>
                                <th>Total Price</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user->orders as $index => $order)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <ul class="list-unstyled">
                                            @foreach ($order->orderItems as $item)
                                                <li>
                                                    {{-- Product Image --}}
                                                    @if ($item->product && $item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                                            alt="{{ $item->product->name }}"
                                                            style="width:40px; height:40px; object-fit:cover; border-radius:5px;">
                                                    @endif

                                                    {{ $item->product->name ?? 'Unknown Product' }}
                                                    (x{{ $item->quantity }})
                                                    - ${{ $item->price }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        ${{ $order->orderItems->sum(fn($i) => $i->quantity * $i->price) }}
                                    </td>
                                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">You have no orders yet.</p>
                @endif
            </div>
        </div>

    </div>
@endsection
