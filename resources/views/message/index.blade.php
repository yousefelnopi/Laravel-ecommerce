@extends('Layouts.pages')

@section('title', 'My Messages')
@section('page-name', 'Messages Inbox')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h4><i class="bi bi-envelope-open"></i> My Messages</h4>
                    </div>
                    <div class="card-body">

                        @if ($messages->count() > 0)
                            <div class="list-group">
                                @foreach ($messages as $msg)
                                    <div class="list-group-item list-group-item-action mb-3 shadow-sm rounded">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-center">
                                                {{-- صورة المرسل --}}
                                                <img src="{{ $msg->sender->image ? asset('storage/' . $msg->sender->image) : asset('images/default.png') }}"
                                                    alt="Sender Image" class="rounded-circle me-3"
                                                    style="width: 60px; height: 60px; object-fit: cover;">

                                                <div>
                                                    <h5 class="mb-1">{{ $msg->title }}</h5>
                                                    <p class="mb-1">{{ Str::limit($msg->message, 80) }}</p>
                                                    <small class="text-muted">From: {{ $msg->sender->name }}</small>
                                                </div>
                                            </div>

                                            <div class="text-end">
                                                <small class="text-muted">
                                                    {{ $msg->created_at->diffForHumans() }}
                                                </small>
                                                <br>
                                                <div class="text-end">
                                                    <small class="text-muted">
                                                        {{ $msg->created_at->diffForHumans() }}
                                                    </small>
                                                    <br>
                                                    <form action="{{ route('messages.destroy', $msg->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger mt-2">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info text-center">
                                <i class="bi bi-inbox"></i> You don’t have any messages yet.
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
