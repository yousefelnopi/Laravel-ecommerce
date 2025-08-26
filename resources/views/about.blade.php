@extends('Layouts.pages')

{{-- @section('banar-name', 'About Us') --}}
@section('title', 'About')
@section('page-name', 'About Us')

@section('content')


    <div class="feature-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="featured-text">
                        <h2 class="pb-3">Why Choose <span class="orange-text">Souq-Com</span></h2>
                        <div class="row">

                            <!-- Fast Delivery -->
                            <div class="col-lg-6 col-md-6 mb-4 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon">
                                        <i class="fas fa-shipping-fast"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Fast Delivery</h3>
                                        <p>Get your fashion items delivered quickly and safely to your doorstep, right on
                                            time.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Affordable Luxury -->
                            <div class="col-lg-6 col-md-6 mb-5 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon">
                                        <i class="fas fa-money-bill-alt"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Affordable Luxury</h3>
                                        <p>Enjoy the best prices without compromising on style, elegance, or quality.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Premium Selection -->
                            <div class="col-lg-6 col-md-6 mb-5 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Premium Selection</h3>
                                        <p>Discover exclusive clothing, stylish shoes, and luxurious perfumes made for
                                            elegance.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Easy Returns -->
                            <div class="col-lg-6 col-md-6">
                                <div class="list-box d-flex">
                                    <div class="list-icon">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Easy Returns</h3>
                                        <p>Shop with confidence — hassle-free returns and quick refunds guaranteed.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- end featured section -->




    <!-- team section -->
    <div class="mt-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3>Our <span class="orange-text">Team</span></h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($admins as $admin)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="single-team-item position-relative overflow-hidden rounded-3 shadow-lg"
                            style="height: 350px; background: url('{{ asset('storage/' . $admin->image) }}') center/cover no-repeat;">

                            {{-- Overlay فيه البيانات --}}
                            <div class="team-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column
                justify-content-end text-center text-white p-3"
                                style="background: rgba(0,0,0,0.4); transition: 0.4s; opacity: 1;">

                                {{-- الاسم --}}
                                <h4 class="mb-1">{{ $admin->name }}</h4>
                                <span class="text-light d-block mb-3">Admin</span>

                                {{-- روابط التواصل --}}
                                <ul class="d-flex justify-content-center list-unstyled gap-3 mb-2">
                                    @if ($admin->phone)
                                        <li>
                                            <a href="tel:{{ $admin->phone }}"
                                                class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                                style="width:40px; height:40px; background:#28a745; color:#fff; transition:0.3s;">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @if ($admin->email)
                                        <li>
                                            <a href="mailto:{{ $admin->email }}"
                                                class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                                style="width:40px; height:40px; background:#007bff; color:#fff; transition:0.3s;">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


            {{-- CSS صغير عشان إظهار الـ Overlay عند الهوفر --}}
            <style>
                .single-team-item:hover .team-overlay {
                    opacity: 1;
                }
            </style>


        </div>
    </div>

    <!-- end team section -->

    <div class="owners-section pt-150 pb-150" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2>Our <span class="highlight-owner">Owners</span></h2>
                <p>Meet the owners behind our exceptional products and services.</p>
            </div>
        </div>

        <div class="row">
            @foreach ($owners as $owner)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="owner-card text-center p-4 bg-white rounded shadow-hover h-100">
                        <div class="owner-avatar mb-3">
                            <img src="{{ asset('storage/' . $owner->image) }}"
                                 alt="{{ $owner->name }}"
                                 class="img-fluid rounded-circle owner-img">
                        </div>
                        <h4 class="owner-name">{{ $owner->name }}</h4>
                        <span class="owner-email d-block mb-2">{{ $owner->email }}</span>
                        <p class="owner-note text-muted mb-3">"{{ $owner->note }}"</p>

                        @if ($owner->facebook || $owner->instagram || $owner->linkedin)
                            <ul class="social-links list-inline mt-2">
                                @if ($owner->facebook)
                                    <li class="list-inline-item">
                                        <a href="{{ $owner->facebook }}" target="_blank">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                @endif
                                @if ($owner->instagram)
                                    <li class="list-inline-item">
                                        <a href="{{ $owner->instagram }}" target="_blank">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                @endif
                                @if ($owner->linkedin)
                                    <li class="list-inline-item">
                                        <a href="{{ $owner->linkedin }}" target="_blank">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Optional CSS -->
<style>
/* Highlight span for Owners */
.highlight-owner {
    color: #f07604; /* أصفر برتقالي */
    border-bottom: 3px solid #000; /* خط أسود تحته */
    padding-bottom: 5px;
}

/* Section Title */
.owners-section h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 15px;
}
.owners-section p {
    color: #555;
    font-size: 16px;
}

/* Owner Card */
.owner-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: 1px solid #e0e0e0;
}
.owner-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* Owner Image */
.owner-img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border: 3px solid #f07604;
}

/* Owner Text */
.owner-card .owner-name {
    font-size: 22px;
    font-weight: 700;
    margin-top: 10px;
}
.owner-card .owner-email {
    font-size: 14px;
    color: #777;
}
.owner-card .owner-note {
    font-style: italic;
    font-size: 15px;
    color: #555;
}

/* Social Links */
.social-links li a {
    color: #f07604;
    font-size: 18px;
    margin: 0 6px;
    transition: color 0.3s;
}
.social-links li a:hover {
    color: #009de6;
}
</style>




@endsection
