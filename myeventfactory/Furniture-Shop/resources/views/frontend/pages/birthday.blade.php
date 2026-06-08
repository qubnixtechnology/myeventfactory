@extends('frontend.layouts.master')

@section('title', 'MyEvent || ' . ($page ? $page->title : 'Birthday Celebrations'))

@section('main-content')
<!-- Breadcrumbs -->
<div class="breadcrumbs" style="background: #fdfafb; padding: 15px 0; border-bottom: 1px solid rgba(212, 140, 130, 0.1);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bread-inner">
                    <ul class="bread-list" style="display: flex; gap: 8px; font-size: 13.5px;">
                        <li><a href="{{route('home')}}" style="color: var(--muted); text-decoration: none; transition: color 0.2s;">Home</a></li>
                        <li style="color: var(--muted);"><i class="ti-arrow-right" style="font-size: 10px;"></i></li>
                        <li class="active"><a href="javascript:void(0);" style="color: var(--primary); font-weight: 600; text-decoration: none;">Birthday Packages</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Stunning Hero Banner -->
<section class="birthday-hero-section" style="background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%); padding: 100px 0; position: relative; overflow: hidden; color: #fff;">
    <!-- Sparkles and Circles Backdrop -->
    <div style="position: absolute; width: 300px; height: 300px; background: radial-gradient(circle, rgba(212,140,130,0.15) 0%, transparent 70%); top: -50px; right: -50px; border-radius: 50%; pointer-events: none;"></div>
    <div style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(233,30,140,0.1) 0%, transparent 70%); bottom: -100px; left: -100px; border-radius: 50%; pointer-events: none;"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-12 mb-4 text-left">
                <span class="mef-rotating-badge" style="background: rgba(214,140,130,0.15); color: #d48c82; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(214,140,130,0.25);">✨ Celebrate in Style</span>
                <h1 style="font-size: 48px; font-weight: 800; line-height: 1.2; margin-top: 15px; margin-bottom: 20px; background: linear-gradient(90deg, #ffffff, #d48c82); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    {!! $page ? nl2br(e($page->title)) : 'Magical Birthday <br>Decorations & Planning' !!}
                </h1>
                <p style="color: rgba(255,255,255,0.8); font-size: 16.5px; line-height: 1.6; max-width: 600px; margin-bottom: 30px;">
                    {{ $page ? $page->description : 'From balloon wonderlands to customized grand stage setups, we create breathtaking birthday experiences. Choose from our curated packages below or request a custom theme design.' }}
                </p>
                <a href="#packages-section" class="btn" style="background: var(--primary); color: #fff; padding: 12px 35px; border-radius: 30px; font-weight: 600; font-size: 14.5px; box-shadow: 0 4px 15px rgba(233,30,140,0.4); text-decoration: none; display: inline-block; transition: all 0.3s;" data-confetti>View Packages <i class="ti-arrow-down" style="font-size: 11px; margin-left: 6px;"></i></a>
            </div>
            <div class="col-lg-5 col-12 mb-4 text-center">
                <div style="border: 8px solid rgba(255,255,255,0.03); border-radius: 20px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.3); max-width: 420px; margin: 0 auto; transform: perspective(1000px) rotateY(-5deg);">
                    <img src="{{ ($page && $page->hero_image) ? $page->hero_image : '/storage/photos/1/products/birthday_decor.png' }}" alt="Grand Birthday Decoration" style="width: 100%; height: auto; display: block; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Package Comparison Section -->
