@extends('frontend.layouts.master')
@section('title','MyEvent || HOME PAGE')
@section('main-content')

@php
    /* ─── Load theme sections config — safe fallback if migration not run ─── */
    $__sections = \App\Models\Settings::defaultSections(); // all true by default
    try {
        $__settings = \App\Models\Settings::first();
        if ($__settings) {
            $__sections = $__settings->sections; // uses the accessor with merge
        }
    } catch (\Exception $e) {
        // Safe default
    }
@endphp

<!-- ============================================================
     CHERISHX CIRCULAR CATEGORY GRID (Top of Page)
     ============================================================ -->
<!-- ============================================================
     CHERISHX CIRCULAR CATEGORY GRID (Top of Page)
     ============================================================ -->
<section class="cherishx-circular-categories" style="background: linear-gradient(180deg, var(--accent-light) 0%, var(--surface) 100%);">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="circular-cats-wrapper mef-cat-wrapper">
            <a href="{{route('product-cat', 'birthday-party')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_kids.png" alt="Kids Activities">
                </div>
                <span>Kids Activities</span>
            </a>
            <a href="{{route('product-cat', 'birthday-party')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_kids.png" alt="Kids Birthday Decoration">
                </div>
                <span>Kids Birthday</span>
            </a>
            <a href="{{route('product-cat', 'birthday-party')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_anniversary.png" alt="Anniversary Decoration">
                </div>
                <span>Anniversary</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_haldi.png" alt="Haldi Mehndi Decoration">
                </div>
                <span>Haldi Mehndi</span>
            </a>
            <a href="{{route('product-cat', 'party-accessories')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_gifts.png" alt="Personalised Gift">
                </div>
                <span>Gifts</span>
            </a>
            <a href="{{route('product-cat', 'corporate-events')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_corporate.png" alt="Corporate Event Decoration">
                </div>
                <span>Corporate</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/candlelight_dinner.png" alt="Proposal Setup">
                </div>
                <span>Proposal</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_anniversary.png" alt="Bachelorette Decoration">
                </div>
                <span>Bachelorette</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/candlelight_dinner.png" alt="First Night Decoration">
                </div>
                <span>First Night</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_anniversary.png" alt="Engagement Decoration">
                </div>
                <span>Engagement</span>
            </a>
            <a href="{{route('product-cat', 'balloon-decor')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/baby_welcome.png" alt="House Warming Decoration">
                </div>
                <span>House Warming</span>
            </a>
            <a href="{{route('product-cat', 'bridal-decoration')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_haldi.png" alt="Flower Decoration">
                </div>
                <span>Flower</span>
            </a>
            <a href="{{route('product-cat', 'balloon-decor')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_gifts.png" alt="Helium Balloons">
                </div>
                <span>Helium Balloons</span>
            </a>
            <a href="{{route('product-cat', 'balloon-decor')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_gifts.png" alt="Birthday Balloon Gift">
                </div>
                <span>Balloon Gifts</span>
            </a>
            <a href="{{route('product-cat', 'corporate-events')}}" class="circular-cat-item">
                <div class="img-wrapper">
                    <img src="/storage/photos/1/products/cat_corporate.png" alt="Banquet / Stage Decoration">
                </div>
                <span>Banquet Stage</span>
            </a>
            <a href="https://api.whatsapp.com/send?phone=918010679679&text=Hi%20Team%2C%20I%20need%20custom%20decorations..." target="_blank" class="circular-cat-item">
                <div class="img-wrapper whatsapp-custom">
                    <img src="/storage/photos/1/products/cat_gifts.png" alt="Something Else?">
                </div>
                <span>Something Else?</span>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SECTION 1 ── HERO SLIDER (Rounded with side margin)
══════════════════════════════════════════════════════════════ --}}
@if($__sections['hero_slider'] ?? true)
@if(count($banners)>0)
    <section id="Gslider" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            @foreach($banners as $key=>$banner)
        <li data-target="#Gslider" data-slide-to="{{$key}}" class="{{(($key==0)? 'active' : '')}}"></li>
            @endforeach
        </ol>
        <div class="carousel-inner" role="listbox">
                <div class="mef-orb-container" aria-hidden="true">
                    <div class="mef-orb mef-orb-1"></div>
                    <div class="mef-orb mef-orb-2"></div>
                    <div class="mef-orb mef-orb-3"></div>
                </div>
                <div class="mef-twinkle-container" aria-hidden="true">
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                    <div class="mef-twinkle"></div>
                </div>
                @foreach($banners as $key=>$banner)
                <div class="carousel-item {{(($key==0)? 'active' : '')}}">
                    <img class="first-slide" src="{{$banner->photo}}" alt="First slide">
                    <div class="mef-sparkle-overlay" aria-hidden="true">
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                        <div class="mef-sparkle"></div>
                    </div>
                    <div class="carousel-caption d-block text-left">
                        <h1 class="mef-hero-stagger mef-hero-stagger-1">{{$banner->title}}</h1>
                        <p class="mef-hero-stagger mef-hero-stagger-2">{!! html_entity_decode($banner->description) !!}</p>
                        <a class="btn btn-lg ws-btn mef-hero-stagger mef-hero-stagger-3 mef-celebration-ring" href="{{route('product-grids')}}" role="button" data-confetti>Book Now<i class="far fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
        <a class="carousel-control-prev" href="#Gslider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#Gslider" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
        </a>
    </section>
