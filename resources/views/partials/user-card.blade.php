<div class="col-md-4">
    <div class="card shadow-sm rounded-4 h-100">
        <div class="card-body text-center">
            <a href="{{ route('users.other.profile', $user->id) }}">
                {{-- User Image --}}
                <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('default-avatar.png') }}"
                    alt="{{ $user->name }}" class="rounded-circle mb-3"
                    style="width:100px;height:100px;object-fit:cover;">
            </a>

            {{-- User Name --}}
            <h5 class="card-title">
                <a href="{{ route('users.other.profile', $user->id) }}"
                    class="text-decoration-none text-dark fw-bold">
                    {{ $user->name }}
                </a>
            </h5>
            <p class="text-muted mb-3">{{ $user->email }}</p>

            {{-- Categories --}}
            @if ($user->categories->count())
                <h6 class="fw-semibold text-secondary">Categories:</h6>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach ($user->categories as $category)
                        <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none">
                            <div class="border rounded-3 p-2 text-center" style="width:120px;">
                                <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('default-category.png') }}"
                                    alt="{{ $category->name }}" class="rounded mb-1"
                                    style="width:100%;height:70px;object-fit:cover;">
                                <span class="small d-block fw-semibold text-dark">{{ $category->name }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-muted">No categories</p>
            @endif
        </div>

        {{-- Delete Button (only if not Owner) --}}
        @if ($user->role !== \App\Models\User::ROLE_OWNER)
            <form action="{{ route('admin.destroy', $user->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete User"
                    onclick="return confirm('Are you sure you want to delete this user?')">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        @endif
    </div>
</div>