<section id="packages-section" class="packages-section" style="padding: 90px 0 60px; background: #fafafa;">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">Tailored For You</span>
                <h2 style="font-size: 32px; font-weight: 800; color: #1e1e2f; margin-top: 10px;">Select Your Perfect Celebration</h2>
                <div style="width: 50px; height: 3px; background: var(--primary); margin: 15px auto 20px; border-radius: 2px;"></div>
            </div>
        </div>
        <div class="row justify-content-center align-items-stretch">
            
            <!-- Standard Package Card -->
            <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                @php
                    $pkgStandard = $page->packages[0] ?? null;
                @endphp
                <div class="package-card" style="border: 1px solid rgba(0,0,0,0.06); border-radius: 20px; background: #fff; padding: 45px 35px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div>
                        <div class="text-center mb-4">
                            <span class="package-badge" style="background: #f5f5f5; color: #555; padding: 6px 18px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">{{ $pkgStandard ? $pkgStandard['subtitle'] : 'CLASSIC EXCELLENCE' }}</span>
                            <h3 class="mt-3" style="font-size: 26px; font-weight: 800; color: #1e1e2f;">{{ $pkgStandard ? $pkgStandard['title'] : 'Standard Package' }}</h3>
                            <p class="mt-2" style="color: var(--muted); font-size: 14px; line-height: 1.5;">{{ $pkgStandard ? $pkgStandard['description'] : 'Elegant decoration, perfect for intimate venue & home parties.' }}</p>
                            <div class="price-box mt-4">
                                <span style="font-size: 40px; font-weight: 800; color: var(--primary); font-family: 'Outfit';">{{ $pkgStandard ? $pkgStandard['price'] : '₹14,999' }}</span>
                                <span style="color: var(--muted); font-size: 14.5px; font-weight: 500;"> / All Inclusive</span>
                            </div>
                        </div>
                        
                        <div style="border-top: 1px dashed rgba(0,0,0,0.08); margin: 30px 0;"></div>
                        
                        <ul class="package-features" style="list-style: none; padding: 0; margin: 0;">
                            @if($pkgStandard && isset($pkgStandard['features']))
                                @foreach($pkgStandard['features'] as $feature)
                                    <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                        <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> {{ $feature }}
                                    </li>
                                @endforeach
                            @else
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Theme Balloon Decoration (Up to 150 Balloons)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Premium Curtains or Foil Backdrop (8x8 ft Setup)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> 1 Decorated Cake Table Setup
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> LED Number Lights (Matching Birthday Age)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Welcome Board at Entrance
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Standard Audio System & Mic
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    <div class="mt-5">
                        <a href="#inquiry-form-section" class="btn btn-block select-package-btn" data-package="Standard Birthday Package" style="border: 2px solid var(--primary); color: var(--primary); background: transparent; padding: 14px; border-radius: 30px; font-weight: 700; text-align: center; display: block; text-decoration: none; transition: all 0.3s; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase;">Select Standard</a>
                    </div>
                </div>
            </div>

            <!-- Luxurious Package Card -->
            <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                @php
                    $pkgLux = $page->packages[1] ?? null;
                @endphp
                <div class="package-card featured-card" style="border: 2px solid var(--primary); border-radius: 20px; background: #fff; padding: 45px 35px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; position: relative; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow: 0 15px 45px rgba(233,30,140,0.08);">
                    <div class="popular-ribbon" style="position: absolute; top: -14px; right: 25px; background: var(--primary); color: #fff; font-size: 10px; font-weight: 800; padding: 6px 18px; border-radius: 20px; letter-spacing: 1px; text-transform: uppercase; box-shadow: 0 4px 10px rgba(233,30,140,0.25);">{{ $pkgLux ? ($pkgLux['subtitle'] ? 'RECOMMENDED' : '') : 'VIP RECOMMENDATION' }}</div>
                    <div>
                        <div class="text-center mb-4">
                            <span class="package-badge" style="background: var(--primary-alpha); color: var(--primary); padding: 6px 18px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">{{ $pkgLux ? $pkgLux['subtitle'] : 'LUXURY CELEBRATION' }}</span>
                            <h3 class="mt-3" style="font-size: 26px; font-weight: 800; color: #1e1e2f;">{{ $pkgLux ? $pkgLux['title'] : 'Luxurious Package' }}</h3>
                            <p class="mt-2" style="color: var(--muted); font-size: 14px; line-height: 1.5;">{{ $pkgLux ? $pkgLux['description'] : 'Bespoke high-end theme decor for the absolute wow-factor.' }}</p>
                            <div class="price-box mt-4">
                                <span style="font-size: 40px; font-weight: 800; color: var(--primary); font-family: 'Outfit';">{{ $pkgLux ? $pkgLux['price'] : '₹39,999' }}</span>
                                <span style="color: var(--muted); font-size: 14.5px; font-weight: 500;"> / All Inclusive</span>
                            </div>
                        </div>
                        
                        <div style="border-top: 1px dashed rgba(233,30,140,0.15); margin: 30px 0;"></div>
                        
                        <ul class="package-features" style="list-style: none; padding: 0; margin: 0;">
                            @if($pkgLux && isset($pkgLux['features']))
                                @foreach($pkgLux['features'] as $feature)
                                    <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                        <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> {{ $feature }}
                                    </li>
                                @endforeach
                            @else
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> <strong>Custom Themed Backdrop</strong> (Cocomelon, Jungle, Princess, Royal Gold)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Premium Organic Balloon Arch & Garlands (Up to 500 Balloons)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Plinth Cylinders & Pedestals for Cakes and Desserts
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> 3D Cutouts, LED Marquee Numbers, and Neon Signages
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Grand Entry Fog Effect (Matak Pot/Dry Ice) & Balloon Blast
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> <strong>Professional Photographer</strong> (3-Hour digital coverage)
                                </li>
                                <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                    <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> <strong>Interactive Event Host / Emcee</strong> with Fun Games
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    <div class="mt-5">
                        <a href="#inquiry-form-section" class="btn btn-block select-package-btn" data-package="Luxurious Birthday Package" style="background: var(--primary); color: #fff; padding: 14px; border-radius: 30px; font-weight: 700; text-align: center; display: block; text-decoration: none; transition: all 0.3s; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase; box-shadow: 0 4px 15px rgba(233,30,140,0.3);" data-confetti>Select Luxurious</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Visual Gallery / Concept Cards -->
