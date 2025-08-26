@extends('Layouts.master')



@section('title', 'Home')

@section('banar')
    <div class="hero-area hero-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 offset-lg-2 text-center">
                    <div class="hero-text">
                        <div class="hero-text-tablecell">
                            <p class="subtitle">Timeless Style & Elegance</p>
                            <h1 style="color: whitesmoke">Discover <span style="color:rgb(3, 40, 79)">Luxury</span>
                            </h1>
                            <div class="hero-btns">
                                <a href="{{ route('categories.index') }}" class="boxed-btn">Explore Collection</a>
                                <a href="{{ route('contact') }}" class="bordered-btn">Get in Touch</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="list-section pt-80 pb-80">
        <div class="container">

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="list-box d-flex align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="content">
                            <h3>Free Shipping</h3>
                            <p>When order over $75</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="list-box d-flex align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-phone-volume"></i>
                        </div>
                        <div class="content">
                            <h3>24/7 Support</h3>
                            <p>Get support all day</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="list-box d-flex justify-content-start align-items-center">
                        <div class="list-icon">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div class="content">
                            <h3>Refund</h3>
                            <p>Get refund within 3 days!</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection


@section('content')

    {{--  Hero Section End --}}

    {{--  Define Category  تعريف الاقسام  --}}
    <div class="Categories-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Sections</h3>
                        <p><span style="color: rgb(214, 164, 27)">Every</span> click brings you closer to an exceptional
                            shopping experience.</p>
                    </div>
                </div>
            </div>
            {{-- End Define Category --}}



            {{--  Category Items عرض الاقسام  --}}
            {{-- categories => come from CategoryController@index  --}}
<div class="row">
    @foreach ($categories as $category)
        <div class="col-lg-4 col-md-6 d-flex mb-4">
            <div class="single-product-item w-100 text-center shadow-sm"
                 style="border-radius: 20px; background: #fff; transition: 0.3s;">

                {{-- صورة الكاتيجوري --}}
                <div class="product-image" style="border-radius: 20px 20px 0 0; overflow: hidden;">
                    <a href="{{ route('categories.show', $category->id) }}">
                        <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('assets/img/feature-bg.jpg') }}"
                             alt="{{ $category->name }}"
                             class="img-fluid w-100"
                             style="height: 220px; object-fit: cover;">
                    </a>
                </div>

                {{-- اسم ووصف الكاتيجوري --}}
                <div class="p-3">
                    <h4 class="fw-bold">{{ $category->name }}</h4>
                    <p class="text-muted" style="font-size: 14px;">
                        {{ Str::limit($category->description, 100) }}
                    </p>

                    {{-- صاحب الكاتيجوري --}}
                    <a href="{{ route('users.other.profile', $category->user->id ?? 0) }}" style="text-decoration: none;">
                        <div style="display: flex; align-items: center; gap: 10px; justify-content: center;">

                            <!-- الدائرة -->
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
                                box-shadow: 0px 4px 8px rgba(0,0,0,0.15);
                            ">
                                {{ strtoupper(substr($category->user->name ?? 'U', 0, 1)) }}
                            </div>

                            <!-- الاسم -->
                            <span style="color: #143b15; font-weight: 600; font-size: 15px;">
                                {{ $category->user->name ?? 'Unknown Owner' }}
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Extra CSS --}}
<style>
    .single-product-item:hover {
        transform: translateY(-8px);
        box-shadow: 0px 8px 20px rgba(0,0,0,0.15) !important;
    }