@endif
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 2 ── OCCASIONS (Make Every Occasion Extra Special)
     ═══════════════════════════════════════════════════════════ --}}
@if($__sections['category_banners'] ?? true)
<section class="occasions-section" style="background:linear-gradient(180deg, var(--surface) 0%, var(--primary-light) 100%);">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="occasions-title mef-shimmer-text">Make Every Occasion Extra Special</div>
        <div class="occasions-grid mef-stagger-chain">
            <div class="occasion-card-col">
                <a href="{{route('product-cat', 'birthday-party')}}" class="occasion-card">
                    <div class="img-container">
                        <div class="occasion-img-overlay">
                            <span class="occasion-icon">🎂</span>
                        </div>
                        <img src="/storage/photos/1/products/birthday_decor.png" alt="Birthday">
                    </div>
                    <div class="card-info">
                        <h3>Birthday</h3>
                    </div>
                </a>
            </div>
            <div class="occasion-card-col">
                <a href="{{route('product-cat', 'balloon-decor')}}" class="occasion-card">
                    <div class="img-container">
                        <img src="/storage/photos/1/products/baby_welcome.png" alt="Baby Welcome">
                    </div>
                    <div class="card-info">
                        <h3>Baby Welcome</h3>
                    </div>
                </a>
            </div>
            <div class="occasion-card-col">
                <a href="{{route('product-cat', 'balloon-decor')}}" class="occasion-card">
                    <div class="img-container">
                        <img src="/storage/photos/1/products/baby_shower.png" alt="Baby Shower">
                    </div>
                    <div class="card-info">
                        <h3>Baby Shower</h3>
                    </div>
                </a>
            </div>
            <div class="occasion-card-col">
                <a href="{{route('product-cat', 'bridal-decoration')}}" class="occasion-card">
                    <div class="img-container">
                        <img src="/storage/photos/1/products/candlelight_dinner.png" alt="Candlelight Dinner">
                    </div>
                    <div class="card-info">
                        <h3>Candlelight Dinner</h3>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 3 ── TRENDING PRODUCTS (Experience Grids)
══════════════════════════════════════════════════════════════ --}}
@if($__sections['trending_products'] ?? true)
<div class="product-area section">
        <div class="container-fluid" style="padding: 0 4%;">
            <div class="row">
                <div class="col-12">
                    <div class="section-title text-left mef-title-reveal" style="margin-bottom:30px;">
                        <h2>Trending Experiences</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-info">
                        <div class="nav-main" style="margin-bottom: 25px;">
                            <!-- Tab Nav -->
                            <ul class="nav nav-tabs filter-tope-group" id="myTab" role="tablist" style="border-bottom:none;">
                                @php
                                    $categories=DB::table('categories')->where('status','active')->where('is_parent',1)->get();
                                @endphp
                                @if($categories)
                                <button class="btn how-active1" style="border-radius:20px; padding: 6px 18px; font-size:13px; font-weight:600; margin-right:8px; border:1px solid #ddd;" data-filter="*">
                                    All Experiences
                                </button>
                                    @foreach($categories as $key=>$cat)
                                    <button class="btn" style="border-radius:20px; padding: 6px 18px; font-size:13px; font-weight:600; margin-right:8px; border:1px solid var(--border); background:none; color:var(--muted);" data-filter=".{{$cat->id}}">
                                        {{$cat->title}}
                                    </button>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <div class="tab-content isotope-grid" id="myTabContent">
                             <!-- Start Single Tab -->
                            @if($product_lists)
                                @foreach($product_lists as $key=>$product)
                                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item {{$product->cat_id}}">
                                    <div class="single-product">
                                        <div class="product-img">
                                            <a href="{{route('product-detail',$product->slug)}}">
                                                @php
                                                    $photo=explode(',',$product->photo);
                                                @endphp
                                                <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}" loading="lazy">
                                                @if($product->stock<=0)
                                                    <span class="experience-badge mef-badge-glow bg-danger">Sold Out</span>
                                                @elseif($product->condition=='new')
                                                    <span class="experience-badge mef-badge-glow">New</span>
                                                @elseif($product->condition=='hot')
                                                    <span class="experience-badge mef-badge-glow">Hot Seller</span>
                                                @elseif($product->discount > 0)
                                                    <span class="experience-badge mef-badge-glow bg-success">{{$product->discount}}% Off</span>
                                                @endif
                                            </a>
                                            <div class="button-head">
                                                <div class="product-action">
                                                    <a data-toggle="modal" data-target="#{{$product->id}}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick Shop</span></a>
                                                    <a title="Wishlist" href="{{route('add-to-wishlist',$product->slug)}}" data-confetti><i class="ti-heart"></i><span>Add to Wishlist</span></a>
                                                </div>
                                                <div class="product-action-2">
                                                    <a title="Add to cart" href="{{route('add-to-cart',$product->slug)}}" data-confetti>Add to cart</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-content">
                                            <div>
                                                <h3><a href="{{route('product-detail',$product->slug)}}">{{$product->title}}</a></h3>
                                                <div class="card-location-info">
                                                    <i class="ti-location-pin"></i> At your location
                                                </div>
                                            </div>
                                            <div>
                                                <div class="card-price-row">
                                                    @php
                                                        $after_discount=($product->price-($product->price*$product->discount)/100);
                                                    @endphp
                                                    <span class="new-price">₹{{number_format($after_discount,0)}}</span>
                                                    @if($product->discount > 0)
                                                        <span class="old-price">₹{{number_format($product->price,0)}}</span>
                                                    @endif
                                                </div>
                                                <a href="{{route('product-detail',$product->slug)}}" class="card-book-btn" data-confetti>Book Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 4 ── FEATURED BANNER (Medium Banner)
