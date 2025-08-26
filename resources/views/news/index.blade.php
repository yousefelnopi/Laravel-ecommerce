@extends('Layouts.pages')

@section('title', 'News')
@section('page-name', 'Latest News')

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @auth
                    @if (Auth::user()->role !== \App\Models\User::ROLE_USER)
                        <div class="mb-4 text-end">
                            <a href="{{ route('news.create') }}" class="btn btn-primary">
                                + New News
                            </a>
                        </div>
                    @endif
                @endauth

                {{-- News List --}}
                <div class="row">
                    @forelse ($news as $item)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="single-latest-news">
                                <a href="{{ route('news.show', $item->id) }}">
                                    <div class="latest-news-bg"
                                        style="background-image: url('{{ $item->image ? asset('storage/' . $item->image) : asset('images/no-image.png') }}');">
                                    </div>
                                </a>
                                <div class="news-text-box">
                                    <h3><a href="{{ route('news.show', $item->id) }}">{{ $item->title }}</a></h3>
                                    <p class="blog-meta">
                                        <span class="author">
                                            <i class="fas fa-user"></i>
                                            {{ $item->user->name ?? 'Unknown' }}
                                        </span>
                                        <span class="date">
                                            <i class="fas fa-calendar"></i> {{ $item->created_at->format('d F, Y') }}
                                        </span>
                                    </p>
                                    <p class="excerpt">{{ Str::limit($item->content, 100) }}</p>
                                    <a href="{{ route('news.show', $item->id) }}" class="read-more-btn">
                                        read more <i class="fas fa-angle-right"></i>
                                    </a>

                                    {{-- Actions --}}
                                    @auth
                                        <div class="mt-2">
                                            {{-- Edit for owner --}}
                                            @if ($item->user_id == Auth::id())
                                                <a href="{{ route('news.edit', $item->id) }}"
                                                    class="btn btn-sm btn-warning">Edit</a>
                                            @endif

                                            {{-- Delete for owner OR admin/owner --}}
                                            @if ($item->user_id == Auth::id() ||
                                                in_array(Auth::user()->role, [
                                                    \App\Models\User::ROLE_ADMIN,
                                                    \App\Models\User::ROLE_OWNER,
                                                ]))
                                                <form action="{{ route('news.destroy', $item->id) }}" method="POST"
                                                    style="display:inline-block"
                                                    onsubmit="return confirm('Are you sure you want to delete this news?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning text-center">
                            No news available yet.
                        </div>
                    @endforelse
                </div>

                {{-- Custom Pagination --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $news->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    </div>
@endsection