<section class="visual-concepts section" style="padding: 70px 0; background: #fff; border-top: 1px solid var(--border);">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">Inspiration Gallery</span>
                <h3 style="font-size: 26px; font-weight: 800; color: #1e1e2f; margin-top: 10px;">Our Signature Themes</h3>
            </div>
        </div>
        <div class="row">
            @if($page && isset($page->gallery) && count($page->gallery) > 0)
                @foreach($page->gallery as $item)
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="theme-display-card" style="border-radius: 16px; overflow: hidden; position: relative; box-shadow: 0 6px 20px rgba(0,0,0,0.03); height: 260px;">
                            <img src="{{$item['image']}}" alt="{{$item['title']}}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); padding: 25px 20px; color: #fff;">
                                <h4 style="font-size: 18px; font-weight: 700;">{{$item['title']}}</h4>
                                <p style="font-size: 12px; color: rgba(255,255,255,0.7); margin-top: 5px;">{{$item['subtitle']}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="theme-display-card" style="border-radius: 16px; overflow: hidden; position: relative; box-shadow: 0 6px 20px rgba(0,0,0,0.03); height: 260px;">
                        <img src="/storage/photos/1/products/birthday_decor.png" alt="Jungle Safari Theme" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); padding: 25px 20px; color: #fff;">
                            <h4 style="font-size: 18px; font-weight: 700;">Jungle Safari Theme</h4>
                            <p style="font-size: 12px; color: rgba(255,255,255,0.7); margin-top: 5px;">Perfect for 1st & 2nd Birthdays</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="theme-display-card" style="border-radius: 16px; overflow: hidden; position: relative; box-shadow: 0 6px 20px rgba(0,0,0,0.03); height: 260px;">
                        <img src="/storage/photos/1/products/cat_kids.png" alt="Magical Princess Theme" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); padding: 25px 20px; color: #fff;">
                            <h4 style="font-size: 18px; font-weight: 700;">Magical Princess Theme</h4>
                            <p style="font-size: 12px; color: rgba(255,255,255,0.7); margin-top: 5px;">Elegant pink, lilac & white setups</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="theme-display-card" style="border-radius: 16px; overflow: hidden; position: relative; box-shadow: 0 6px 20px rgba(0,0,0,0.03); height: 260px;">
                        <img src="/storage/photos/1/products/cat_anniversary.png" alt="Rose Gold / Chrome Elegance" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%); padding: 25px 20px; color: #fff;">
                            <h4 style="font-size: 18px; font-weight: 700;">Chrome & Rose Gold Elegance</h4>
                            <p style="font-size: 12px; color: rgba(255,255,255,0.7); margin-top: 5px;">High-end setups for milestone birthdays</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Interactive Testimonial Carousel -->