══════════════════════════════════════════════════════════════ --}}
@if($__sections['featured_banner'] ?? true)
<section class="midium-banner">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row">
            @if($featured)
                @foreach($featured as $data)
                    <!-- Single Banner  -->
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="single-banner">
                            @php
                                $photo=explode(',',$data->photo);
                            @endphp
                            <img src="{{$photo[0]}}" alt="{{$photo[0]}}">
                            <div class="content">
                                <p>{{$data->cat_info['title']}}</p>
                                <h3 style="font-size:22px; font-weight:700;">{{$data->title}} <br>Up to<span style="background:linear-gradient(135deg,var(--primary),var(--accent)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-size:26px;"> {{$data->discount}}%</span></h3>
                                <a href="{{route('product-detail',$data->slug)}}" data-confetti>Book Now</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 5 ── HOT ITEMS (Most Popular Carousel)
══════════════════════════════════════════════════════════════ --}}
@if($__sections['hot_items'] ?? true)
<div class="product-area most-popular section" style="background: linear-gradient(180deg, var(--surface), var(--background)) !important;">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row">
            <div class="col-12">
                    <div class="section-title text-left mef-title-reveal" style="margin-bottom:30px;">
                        <h2 class="mef-shimmer-text">Highly Recommended Surprises</h2>
                    </div>
                    <div class="section-sub mef-rotating-badge" style="text-align:left; font-size:13px; color:var(--muted); margin-top:-20px; margin-bottom:20px;">
                        <span style="display:inline-block; background:linear-gradient(135deg,var(--accent),var(--primary)); color:#fff; padding:3px 12px; border-radius:20px; font-size:11px; font-weight:600; letter-spacing:0.5px;">★ TRENDING</span>
                    </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="owl-carousel popular-slider">
                    @foreach($product_lists as $product)
                        @if($product->condition=='hot')
                        <div class="single-product">
                            <div class="product-img">
                                <a href="{{route('product-detail',$product->slug)}}">
                                    @php
                                        $photo=explode(',',$product->photo);
                                    @endphp
                                    <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}" loading="lazy">
                                    @if($product->discount > 0)
                                        <span class="experience-badge mef-badge-glow bg-success">{{$product->discount}}% Off</span>
                                    @else
                                        <span class="experience-badge mef-badge-glow">Hot Seller</span>
                                    @endif
                                </a>
                                <div class="button-head">
                                    <div class="product-action">
                                        <a data-toggle="modal" data-target="#{{$product->id}}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick Shop</span></a>
                                        <a title="Wishlist" href="{{route('add-to-wishlist',$product->slug)}}" data-confetti><i class="ti-heart"></i><span>Add to Wishlist</span></a>
                                    </div>
                                    <div class="product-action-2">
                                        <a href="{{route('add-to-cart',$product->slug)}}" data-confetti>Add to cart</a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-content">
                                <div>
                                    <h3><a href="{{route('product-detail',$product->slug)}}">{{$product->title}}</a></h3>
                                    <div class="card-location-info">
                                        <i class="ti-location-pin"></i> At your location
                                    </div>
                                </div>
                                <div>
                                    <div class="card-price-row">
                                        @php
                                        $after_discount=($product->price-($product->price*$product->discount)/100)
                                        @endphp
                                        <span class="new-price">₹{{number_format($after_discount,0)}}</span>
                                        <span class="old-price">₹{{number_format($product->price,0)}}</span>
                                    </div>
                                    <a href="{{route('product-detail',$product->slug)}}" class="card-book-btn" data-confetti>Book Now</a>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 6 ── LATEST ITEMS
