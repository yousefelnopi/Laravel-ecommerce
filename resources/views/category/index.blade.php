@extends('Layouts.pages')

@section('title', 'Shop')

@section('page-name', 'Sections')

@section('content')
    <div class="Categories-section mt-150 mb-150">
        <div class="container">

            {{-- Section Title --}}
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Sections</h3>
                        <p>
                            <span style="color: rgb(214, 164, 27)">Every</span> click brings you closer to an exceptional
                            shopping experience.
                        </p>
                    </div>
                </div>
            </div>

            {{-- زرار إضافة كاتيجوري للسيلر --}}
            @php
                use App\Models\User;
            @endphp
            @if (Auth::check() && in_array(Auth::user()->role, [User::ROLE_SELLER]))
                <div class="container mt-4 mb-5 text-center">
                    <a href="{{ route('categories.create') }}"
                       class="btn btn-success rounded-pill px-4 py-2 shadow-sm"
                       style="background: linear-gradient(45deg, #072413, #0a3d20); font-weight:600;">
                        + Add New Category
                    </a>
                </div>
            @endif

            {{-- Categories Items --}}
            <div class="row">
                @foreach ($categories as $category)
                    <div class="col-lg-4 col-md-6 d-flex mb-4">
                        <div class="single-product-item w-100 text-center shadow-sm bg-white position-relative"
                             style="border-radius: 18px; transition: 0.3s;">

                            {{-- أزرار التحكم (لصاحب الكاتيجوري فقط) --}}
                            @if (Auth::check() && Auth::id() == $category->user_id)
                                <div class="position-absolute d-flex gap-2"
                                     style="top:12px; right:12px; z-index:10;">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="btn btn-sm btn-outline-success rounded-circle px-2 py-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                          class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-circle px-2 py-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif

                            {{-- صورة الكاتيجوري --}}
                            <div class="product-image"
                                 style="border-radius: 18px 18px 0 0; overflow: hidden;">
                                <a href="{{ route('categories.show', $category->id) }}">
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                         alt="{{ $category->name }}"
                                         class="img-fluid"
                                         style="width: 100%; height: 220px; object-fit: cover;">
                                </a>
                            </div>

                            {{-- محتوى الكارت --}}
                            <div class="p-3">
                                <h4 class="fw-bold">{{ $category->name }}</h4>
                                <p class="text-muted" style="min-height: 45px;">
                                    {{ Str::limit($category->description, 90) }}
                                </p>

                                {{-- صاحب الكاتيجوري --}}
                                <a href="{{ route('users.other.profile', $category->user->id) }}"
                                   style="text-decoration: none;">
                                    <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                                        <!-- دائرة -->
                                        <div style="
                                            width: 40px;
                                            height: 40px;
                                            border-radius: 50%;
                                            background-color: #143b15;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            color: white;
                                            font-weight: bold;
                                            font-size: 16px;
                                            box-shadow: 0px 2px 6px rgba(0,0,0,0.15);
                                        ">
                                            {{ strtoupper(substr($category->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <!-- الاسم -->
                                        <span style="color: #143b15; font-weight: 600;">
                                            {{ $category->user->name ?? 'Unknown Owner' }}
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- End Categories Items --}}
        </div>
    </div>

    {{-- JS للتأكيد عند الحذف --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Are you sure you want to delete this category?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>

    {{-- CSS إضافي --}}
    <style>
        .single-product-item:hover {
            transform: translateY(-8px);
            box-shadow: 0px 8px 18px rgba(0, 0, 0, 0.15);
        }
    </style>
@endsection