<section class="testimonial-section section" style="background: linear-gradient(180deg, #fafafa 0%, #fff 100%); padding: 70px 0; border-top: 1px solid var(--border);">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">Happy Families</span>
                <h3 style="font-size: 26px; font-weight: 800; color: #1e1e2f; margin-top: 10px;">Client Reviews</h3>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 col-12">
                @php
                    $test = $page->testimonials[0] ?? null;
                @endphp
                <div class="testimonial-card" style="border: 1px solid rgba(0,0,0,0.04); border-radius: 16px; background: #fff; padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.02); position: relative;">
                    <div style="font-size: 40px; color: rgba(212,140,130,0.25); position: absolute; top: 15px; left: 30px; font-family: Georgia, serif;">“</div>
                    <div style="color: #ffb300; font-size: 18px; margin-bottom: 15px;">
                        @if($test)
                            {{ str_repeat('★', $test['rating'] ?? 5) }}{{ str_repeat('☆', 5 - ($test['rating'] ?? 5)) }}
                        @else
                            ★★★★★
                        @endif
                    </div>
                    <p style="font-size: 16px; font-style: italic; color: #555; line-height: 1.7; margin-bottom: 25px;">
                        {{ $test ? $test['comment'] : '"MyEvent Factory made our daughter\'s first birthday absolutely magical. The Jungle Safari theme setup looked so clean, rich, and detailed. The host kept all kids engaged and the photography was professional. Highly recommend their Luxurious Package!"' }}
                    </p>
                    <h5 style="font-size: 15px; font-weight: 700; color: #1e1e2f;">- {{ $test ? $test['name'] : 'Ritu & Akash Sharma' }}</h5>
                    <span style="font-size: 12px; color: var(--muted);">{{ $test ? $test['location'] : 'Mumbai' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Inquiry Form Section -->
<section id="inquiry-form-section" class="inquiry-section section" style="padding: 90px 0; background: #fafafa; border-top: 1px solid var(--border);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-12">
                <div class="form-main" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 20px; background: #fff; padding: 50px 40px; box-shadow: 0 15px 40px rgba(0,0,0,0.03);">
                    <div class="title text-center mb-5">
                        <span style="color: var(--primary); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 2px;">Reserve Date</span>
                        <h3 class="mt-2" style="font-size: 28px; font-weight: 800; color: #1e1e2f;">Book Your Birthday Setup</h3>
                        <p style="color: var(--muted); font-size: 14.5px; margin-top: 5px;">Share your details, and our premium planners will contact you shortly.</p>
                    </div>
                    
                    <form class="form-contact form" method="post" action="{{route('contact.store')}}" id="birthdayInquiryForm">
                        @csrf
                        <input type="hidden" name="subject" id="inquiry-subject" value="Birthday Celebration Package Inquiry">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Your Name <span style="color: var(--primary);">*</span></label>
                                    <input name="name" type="text" placeholder="Enter your full name" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Contact Number <span style="color: var(--primary);">*</span></label>
                                    <input name="phone" type="text" placeholder="Enter mobile number" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Your Email Address <span style="color: var(--primary);">*</span></label>
                                    <input name="email" type="email" placeholder="Enter email address" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Event Date <span style="color: var(--primary);">*</span></label>
                                    <input name="date" type="date" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Selected Package <span style="color: var(--primary);">*</span></label>
                                    <select name="package" id="package-selector" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555; height: auto;">
                                        <option value="Standard Birthday Package">Standard Birthday Package (₹14,999)</option>
                                        <option value="Luxurious Birthday Package">Luxurious Birthday Package (₹39,999)</option>
                                        <option value="Custom Birthday Package">Custom themed Birthday Setup</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1e1e2f; margin-bottom: 8px; display: block;">Event Venue & Theme Requests</label>
                                    <textarea name="message" cols="30" rows="5" placeholder="Please mention event venue location, preferred colors/themes, or specific concierge requirements..." style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; resize: vertical;"></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-3">
                                <button type="submit" class="btn" style="background: var(--primary); color: #fff; padding: 14px 50px; border-radius: 30px; font-weight: 700; border: none; font-size: 15px; box-shadow: 0 4px 15px rgba(233,30,140,0.35); cursor: pointer; text-transform: uppercase; letter-spacing: 0.5px;" data-confetti>Submit Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .package-card {
        border-color: rgba(0,0,0,0.06) !important;
    }
    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05) !important;
        border-color: rgba(212,140,130,0.2) !important;
    }
    .package-card.featured-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(233,30,140,0.12) !important;
    }
    .select-package-btn:hover {
        background: var(--primary) !important;
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(233,30,140,0.25);
    }
    .theme-display-card:hover img {
        transform: scale(1.08);
    }
    .form-contact input:focus, .form-contact select:focus, .form-contact textarea:focus {
        border-color: var(--primary) !important;
        background: #fff !important;
        box-shadow: 0 2px 8px rgba(233,30,140,0.05);
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select-package-btn').on('click', function(e) {
            e.preventDefault();
            var targetPackage = $(this).attr('data-package');
            $('#package-selector').val(targetPackage);
            $('#inquiry-subject').val("Inquiry: " + targetPackage);
            
            $('html, body').animate({
                scrollTop: $("#inquiry-form-section").offset().top - 100
            }, 800);
        });
    });
</script>
@endpush