══════════════════════════════════════════════════════════════ --}}
@if($__sections['latest_items'] ?? true)
<section class="shop-home-list section" style="background: linear-gradient(180deg, var(--background), var(--surface)) !important;">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="shop-section-title text-left mef-title-reveal" style="margin-bottom:30px;">
                            <h1>Freshly Added Surprises</h1>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @php
                        $latest_product_lists=DB::table('products')->where('status','active')->orderBy('id','DESC')->limit(6)->get();
                    @endphp
                    @foreach($latest_product_lists as $product)
                        <div class="col-md-4 mb-4">
                            <!-- Start Single List  -->
                            <div class="single-list" style="border:1px solid var(--border); border-radius:12px; padding:12px; background:var(--surface); display:flex; gap:15px; align-items:center;">
                                <div class="list-image" style="width:100px; height:100px; border-radius:8px; overflow:hidden; flex-shrink:0;">
                                    @php
                                        $photo=explode(',',$product->photo);
                                    @endphp
                                    <img src="{{$photo[0]}}" alt="{{$photo[0]}}" style="width:100%; height:100%; object-fit:cover;">
                                </div>
                                <div class="content" style="flex-grow:1;">
                                    <h4 class="title" style="margin-bottom:8px;"><a href="{{route('product-detail',$product->slug)}}" style="font-size:14px; font-weight:600; color:var(--foreground);">{{$product->title}}</a></h4>
                                    @php
                                        $after_discount=($product->price-($product->price*$product->discount)/100);
                                    @endphp
                                    <p class="price" style="color:var(--primary); font-weight:700; font-size:15px;">₹{{number_format($after_discount,0)}}</p>
                                </div>
                            </div>
                            <!-- End Single List  -->
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 7 ── BLOG POSTS
══════════════════════════════════════════════════════════════ --}}
@if($__sections['blog'] ?? true)
<section class="shop-blog section">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-left mef-title-reveal" style="margin-bottom:30px;">
                    <h2>From Our Celebration Blog</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @if($posts)
                @foreach($posts as $post)
                    <div class="col-lg-4 col-md-6 col-12">
                        <!-- Start Single Blog  -->
                        <div class="shop-single-blog" style="border: 1px solid var(--border); border-radius:12px; overflow:hidden; background:var(--surface); margin-bottom:20px;">
                            <img src="{{$post->photo}}" alt="{{$post->photo}}" loading="lazy" style="width:100%; height:200px; object-fit:cover; transition:transform 0.6s ease;">
                            <div class="content" style="padding:20px;">
                                <p class="date" style="font-size:12px; color:var(--muted); margin-bottom:5px;">{{$post->created_at->format('d M, Y')}}</p>
                                <a href="{{route('blog.detail',$post->slug)}}" class="title" style="font-size:16px; font-weight:600; color:var(--foreground); display:block; margin-bottom:12px; min-height:44px;">{{$post->title}}</a>
                                <a href="{{route('blog.detail',$post->slug)}}" class="more-btn" style="color:var(--primary); font-weight:600; font-size:13px;">Continue Reading</a>
                            </div>
                        </div>
                        <!-- End Single Blog  -->
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 7b ── STATS COUNTER (Social Proof)
══════════════════════════════════════════════════════════════ --}}
@if($__sections['stats_counter'] ?? true)
<section class="mef-stats-section" style="background:linear-gradient(135deg, var(--accent-dark) 0%, var(--primary-dark) 100%); padding:60px 0;">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row mef-stagger-chain">
            <div class="col-lg-3 col-md-6 col-6 mef-stats-item">
                <div class="mef-stats-card">
                    <div class="mef-stats-icon">🎉</div>
                    <div class="mef-stats-number" data-counter="500">0</div>
                    <div class="mef-stats-label">Celebrations Done</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mef-stats-item">
                <div class="mef-stats-card">
                    <div class="mef-stats-icon">📍</div>
                    <div class="mef-stats-number" data-counter="50">0</div>
                    <div class="mef-stats-label">Cities Covered</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mef-stats-item">
                <div class="mef-stats-card">
                    <div class="mef-stats-icon">😊</div>
                    <div class="mef-stats-number" data-counter="10000">0</div>
                    <div class="mef-stats-label">Happy Customers</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 mef-stats-item">
                <div class="mef-stats-card">
                    <div class="mef-stats-icon">⭐</div>
                    <div class="mef-stats-number">4.9</div>
                    <div class="mef-stats-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 8 ── SERVICES STRIP
