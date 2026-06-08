<header class="header shop" id="main-site-header">
    <style>
        /* =============================================
           CherishX Header Styling Overrides
           ============================================= */

        .header.shop {
            background: #ffffff !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 9999;
            border-bottom: 1px solid #ebebeb;
            width: 100%;
        }

        /* Top utility strip */
        .header-top-strip {
            background-color: #f8f9fa;
            border-bottom: 1px solid #eef0f2;
            padding: 6px 0;
            font-size: 13px;
            color: #666;
            font-weight: 400;
        }
        .header-top-strip a {
            color: #555 !important;
            margin-right: 18px;
            transition: color 0.2s ease;
            text-decoration: none !important;
        }
        .header-top-strip a:hover {
            color: var(--primary) !important;
        }
        .header-top-strip .top-right-links {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Main Nav Row */
        .premium-nav-row {
            padding: 12px 0;
            display: flex;
            align-items: center;
            min-height: 70px;
        }

        /* Logo styling */
        .premium-logo-wrapper {
            background: transparent !important;
            padding: 0;
            display: inline-block;
            flex-shrink: 0;
        }
        .premium-logo-wrapper img {
            max-height: 48px !important;
            width: auto;
            display: block;
        }

        /* Pill-shaped search bar */
        .header-search-box {
            position: relative;
            max-width: 580px;
            margin: 0 auto;
            width: 100%;
        }
        .header-search-box input {
            width: 100%;
            height: 44px;
            border: 1px solid #dcdcdc !important;
            border-radius: 22px !important;
            padding: 0 50px 0 20px !important;
            font-size: 14px;
            color: #333333 !important;
            outline: none !important;
            box-shadow: none !important;
            transition: all 0.3s ease;
            background-color: #fcfcfc !important;
        }
        .header-search-box input:focus {
            border-color: var(--primary) !important;
            background-color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(233,30,140,0.1) !important;
        }
        .header-search-box button {
            position: absolute;
            right: 4px;
            top: 4px;
            height: 36px;
            width: 36px;
            background: var(--primary) !important;
            border: none !important;
            border-radius: 50% !important;
            color: white !important;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
        }
        .header-search-box button:hover {
            background: var(--primary-dark) !important;
        }

        /* Right Actions */
        .premium-right-icons {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
        }
        .premium-right-icons .sinlge-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 !important;
            padding: 0 !important;
            position: relative;
        }
        
        /* Location Pill */
        .location-pill {
            display: flex;
            align-items: center;
            background: #fff0f6;
            border: 1px solid rgba(233,30,140,0.15);
            color: var(--primary) !important;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 18px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none !important;
        }
        .location-pill:hover {
            background: var(--primary-alpha);
            transform: translateY(-1px);
        }
        .location-pill i {
            margin-right: 5px;
            font-size: 14px;
        }

        /* Action Icon Button overrides */
        .action-icon-btn {
            color: #333333 !important;
            font-size: 22px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
            padding: 6px !important;
            min-width: 36px;
            min-height: 36px;
            text-decoration: none !important;
        }
        .action-icon-btn:hover {
            color: var(--primary) !important;
        }
        .action-icon-btn .badge-count {
            position: absolute !important;
            top: -2px !important;
            right: -2px !important;
            background: var(--primary) !important;
            color: #fff !important;
            font-size: 10px !important;
            font-weight: bold !important;
            width: 17px !important;
            height: 17px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            border: 2px solid #ffffff !important;
        }

        /* Shopping Cart dropdown style compatibility */
        .sinlge-bar.shopping { position: relative; }
        .sinlge-bar.shopping:hover .shopping-item { opacity: 1; visibility: visible; top: 100%; }
        .shopping-item {
            background: #ffffff !important;
            border: 1px solid #eaeaea !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
            border-radius: 8px !important;
            top: 120%;
        }

        /* Secondary categories navigation bar */
        .header-secondary-nav {
            background-color: #ffffff;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #ebebeb;
            padding: 0;
        }
        .cherishx-menu {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 0;
            padding: 0;
            width: 100%;
        }
        .cherishx-menu > li {
            position: relative;
            padding: 0 15px;
        }
        .cherishx-menu > li > a {
            display: block;
            padding: 12px 0;
            font-size: 14px;
            font-weight: 500;
            color: #333333 !important;
            transition: color 0.2s;
            text-decoration: none !important;
            white-space: nowrap;
        }
        .cherishx-menu > li > a:hover,
        .cherishx-menu > li.active > a {
            color: #ffffff !important;
        }

        /* Multilevel Category Dropdowns */
        .cherishx-menu li .cherishx-dropdown {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: #ffffff;
            border: 1px solid #eaeaea;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            min-width: 220px;
            padding: 8px 0;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .cherishx-menu li:hover .cherishx-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }
        .cherishx-dropdown li {
            list-style: none;
            position: relative;
        }
        .cherishx-dropdown li a {
            display: block;
            padding: 8px 20px;
            color: #555555 !important;
            font-size: 13.5px;
            transition: all 0.2s;
            text-decoration: none !important;
            text-align: left;
        }
        .cherishx-dropdown li a:hover {
            background: #fff0f6;
            color: var(--primary) !important;
            padding-left: 24px;
        }

        /* Sub-subdropdowns for multi-levels */
        .cherishx-dropdown li .cherishx-sub-dropdown {
            position: absolute;
            left: 100%;
            top: 0;
            transform: translateX(10px);
            background: #ffffff;
            border: 1px solid #eaeaea;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            min-width: 200px;
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .cherishx-dropdown li:hover .cherishx-sub-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        /* Mobile Viewports styling */
        @media only screen and (max-width: 991px) {
            body { padding-top: 105px !important; }
            .header.shop { 
                position: fixed !important; 
                top: 0 !important; 
                left: 0 !important; 
                width: 100% !important; 
                z-index: 99999 !important; 
                height: auto !important;
            }
            .header-top-strip { display: none !important; }
            .header-secondary-nav { display: none !important; }
            .premium-nav-row {
                flex-wrap: wrap !important;
                padding: 10px 0 !important;
                min-height: auto !important;
            }
            .header-search-col {
                order: 3;
                width: 100% !important;
                max-width: 100% !important;
                flex: 0 0 100% !important;
                margin-top: 8px;
            }
            .header-search-box {
                max-width: 100% !important;
            }
            .header-search-box input {
                height: 38px !important;
                padding-left: 15px !important;
            }
            .header-search-box button {
                height: 32px !important;
                width: 32px !important;
                top: 3px !important;
                right: 3px !important;
            }
            .premium-right-icons {
                gap: 10px !important;
            }
            .location-pill {
                padding: 5px 10px !important;
                font-size: 11px !important;
            }
            .action-icon-btn {
                font-size: 18px !important;
                padding: 4px !important;
                min-width: 32px;
                min-height: 32px;
            }
            .mobile-hide { display: none !important; }
        }

        /* Slicknav mobile hamburger customization */
        .slicknav_menu {
            display: none;
            background: transparent;
        }
        @media only screen and (max-width: 991px) {
            .slicknav_menu { display: block; }
        }
        .slicknav_btn {
            background: #fff0f6 !important;
            border: 1px solid rgba(233,30,140,0.15) !important;
            margin: 0 0 0 8px !important;
            min-height: 36px;
            min-width: 40px;
        }
        .slicknav_menu .slicknav_icon-bar {
            background-color: var(--primary) !important;
        }
        .slicknav_nav {
            top: 105px !important;
            background: #ffffff !important;
            border-top: 2px solid var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .slicknav_nav li a, .slicknav_nav .slicknav_row {
            color: #333333 !important;
            border-bottom: 1px solid #f5f5f5;
        }
        .slicknav_nav li a:hover, .slicknav_nav .slicknav_row:hover {
            color: var(--primary) !important;
            background: #fff0f6 !important;
        }
    </style>

    <!-- 1. Header Top Utility Bar -->
    <div class="header-top-strip">
        <div class="container-fluid" style="padding: 0 4%;">
            <div class="row align-items-center">
                <div class="col-6">
                    @auth
                        <span>Hi, <strong>{{Auth::user()->name}}</strong></span>
                        <a href="{{route('user')}}" class="ml-2">My Account</a>
                    @else
                        <span>Hi, Guest</span>
                        <a href="{{route('login.form')}}" class="ml-2">Login / Register</a>
                    @endauth
                    <a href="{{route('order.track')}}">Track Order</a>
                    <a href="{{route('contact')}}">Help Center</a>
                </div>
                <div class="col-6 text-right">
                    <span class="top-right-links">
                        <span><i class="fa fa-phone"></i> Call us: +91 98201 31332</span>
                        <a href="https://api.whatsapp.com/send?phone=919820131332" target="_blank"><i class="fa fa-whatsapp text-success"></i> Chat Support</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Main Logo & Actions Bar -->
    <div class="container-fluid" style="padding: 0 4%;">
        <div class="row align-items-center premium-nav-row">
            
            <!-- Logo -->
            <div class="col-lg-2 col-md-3 col-5 d-flex align-items-center">
                <div class="premium-logo-wrapper">
                    @php 
                        $settings=DB::table('settings')->first(); 
                        $logo = ($settings && $settings->logo) ? $settings->logo : asset('frontend/img/logo.png');
                    @endphp                    
                    <a href="{{route('home')}}"><img src="{{$logo}}" alt="logo"></a>
                </div>
                <!-- slicknav mobile injection target -->
                <div class="mobile-nav" style="margin-left: 8px;"></div>
            </div>
            
            <!-- Pill Search Box -->
            <div class="col-lg-7 col-md-6 col-12 header-search-col">
                <div class="header-search-box">
                    <form class="search-form" method="POST" action="{{route('product.search')}}">
                        @csrf
                        <input type="text" placeholder="Search for balloon decorations, candlelight dinners, surprises..." name="search" required autocomplete="off">
                        <button type="submit" value="search"><i class="ti-search"></i></button>
                    </form>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="col-lg-3 col-md-3 col-7">
                <div class="premium-right-icons">
                    
                    <!-- Location Selector -->
                    <a href="javascript:void(0);" class="location-pill">
                        <i class="ti-location-pin"></i> Delhi-NCR
                    </a>

                    <!-- Wishlist -->
                    <div class="sinlge-bar shopping">
                        <a href="{{route('wishlist')}}" class="action-icon-btn" title="Wishlist">
                            <i class="ti-heart"></i>
                            <span class="badge-count">{{Helper::wishlistCount()}}</span>
                        </a>
                        @auth
                            <div class="shopping-item">
                                <div class="dropdown-cart-header">
                                    <span>{{count(Helper::getAllProductFromWishlist())}} Items</span>
                                    <a href="{{route('wishlist')}}">View Wishlist</a>
                                </div>
                                <ul class="shopping-list">
                                    @foreach(Helper::getAllProductFromWishlist() as $data)
                                        @php
                                            $photo=explode(',',$data->product['photo']);
                                        @endphp
                                        <li>
                                            <a href="{{route('wishlist-delete',$data->id)}}" class="remove" title="Remove this item"><i class="fa fa-remove"></i></a>
                                            <a class="cart-img" href="#"><img src="{{$photo[0]}}" alt="{{$photo[0]}}"></a>
                                            <h4><a href="{{route('product-detail',$data->product['slug'])}}" target="_blank">{{$data->product['title']}}</a></h4>
                                            <p class="quantity">{{$data->quantity}} x - <span class="amount">₹{{number_format($data->price,2)}}</span></p>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="bottom">
                                    <div class="total">
                                        <span>Total</span>
                                        <span class="total-amount">₹{{number_format(Helper::totalWishlistPrice(),2)}}</span>
                                    </div>
                                    <a href="{{route('cart')}}" class="btn animate">Cart</a>
                                </div>
                            </div>
                        @endauth
                    </div>

                    <!-- Cart -->
                    <div class="sinlge-bar shopping">
                        <a href="{{route('cart')}}" class="action-icon-btn" title="Shopping Cart">
                            <i class="ti-bag"></i>
                            <span class="badge-count">{{Helper::cartCount()}}</span>
                        </a>
                        @auth
                            <div class="shopping-item">
                                <div class="dropdown-cart-header">
                                    <span>{{count(Helper::getAllProductFromCart())}} Items</span>
                                    <a href="{{route('cart')}}">View Cart</a>
                                </div>
                                <ul class="shopping-list">
                                    @foreach(Helper::getAllProductFromCart() as $data)
                                        @php
                                            $photo=explode(',',$data->product['photo']);
                                        @endphp
                                        <li>
                                            <a href="{{route('cart-delete',$data->id)}}" class="remove" title="Remove this item"><i class="fa fa-remove"></i></a>
                                            <a class="cart-img" href="#"><img src="{{$photo[0]}}" alt="{{$photo[0]}}"></a>
                                            <h4><a href="{{route('product-detail',$data->product['slug'])}}" target="_blank">{{$data->product['title']}}</a></h4>
                                            <p class="quantity">{{$data->quantity}} x - <span class="amount">₹{{number_format($data->price,2)}}</span></p>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="bottom">
                                    <div class="total">
                                        <span>Total</span>
                                        <span class="total-amount">₹{{number_format(Helper::totalCartPrice(),2)}}</span>
                                    </div>
                                    <a href="{{route('checkout')}}" class="btn animate">Checkout</a>
                                </div>
                            </div>
                        @endauth
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- 3. Secondary Nav Bar (Categories Dropdowns) -->
    <div class="header-secondary-nav">
        <div class="container-fluid" style="padding: 0 4%;">
            <div class="row">
                <div class="col-12">
                    <ul class="cherishx-menu menu nav main-menu">
                        <li class="{{Request::path()=='/' || Request::path()=='home' ? 'active' : ''}}">
                            <a href="{{route('home')}}">Home</a>
                        </li>
                        <li class="{{Request::path()=='birthday' ? 'active' : ''}}">
                            <a href="{{route('birthday')}}">Birthday</a>
                        </li>
                        <li class="{{Request::path()=='baby-shower' ? 'active' : ''}}">
                            <a href="{{route('baby-shower')}}">Baby Shower</a>
                        </li>
                        <li class="{{Request::path()=='naming-ceremony' ? 'active' : ''}}">
                            <a href="{{route('naming-ceremony')}}">Naming Ceremony</a>
                        </li>
                        <li class="{{Request::path()=='rukhwat' ? 'active' : ''}}">
                            <a href="{{route('rukhwat')}}">Rukhwat</a>
                        </li>
                        <li class="{{Request::path()=='concierge-service' ? 'active' : ''}}">
                            <a href="{{route('concierge-service')}}">Concierge Service</a>
                        </li>
                        <li class="{{Request::path()=='about-us' ? 'active' : ''}}">
                            <a href="{{route('about-us')}}">About Us</a>
                        </li>
                        <li class="{{Request::path()=='contact' ? 'active' : ''}}">
                            <a href="{{route('contact')}}">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>