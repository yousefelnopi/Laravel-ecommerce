@extends('Layouts.pages')

@section('title', 'Messages')
@section('page-name', 'All Messages')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">📩 Messages Inbox</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($messages->isEmpty())
            <div class="alert alert-info">No messages found.</div>
        @else
            <div class="list-group">
                @foreach ($messages as $msg)
                    <div class="list-group-item list-group-item-action mb-3 shadow-sm rounded">
                        <div class="d-flex w-100 justify-content-between">
                            <div class="d-flex align-items-center">
                                {{-- Avatar --}}
                                @if ($msg->user && $msg->user->image)
                                    <img src="{{ asset('storage/' . $msg->user->image) }}" alt="avatar" class="rounded-circle me-3"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    {{-- صورة افتراضية لو مفيش --}}
                                    <img src="{{ asset('images/default-avatar.png') }}" alt="default avatar"
                                        class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                @endif

                                <!-- Sender Info -->
                                <div class="d-flex flex-column">
                                    <a href="{{route('users.other.profile' , $msg->user_id)}}">
                                    <h5 class="mb-1 fw-bold">
                                        {{ $msg->user ? $msg->user->name : $msg->name }}
                                    </h5>
                                    <small class="text-muted">
                                        {{ $msg->user ? $msg->user->email : $msg->email }}
                                        | {{ $msg->phone ?? 'N/A' }}
                                    </small>
                                    </a>
                                </div>
                            </div>
                            >

                            <!-- Status -->
                            <div>
                                <span class="badge {{ $msg->status == 'sended' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($msg->status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Subject -->
                        <p class="mt-2 mb-1 fw-bold">{{ $msg->subject ?? 'No Subject' }}</p>

                        <!-- Message Preview -->
                        <p class="text-muted mb-2" style="max-height: 60px; overflow: hidden; text-overflow: ellipsis;">
                            {{ $msg->message }}
                        </p>

                        <!-- Action -->
                        <div class="d-flex justify-content-end">
                            @if ($msg->status == 'sended')
                                <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        Mark as Read
                                    </button>
                                </form>
                            @else
                                <span class="text-muted"><i class="fas fa-check-circle"></i> Already Read</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