══════════════════════════════════════════════════════════════ --}}
@if($__sections['services_strip'] ?? true)
<section class="shop-services section home" style="background:linear-gradient(135deg, var(--primary-light), var(--accent-light)); padding:50px 0;">
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-rocket"></i>
                    <h4>Free Shipping</h4>
                    <p>On orders above ₹1,000</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-reload"></i>
                    <h4>Easy Rescheduling</h4>
                    <p>Up to 24 hours prior</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-lock"></i>
                    <h4>Secure Bookings</h4>
                    <p>100% secure payment gateways</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-tag"></i>
                    <h4>Best Price Guaranteed</h4>
                    <p>India's best surprise planners</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════
     SECTION 9 ── NEWSLETTER
══════════════════════════════════════════════════════════════ --}}
@if($__sections['newsletter'] ?? true)
@include('frontend.layouts.newsletter')
@endif

<!-- Modals -->
@if($product_lists)
    @foreach($product_lists as $key=>$product)
        <div class="modal fade" id="{{$product->id}}" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content" style="border-radius:12px; overflow:hidden;">
                        <div class="modal-header" style="border-bottom:none;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
                        </div>
                        <div class="modal-body" style="padding: 0 20px 20px 20px;">
                            <div class="row no-gutters">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                    <!-- Product Slider -->
                                    <div class="product-gallery">
                                        <div class="quickview-slider-active">
                                            @php
                                                $photo=explode(',',$product->photo);
                                            @endphp
                                            @foreach($photo as $data)
                                                <div class="single-slider">
                                                    <img src="{{$data}}" alt="{{$data}}" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:8px;">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                    <div class="quickview-content" style="padding-left:20px;">
                                        <h2 style="font-size:22px; font-weight:700; color:var(--foreground); margin-bottom:8px;">{{$product->title}}</h2>
                                        <div class="quickview-ratting-review" style="margin-bottom:12px;">
                                            <div class="quickview-ratting-wrap">
                                                <div class="quickview-ratting" style="color:#ffb300;">
                                                    @php
                                                        $rate=DB::table('product_reviews')->where('product_id',$product->id)->avg('rate');
                                                        $rate_count=DB::table('product_reviews')->where('product_id',$product->id)->count();
                                                    @endphp
                                                    @for($i=1; $i<=5; $i++)
                                                        @if($rate>=$i)
                                                            <i class="yellow fa fa-star"></i>
                                                        @else
                                                            <i class="fa fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <a href="#" style="font-size:12px; color:var(--muted);"> ({{$rate_count}} reviews)</a>
                                            </div>
                                        </div>
                                        @php
                                            $after_discount=($product->price-($product->price*$product->discount)/100);
                                        @endphp
                                        <h3 style="font-size:20px; font-weight:700; color:var(--primary); margin-bottom:12px;">
                                            ₹{{number_format($after_discount,0)}} 
                                            @if($product->discount > 0)
                                                <small><del style="color:var(--muted); font-size:14px; margin-left:8px;">₹{{number_format($product->price,0)}}</del></small>
                                            @endif
                                        </h3>
                                        <div class="quickview-peragraph" style="font-size:13.5px; color:var(--muted); line-height:1.6; margin-bottom:15px;">
                                            <p>{!! html_entity_decode($product->summary) !!}</p>
                                        </div>
                                        <form action="{{route('single-add-to-cart')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="slug" value="{{$product->slug}}">
                                            <div class="quantity" style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
                                                <input type="text" name="quant[1]" class="input-number" data-min="1" data-max="1000" value="1" style="width:50px; text-align:center; height:36px; border:1px solid #ddd; border-radius:4px;">
                                            </div>
                                            <div class="add-to-cart" style="display:flex; gap:10px;">
                                                <button type="submit" class="btn" style="background:var(--primary); color:#fff; border:none; padding:8px 24px; border-radius:6px; font-weight:600;" data-confetti>Book Now</button>
                                                <a href="{{route('add-to-wishlist',$product->slug)}}" class="btn min" style="border:1px solid var(--border); padding:8px 12px; border-radius:6px; color:var(--muted);" data-confetti><i class="ti-heart"></i></a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    @endforeach
@endif

@endsection