</style>


            {{--  End Category Items --}}

        </div>
    </div>

    <!-- Offer banner section -->
    <section class="cart-banner pt-100 pb-100">
        <div class="container">
            <div class="row clearfix">

                <!--Image Column-->
                <div class="image-column col-lg-6">
                    <div class="image">
                        <div class="price-box">
                            <div class="inner-price">
                                <span class="price">
                                    <strong>30%</strong> <br> offer
                                </span>
                            </div>
                        </div>
                        <img src="assets\img\dd.jpg" alt="">
                    </div>
                </div>

                <!--Content Column-->
                <div class="content-column col-lg-6">
                    <h3><span class="orange-text"> Shopping</span> Experience</h3>
                    <h4>Luxury You Deserve</h4>
                    <div class="text">
                        Discover a world of elegance and sophistication in our online store.
                        From premium perfumes and timeless watches to carefully selected luxury items — each product is
                        designed to elevate your lifestyle.
                        <br><br>
                        Our collection blends quality with style, ensuring you stand out with every purchase.
                        Experience shopping like never before — refined, effortless, and tailored just for you.
                    </div>
                    <br>

                    {{-- -
                        The Time OF Discount
                        You Can Use Any Date You Want
                        But Make Sure To Use The Same Format As Shown Below
                        The Format Is: YYYY/MM/DD
                    --}}
                    <div class="time-counter">
                        <div class="time-countdown clearfix" data-countdown="2025/11/1">
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Days</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Hours</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Mins</div>
                            </div>
                            <div class="counter-column">
                                <div class="inner"><span class="count">00</span>Secs</div>
                            </div>
                        </div>
                    </div>
                    {{-- Make Route Has That Name To Display Products Has Desount --}}
                    <a href="{{ route('categories.index') }}" class="cart-btn mt-3"><i class="fas fa-shopping-cart"></i>
                        Explore Luxury</a>
                </div>

            </div>
        </div>
    </section>

    {{-- <!-- Testimonial Section  Owners  --> --}}



    <!-- Owners Section -->
    <!-- Owners Section -->
    <br>
    <br>


    {{-- Advetesment Section  --}}
    <div class="abt-section mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="abt-bg">
                        <a href="https://youtu.be/hWVJucr3Il8?si=qle76RE05Kfu9GDj" class="video-play-btn popup-youtube">
                            <li class="fas fa-play"></li>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="abt-text">
                        <p class="top-sub">Since Year 2025</p>
                        <h2>We are <span class="orange-text">Souq-Com</span></h2>
                        <p>
                            Welcome to <b style="color: rgb(224, 140, 14)">Souq-Com</b>, where elegance meets
                            excellence.
                            We are a luxury-focused eCommerce platform dedicated to curating high-end products —
                            from
                            premium perfumes and timeless watches to refined accessories that elevate your
                            lifestyle.

                            Backed by a passion for quality and customer satisfaction, we handpick every item to
                            ensure it
                            reflects class, style, and distinction. Whether you're searching for a unique gift or
                            treating
                            yourself, we promise an </p>
                        <p>Your elegance, our mission.
                            Join thousands of satisfied customers who trust us for authenticity, exclusivity, and
                            elegance
                            in every purchase.</p>
                        <a href="{{ route('about') }}" class="boxed-btn mt-4">know more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--  End Advertesment Section    --}}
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
                                <img src="{{ asset('storage/' . $owner->image) }}" alt="{{ $owner->name }}"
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
            color: #f07604;
            /* أصفر برتقالي */
            border-bottom: 3px solid #000;
            /* خط أسود تحته */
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
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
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


    {{-- News Section  --}}
    @php $i = 0; @endphp
    <div class="latest-news pt-150 pb-150">
        <div class="container">

            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> News</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque
                            eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>

            <div class="row">


                @foreach ($news as $new)
                    <div class="col-lg-4 col-md-6">
                        <div class="single-latest-news">
                            <a href="{{ route('news.show', $new->id) }}">
                                <div class="latest-news-bg"
                                    style="background-image: url('{{ $new->image ? asset('storage/' . $new->image) : asset('images/no-image.png') }}');">
                                </div>
                            </a>
                            <div class="news-text-box">
                                <h3><a href="/news/{{ $new->id }}">{{ $new->title }}</a></h3>
                                <p class="blog-meta">
                                    <span class="author"><i class="fas fa-user"></i>
                                        {{ $new->users->name ?? 'Unknown' }}
                                    </span>
                                    <span class="date">
                                        <i class="fas fa-calendar"></i> {{ $new->created_at->format('d F, Y') }}
                                    </span>
                                </p>
                                <p class="excerpt">{{ Str::limit($new->content, 100) }}</p>
                                <a href="{{ route('news.show', $new->id) }}" class="read-more-btn">read more <i
                                        class="fas fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- <div class="col-lg-4 col-md-6">
                    <div class="single-latest-news">
                        <a href="single-news.html">
                            <div class="latest-news-bg news-bg-1"></div>
                        </a>
                        <div class="news-text-box">
                            <h3><a href="single-news.html">You will vainly look for fruit on it in autumn.</a></h3>
                            <p class="blog-meta">
                                <span class="author"><i class="fas fa-user"></i> Admin</span>
                                <span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
                            </p>
                            <p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus
                                nisi.
                                Praesent vitae mattis nunc, egestas viverra eros.</p>
                            <a href="single-news.html" class="read-more-btn">read more <i
                                    class="fas fa-angle-right"></i></a>
                        </div>
                    </div>
                </div> --}}

            </div>
            <hr>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="{{ route('news.index') }}" class="boxed-btn">More News</a>
                </div>
            </div>
        </div>
    </div>
    {{-- End News Section --}}



@endsection
