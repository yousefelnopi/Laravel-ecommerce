@extends('Layouts.pages')

@section('title', 'Single New')
@section('page-name', 'Read - Speciality')

@section('content')
    <div class="mt-150 mb-150">
        <div class="container">
            <div class="row">
                <!-- Main content -->
                <div class="col-lg-8">
                    <div class="single-article-section">
                        <div class="single-article-text">
                            @if ($news->image)
                                <div class="single-artcile-bg"
                                    style="background-image: url('{{ asset('storage/' . $news->image) }}'); background-size:cover; height:300px; border-radius:10px;">
                                </div>
                            @endif
                            <p class="blog-meta">
                                <span class="author"><i class="fas fa-user"></i> {{ $news->user->name ?? 'Unknown' }}</span>
                                <span class="date"><i class="fas fa-calendar"></i>
                                    {{ $news->created_at->format('d M, Y') }}</span>
                            </p>
                            <h2>{{ $news->title }}</h2>
                            <p>{{ $news->content }}</p>

                            {{-- الأزرار --}}
                            <div class="mt-3 d-flex gap-2">
                                {{-- زرار Edit يظهر لصاحب النيو --}}
                                {{-- زرار Edit يظهر لصاحب النيو --}}
                                @if (Auth::check() && Auth::id() === $news->user_id)
                                    <a href="{{ route('news.edit', $news->id) }}"
                                        class="btn btn-warning btn-sm rounded-pill">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                @endif

                                {{-- زرار Delete يظهر لصاحب النيو أو Admin أو Owner --}}
                                @if (Auth::check() &&
                                        (Auth::id() === $news->user_id ||
                                            in_array(Auth::user()->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_OWNER])))
                                    <form action="{{ route('news.destroy', $news->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this news?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-pill">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>


                        <!-- Comments list -->
                        <div class="comments-list-wrap mt-5">
                            <h3 class="comment-count-title">{{ $news->comments->count() }} Comments</h3>
                            <div class="comment-list">
                                @forelse($news->comments as $comment)
                                    <div class="mb-4 pb-3 border-bottom">
                                        {{-- بيانات المستخدم --}}
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="{{ route('users.other.profile', $comment->user->id) }}" class="me-2">
                                                <img src="{{ $comment->user && $comment->user->image
                                                    ? asset('storage/' . $comment->user->image)
                                                    : asset('images/default-avatar.png') }}"
                                                    alt="avatar" width="45" height="45"
                                                    class="rounded-circle border shadow-sm">
                                            </a>
                                            <div class="d-flex flex-column">
                                                <strong class="text-dark">{{ $comment->user->name ?? 'Unknown' }}</strong>
                                                <small
                                                    class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>

                                        {{-- نص الكومنت --}}
                                        <p id="comment-text-{{ $comment->id }}" class="mb-2">{{ $comment->comment }}
                                        </p>

                                        {{-- فورم التعديل (مخفي في البداية) --}}
                                        <form id="edit-form-{{ $comment->id }}"
                                            action="{{ route('comments.update', $comment->id) }}" method="POST"
                                            class="d-none">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="comment" class="form-control mb-2">{{ $comment->comment }}</textarea>
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-success btn-sm">Save</button>
                                                <button type="button" class="btn btn-secondary btn-sm"
                                                    onclick="cancelEdit({{ $comment->id }})">Cancel</button>
                                            </div>
                                        </form>

                                        {{-- الأزرار --}}
                                        <div class="d-flex gap-2 mt-2">
                                            @if (Auth::check() &&
                                                    (Auth::id() === $comment->user_id ||
                                                        in_array(Auth::user()->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_OWNER])))
                                                <button class="btn btn-primary btn-sm"
                                                    onclick="editComment({{ $comment->id }})">Edit</button>
                                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No Comments Yet!</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Add Comment Form -->
                        @auth
                            <div class="comment-template mt-5">
                                <h4>Leave a comment</h4>
                                <form action="{{ route('comments.store', $news->id) }}" method="POST">
                                    @csrf
                                    <p>
                                        <textarea name="comment" id="comment" cols="30" rows="5"
                                            class="form-control @error('comment') is-invalid @enderror" placeholder="Your Comment" required></textarea>
                                        @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    </p>
                                    <p>
                                        <button type="submit"
                                            class="btn btn-warning rounded-pill px-4 py-2 shadow-sm custom-btn">
                                            Submit
                                        </button>
                                    </p>
                                </form>
                            </div>

                            {{-- زرار الكومنت ستايل --}}
                            <style>
                                .custom-btn {
                                    background-color: #ffb84d;
                                    /* أصفر مائل للبرتقالي */
                                    border: none;
                                    color: #fff;
                                    font-weight: bold;
                                    transition: 0.3s;
                                }

                                .custom-btn:hover {
                                    background-color: #ff9900;
                                    /* أغمق شوية عند الـ hover */
                                    transform: scale(1.05);
                                }
                            </style>
                        @else
                            <p class="mt-3">Please <a href="{{ route('login') }}">login</a> to leave a comment.</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- سكربت التعديل --}}
    <script>
        function editComment(id) {
            document.getElementById('comment-text-' + id).classList.add('d-none');
            document.getElementById('edit-form-' + id).classList.remove('d-none');
        }

        function cancelEdit(id) {
            document.getElementById('comment-text-' + id).classList.remove('d-none');
            document.getElementById('edit-form-' + id).classList.add('d-none');
        }
    </script>
@endsection