@push('styles')
    <style>
        /* ================================================================
           ROSË NOIR — Premium Event Theme
           Modern, celebratory, elegant.
           ================================================================ */

        /* ── Section titles (global) ── */
        .section-title h2,
        .shop-section-title h1 {
            font-size: 28px !important;
            font-weight: 700;
            color: var(--foreground);
            position: relative;
            padding-bottom: 12px;
            display: inline-block;
        }
        .section-title h2::after,
        .shop-section-title h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        /* ── Circular Category Grid ── */
        .cherishx-circular-categories {
            padding: 30px 0 15px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        .mef-cat-wrapper > * {
            opacity: 0;
            transform: translateY(20px) scale(0.85);
            transition: opacity 0.5s cubic-bezier(0.34, 1.56, 0.64, 1),
                        transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .mef-cat-wrapper.mef-visible > * {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .mef-cat-wrapper.mef-visible > *:nth-child(1)  { transition-delay: 0.02s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(2)  { transition-delay: 0.06s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(3)  { transition-delay: 0.10s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(4)  { transition-delay: 0.14s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(5)  { transition-delay: 0.18s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(6)  { transition-delay: 0.22s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(7)  { transition-delay: 0.26s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(8)  { transition-delay: 0.30s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(9)  { transition-delay: 0.34s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(10) { transition-delay: 0.38s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(11) { transition-delay: 0.42s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(12) { transition-delay: 0.46s; }
        .mef-cat-wrapper.mef-visible > *:nth-child(13) { transition-delay: 0.50s; }
        .circular-cats-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding-bottom: 12px;
            justify-content: center;
        }
        .circular-cat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-width: 88px;
            text-decoration: none !important;
            transition: transform 0.25s ease;
        }
        .circular-cat-item:hover {
            transform: translateY(-4px);
        }
        .circular-cat-item .img-wrapper {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            background: var(--primary-light);
        }
        .circular-cat-item:hover .img-wrapper {
            border-color: var(--primary);
            box-shadow: 0 4px 20px color-mix(in srgb, var(--primary) 20%, transparent);
        }
        .circular-cat-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .circular-cat-item span {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted) !important;
            margin-top: 7px;
            line-height: 1.3;
            letter-spacing: 0.3px;
        }
        .circular-cat-item:hover span {
            color: var(--primary) !important;
        }
        .img-wrapper.whatsapp-custom {
            background: #F0FDF4;
            border-color: rgba(34,197,94,0.2);
        }

        /* ── Occasions Section ── */
        .occasions-section {
            padding: 50px 0 40px;
            background: var(--surface);
        }
        .occasions-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: var(--foreground);
            margin-bottom: 30px;
            position: relative;
        }
        .occasions-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
            margin: 12px auto 0;
        }
        .occasions-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .occasion-card-col {
            flex: 0 0 calc(25% - 15px);
            max-width: calc(25% - 15px);
        }
        .occasion-card {
            display: block;
            text-decoration: none !important;
            background: var(--surface);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .occasion-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px color-mix(in srgb, var(--primary) 10%, rgba(0,0,0,0.08));
            border-color: color-mix(in srgb, var(--primary) 20%, transparent);
        }
        .occasion-card .img-container {
            width: 100%;
            aspect-ratio: 1/1;
            overflow: hidden;
            position: relative;
        }
        .occasion-card .img-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(0,0,0,0.15), transparent);
            pointer-events: none;
        }
        .occasion-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .occasion-card:hover img {
            transform: scale(1.08);
        }
        .occasion-card .card-info {
            padding: 14px 12px;
            text-align: center;
            background: var(--surface);
        }
        .occasion-card .card-info h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--foreground) !important;
            margin: 0;
            transition: color 0.2s;
        }
        .occasion-card:hover .card-info h3 {
            color: var(--primary) !important;
        }

        /* ── Hero Carousel ── */
        #Gslider {
            margin: 20px 4% !important;
            border-radius: 20px !important;
            overflow: hidden !important;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08) !important;
        }
        #Gslider .carousel-inner {
            background: var(--foreground);
            height: 480px;
        }
        #Gslider .carousel-item,
        #Gslider .carousel-inner img {
            height: 480px;
            width: 100%;
            object-fit: cover;
        }
        #Gslider .carousel-inner .carousel-item::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,
                rgba(225,29,72,0.35) 0%,
                rgba(124,58,237,0.25) 50%,
                transparent 80%);
            pointer-events: none;
            z-index: 1;
        }
        #Gslider .carousel-caption {
            top: 50%;
            transform: translateY(-50%);
            bottom: auto;
            left: 8%;
            right: 8%;
            z-index: 2;
            text-align: left;
        }
        #Gslider .carousel-inner .carousel-caption h1 {
            font-size: 44px;
            font-weight: 800;
            line-height: 1.15;
            color: #ffffff;
            text-shadow: 0 2px 20px rgba(0,0,0,0.4);
            margin-bottom: 12px;
            max-width: 650px;
        }
        #Gslider .carousel-inner .carousel-caption p {
            font-size: 16px;
            color: rgba(255,255,255,0.9);
            text-shadow: 0 1px 10px rgba(0,0,0,0.4);
            margin: 0 0 28px 0;
            max-width: 550px;
            line-height: 1.6;
        }
        #Gslider .carousel-inner .carousel-caption .btn {
            padding: 14px 36px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #ffffff;
            border: none;
            box-shadow: 0 6px 20px color-mix(in srgb, var(--primary) 40%, transparent);
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        #Gslider .carousel-inner .carousel-caption .btn:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 30px color-mix(in srgb, var(--primary) 50%, transparent);
        }
        #Gslider .carousel-indicators li {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.4);
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        #Gslider .carousel-indicators li.active {
            width: 24px;
            border-radius: 4px;
            background: var(--primary);
        }

        /* ── Product Cards ── */
        .single-product {
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            border-radius: 14px !important;
            overflow: hidden !important;
            box-shadow: var(--shadow-sm) !important;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
            display: flex !important;
            flex-direction: column !important;
            height: 100% !important;
            animation: mef-float-card 4s ease-in-out infinite;
        }
        .single-product:nth-child(2n) {
            animation-delay: 0.5s;
        }
        .single-product:nth-child(3n) {
            animation-delay: 1s;
        }
        .single-product:nth-child(4n) {
            animation-delay: 1.5s;
        }
        .single-product:hover {
            transform: translateY(-8px) !important;
            box-shadow: 0 16px 40px color-mix(in srgb, var(--primary) 12%, rgba(0,0,0,0.08)) !important;
            border-color: color-mix(in srgb, var(--primary) 25%, transparent) !important;
            animation: none;
        }
        .single-product .product-img {
            position: relative;
            overflow: hidden;
            border-radius: 14px 14px 0 0 !important;
        }
        .single-product .product-img img {
            transition: transform 0.6s ease;
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
        }
        .single-product:hover .product-img img {
            transform: scale(1.06);
        }
        .experience-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 10;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .single-product .product-content {
            padding: 18px !important;
            display: flex !important;
            flex-direction: column !important;
            flex-grow: 1 !important;
            justify-content: space-between !important;
            background: var(--surface) !important;
        }
        .single-product .product-content h3 {
            margin: 0 0 6px 0 !important;
            min-height: 44px;
        }
        .single-product .product-content h3 a {
            font-size: 14.5px !important;
            font-weight: 600 !important;
            color: var(--foreground) !important;
            line-height: 1.4 !important;
        }
        .single-product .product-content h3 a:hover {
            color: var(--primary) !important;
        }
        .card-location-info {
            display: flex;
            align-items: center;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }
        .card-location-info i {
            color: var(--primary);
            margin-right: 4px;
            font-size: 13px;
        }
        .card-price-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 14px;
        }
        .card-price-row .new-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
        }
        .card-price-row .old-price {
            font-size: 13px;
            color: var(--muted);
            text-decoration: line-through;
        }
        .card-book-btn {
            background: linear-gradient(135deg, var(--primary), var(--accent)) !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            display: block;
            width: 100%;
            padding: 10px 0;
            border-radius: 8px;
            transition: all 0.25s ease;
            border: none !important;
            text-decoration: none !important;
            box-shadow: 0 3px 10px color-mix(in srgb, var(--primary) 25%, transparent);
            letter-spacing: 0.3px;
        }
        .card-book-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px color-mix(in srgb, var(--primary) 35%, transparent) !important;
        }

        /* ── Section background alternation ── */
        .product-area,
        .shop-home-list {
            padding: 50px 0 !important;
            background: var(--background) !important;
        }
        .most-popular {
            padding: 50px 0 !important;
            background: var(--surface) !important;
        }
        .shop-blog {
            padding: 50px 0 !important;
            background: var(--background) !important;
        }

        /* ── Services Strip ── */
        .shop-services.section.home {
            background: var(--surface) !important;
            border-top: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
        }
        .shop-services .single-service {
            padding: 30px 20px;
            text-align: center;
        }
        .shop-services .single-service i {
            color: var(--primary) !important;
        }
        .shop-services .single-service h4 {
            color: var(--foreground) !important;
            font-weight: 700;
        }
        .shop-services .single-service p {
            color: var(--muted) !important;
        }

        /* ── Blog Cards ── */
        .shop-single-blog {
            border: 1px solid var(--border) !important;
            border-radius: 14px !important;
            overflow: hidden !important;
            background: var(--surface) !important;
        }

        /* ── Latest Items List ── */
        .single-list {
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            background: var(--surface) !important;
        }
        .single-list .content .price {
            color: var(--primary) !important;
        }

        /* ── Newsletter ── */
        .newsletter-area .inner-content button {
            background: var(--accent) !important;
        }
        .newsletter-area .inner-content button:hover {
            background: var(--accent-dark) !important;
        }

        /* ── Isotope filter stagger ── */
        .isotope-item {
            opacity: 0;
            transform: translateY(15px) scale(0.95);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        /* ── Stats Counter Section ── */
        .mef-stats-section {
            position: relative;
            overflow: hidden;
        }
        .mef-stats-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, color-mix(in srgb, var(--accent) 30%, transparent) 0%, transparent 70%),
                        radial-gradient(ellipse at 80% 50%, color-mix(in srgb, var(--primary) 20%, transparent) 0%, transparent 70%);
            pointer-events: none;
        }
        .mef-stats-card {
            text-align: center;
            padding: 30px 15px;
            position: relative;
            z-index: 1;
        }
        .mef-stats-icon {
            font-size: 42px;
            margin-bottom: 8px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }
        .mef-stats-number {
            font-size: 42px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            text-shadow: 0 2px 20px rgba(0,0,0,0.3);
            letter-spacing: -1px;
        }
        .mef-stats-label {
            font-size: 14px;
            color: rgba(255,255,255,0.75);
            font-weight: 500;
            margin-top: 6px;
            letter-spacing: 0.5px;
        }

        /* ── Filter Buttons ── */
        .filter-tope-group .btn {
            border-radius: 25px !important;
            padding: 7px 20px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            border: 1.5px solid var(--border) !important;
            background: transparent !important;
            color: var(--muted) !important;
            transition: all 0.3s ease !important;
        }
        .filter-tope-group .btn:hover,
        .filter-tope-group .btn.how-active1 {
            background: linear-gradient(135deg, var(--primary), var(--accent)) !important;
            color: #fff !important;
            border-color: transparent !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px color-mix(in srgb, var(--primary) 30%, transparent) !important;
        }

        /* ── Responsive ── */
        @media (max-width: 991px) {
            .section-title h2,
            .shop-section-title h1 {
                font-size: 22px !important;
            }
            .circular-cats-wrapper {
                display: grid;
                grid-template-rows: repeat(2, auto);
                grid-template-columns: repeat(8, 80px);
                overflow-x: auto;
                justify-content: flex-start;
                gap: 14px 10px;
                padding: 10px 15px;
                scrollbar-width: none;
                -ms-overflow-style: none;
                -webkit-overflow-scrolling: touch;
            }
            .circular-cats-wrapper::-webkit-scrollbar { display: none; }
            .circular-cat-item .img-wrapper {
                width: 62px;
                height: 62px;
            }
            .circular-cat-item span { font-size: 10.5px; }
            .occasions-title { font-size: 22px; }
            .occasions-grid { gap: 12px; }
            .occasion-card-col {
                flex: 0 0 calc(50% - 6px);
                max-width: calc(50% - 6px);
            }
            #Gslider {
                margin: 10px 15px !important;
                border-radius: 14px !important;
            }
            #Gslider .carousel-inner,
            #Gslider .carousel-item,
            #Gslider .carousel-inner img {
                height: 250px !important;
            }
            #Gslider .carousel-inner .carousel-caption h1 {
                font-size: 20px !important;
            }
            #Gslider .carousel-inner .carousel-caption p {
                font-size: 11px !important;
                margin-bottom: 12px !important;
            }
            #Gslider .carousel-inner .carousel-caption .btn {
                padding: 8px 20px !important;
                font-size: 11px !important;
            }
            .product-area,
            .shop-home-list,
            .most-popular,
            .shop-blog {
                padding: 35px 0 !important;
            }
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        var $topeContainer = $('.isotope-grid');
        var $filter = $('.filter-tope-group');

        $filter.each(function () {
            $filter.on('click', 'button', function () {
                var filterValue = $(this).attr('data-filter');
                // Stagger: fade out current items
                $topeContainer.find('.isotope-item').css({
                    'opacity': '0',
                    'transform': 'translateY(15px) scale(0.95)',
                    'transition': 'opacity 0.2s ease, transform 0.2s ease'
                });
                // After brief delay, isotope filter + stagger in
                setTimeout(function() {
                    $topeContainer.isotope({filter: filterValue});
                    // Stagger in filtered items
                    setTimeout(function() {
                        $topeContainer.find('.isotope-item').each(function(i) {
                            var $el = $(this);
                            setTimeout(function() {
                                $el.css({
                                    'opacity': '1',
                                    'transform': 'translateY(0) scale(1)'
                                });
                            }, i * 60);
                        });
                    }, 150);
                }, 200);
            });
        });

        $(window).on('load', function () {
            var $grid = $topeContainer.each(function () {
                $(this).isotope({
                    itemSelector: '.isotope-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    animationEngine : 'best-available',
                    masonry: {
                        columnWidth: '.isotope-item'
                    }
                });
            });
            // Initial stagger in
            setTimeout(function() {
                $topeContainer.find('.isotope-item').each(function(i) {
                    var $el = $(this);
                    setTimeout(function() {
                        $el.css({
                            'opacity': '1',
                            'transform': 'translateY(0) scale(1)'
                        });
                    }, i * 50);
                });
            }, 300);
        });

        var isotopeButton = $('.filter-tope-group button');
        $(isotopeButton).each(function(){
            $(this).on('click', function(){
                for(var i=0; i<isotopeButton.length; i++) {
                    $(isotopeButton[i]).removeClass('how-active1');
                    $(isotopeButton[i]).css({'background':'none','color':'#333'});
                }
                $(this).addClass('how-active1');
                $(this).css({'background':'var(--primary)','color':'#fff'});
            });
        });
    </script>
@endpush
