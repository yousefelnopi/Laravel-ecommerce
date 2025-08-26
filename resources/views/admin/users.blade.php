@extends('Layouts.pages')

@section('title', 'All Users')
@section('page-name', 'All Users')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4 text-primary fw-bold">All Users & Their Categories</h2>

        {{-- Owners Section --}}
        <h3 class="mt-5 text-success">Owners</h3>
        <div class="row g-4">
            @foreach ($users->where('role', \App\Models\User::ROLE_OWNER) as $user)
                @include('partials.user-card', ['user' => $user])
            @endforeach
        </div>

        {{-- Admins Section --}}
        <h3 class="mt-5 text-danger">Admins</h3>
        <div class="row g-4">
            @foreach ($users->where('role', \App\Models\User::ROLE_ADMIN) as $user)
                @include('partials.user-card', ['user' => $user])
            @endforeach
        </div>

        {{-- Sellers Section --}}
        <h3 class="mt-5 text-warning">Sellers</h3>
        <div class="row g-4">
            @foreach ($users->where('role', \App\Models\User::ROLE_SELLER) as $user)
                @include('partials.user-card', ['user' => $user])
            @endforeach
        </div>

        {{-- Users Section --}}
        <h3 class="mt-5 text-info">Users</h3>
        <div class="row g-4">
            @foreach ($users->where('role', \App\Models\User::ROLE_USER) as $user)
                @include('partials.user-card', ['user' => $user])
            @endforeach
        </div>
    </div>
@endsection
