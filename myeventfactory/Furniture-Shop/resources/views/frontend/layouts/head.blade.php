<!-- Essential Mobile Viewport (CRITICAL - prevents tiny rendering on mobile) -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Meta Tag -->
@yield('meta')
<!-- Title Tag  -->
<title>@yield('title')</title>
<!-- Favicon -->
<link rel="icon" type="image/png" href="images/favicon.png">

@php
    /* ============================================================
     THEME SYSTEM — Safe fallback-first loading.
        Works EVEN if the migration hasn't been run yet.
        Default = Rose Crimson (#E11D48) with Inter font.
       ============================================================ */

    // Hardcoded defaults (Rose Noir — premium celebration theme)
    $__primary = '#E11D48';
    $__accent  = '#7C3AED';
    $__font    = 'Inter';

    try {
        $__settings = \App\Models\Settings::first();
        if ($__settings) {
            // Only override if the new columns exist and have values
            if (!empty($__settings->primary_color)) $__primary = $__settings->primary_color;
            if (!empty($__settings->accent_color))  $__accent  = $__settings->accent_color;
            if (!empty($__settings->font_family))   $__font    = $__settings->font_family;
        }
    } catch (\Exception $e) {
        // Silent fallback
    }

    $__fonts_map = [
        'Inter'            => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
        'Poppins'          => 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap',
        'Outfit'           => 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap',
        'Nunito'           => 'https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800&display=swap',
        'Playfair Display' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap',
        'Roboto'           => 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
        'Montserrat'       => 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap',
    ];
    $__font_url = $__fonts_map[$__font] ?? $__fonts_map['Inter'];
@endphp

<!-- Web Font — Dynamic based on active theme -->
<link href="{{ $__font_url }}" rel="stylesheet">

<style>
    :root {
        --primary:        {{ $__primary }};
        --accent:         {{ $__accent }};
        --font-family:    '{{ $__font }}', sans-serif;

        --primary-dark:   #BE123C;
        --primary-light:  #FCE7F3;
        --primary-alpha:  rgba(225, 29, 72, 0.08);

        --accent-dark:    #6D28D9;
        --accent-light:   #EDE9FE;
        --accent-alpha:   rgba(124, 58, 237, 0.08);

        --gold:           #F59E0B;
        --gold-light:     #FEF3C7;

        --foreground:     #18181B;
        --muted:          #71717A;
        --border:         #E4E4E7;
        --background:     #FAFAFA;
        --surface:        #FFFFFF;

        --btn-text:       #ffffff;
    }

    /* Global UI Overrides */
    body {
        background-color: var(--background) !important;
        color: var(--foreground) !important;
        font-family: var(--font-family) !important;
    }

    ::selection {
        background: var(--primary);
        color: white;
    }

    /* Clean Light Inputs */
    input, select, textarea {
        background-color: #ffffff !important;
        color: #333333 !important;
        border: 1px solid #e0e0e0 !important;
    }

    /* Clean Cards Overrides */
    .single-product {
        border: 1px solid #ebebeb !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        background: #ffffff !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
        transition: all 0.3s ease !important;
    }
    .single-product:hover {
        transform: translateY(-5px) !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }

    .single-product .product-img {
        border-radius: 12px 12px 0 0 !important;
        overflow: hidden !important;
    }

    .single-product .product-content {
        padding: 15px !important;
        background: #ffffff !important;
        text-align: left !important;
    }

    .single-product .product-content h3 a {
        color: #212121 !important;
        font-weight: 600 !important;
        font-size: 15px !important;
        line-height: 1.4 !important;
    }

    .single-product .product-content h3 a:hover {
        color: var(--primary) !important;
    }

    .single-product .product-price span {
        color: var(--primary) !important;
        font-weight: 700 !important;
        font-size: 16px !important;
    }

    .single-product .product-price del {
        color: #888 !important;
        font-size: 13px !important;
        margin-left: 6px !important;
    }

    /* WhatsApp Floating Button */
    .floating-whatsapp {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 9999;
        width: 60px;
        height: 60px;
        background: #25d366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        transition: all 0.3s ease;
        text-decoration: none !important;
    }
    .floating-whatsapp:hover {
        transform: scale(1.1) rotate(10deg);
        box-shadow: 0 6px 16px rgba(0,0,0,0.3);
    }
    .floating-whatsapp i {
        color: white;
        font-size: 32px;
    }

    /* ════════════════════════════════════════════════
       BLUR-UP LAZY LOAD — Smooth image reveal
       ════════════════════════════════════════════════ */
    .mef-blur-up {
        filter: blur(20px);
        transform: scale(1.05);
        transition: filter 0.5s ease, transform 0.5s ease;
    }
    .mef-blur-up.mef-loaded {
        filter: blur(0);
        transform: scale(1);
    }

    /* ════════════════════════════════════════════════
       MAGIC CURSOR — Sparkle trail
       ════════════════════════════════════════════════ */
    .mef-cursor {
        display: none;
    }
    @media (hover: hover) and (pointer: fine) {
        .mef-cursor {
            display: block;
            position: fixed;
            pointer-events: none;
            z-index: 999999;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.2s ease, height 0.2s ease, background 0.2s ease, opacity 0.2s ease;
            will-change: transform, width, height;
        }
        .mef-cursor-dot {
            width: 8px;
            height: 8px;
            background: var(--primary);
            opacity: 0.4;
            mix-blend-mode: normal;
        }
        .mef-cursor-ring {
            width: 32px;
            height: 32px;
            border: 1.5px solid var(--primary);
            opacity: 0.25;
            transition: width 0.3s ease, height 0.3s ease, border-color 0.3s ease, opacity 0.3s ease;
        }
        .mef-cursor-ring.mef-cursor-hover {
            width: 60px;
            height: 60px;
            border-color: var(--accent);
            opacity: 0.4;
            background: color-mix(in srgb, var(--primary) 8%, transparent);
        }
        /* Sparkle trail */
        .mef-cursor-sparkle {
            position: fixed;
            pointer-events: none;
            z-index: 999998;
            border-radius: 50%;
            background: var(--primary);
            opacity: 0;
            animation: mef-cursor-sparkle-anim 0.8s ease forwards;
        }
        @keyframes mef-cursor-sparkle-anim {
            0%   { transform: scale(1); opacity: 0.6; }
            100% { transform: scale(0); opacity: 0; }
        }
        /* Hide default cursor on interactive elements for extra magic */
        a, button, .btn, .single-product, .occasion-card {
            cursor: none;
        }
    }
</style>

<!-- StyleSheet -->
<link rel="manifest" href="/manifest.json">
<!-- Bootstrap -->
<link rel="stylesheet" href="{{asset('frontend/css/bootstrap.css')}}">
<!-- Magnific Popup -->
<link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.min.css')}}">
<!-- Font Awesome -->
<link rel="stylesheet" href="{{asset('frontend/css/font-awesome.css')}}">
<!-- Fancybox -->
<link rel="stylesheet" href="{{asset('frontend/css/jquery.fancybox.min.css')}}">
<!-- Themify Icons -->
<link rel="stylesheet" href="{{asset('frontend/css/themify-icons.css')}}">
<!-- Nice Select CSS -->
<link rel="stylesheet" href="{{asset('frontend/css/niceselect.css')}}">
<!-- Animate CSS -->
<link rel="stylesheet" href="{{asset('frontend/css/animate.css')}}">
<!-- Flex Slider CSS -->
<link rel="stylesheet" href="{{asset('frontend/css/flex-slider.min.css')}}">
<!-- Owl Carousel -->
<link rel="stylesheet" href="{{asset('frontend/css/owl-carousel.css')}}">
<!-- Slicknav -->
<link rel="stylesheet" href="{{asset('frontend/css/slicknav.min.css')}}">
<!-- Jquery Ui -->
<link rel="stylesheet" href="{{asset('frontend/css/jquery-ui.css')}}">

<!-- shop StyleSheet -->
<link rel="stylesheet" href="{{asset('frontend/css/reset.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/style.css')}}?v={{time()}}">
<link rel="stylesheet" href="{{asset('frontend/css/responsive.css')}}?v={{time()}}">
<!-- MEF Premium Animation Theme -->
<link rel="stylesheet" href="{{asset('frontend/css/mef-animations.css')}}?v={{time()}}">

<style>
    /* Multilevel dropdown */
    .dropdown-submenu {
    position: relative;
    }

    .dropdown-submenu>a:after {
    content: "\f0da";
    float: right;
    border: none;
    font-family: 'FontAwesome';
    }

    .dropdown-submenu>.dropdown-menu {
    top: 0;
    left: 100%;
    margin-top: 0px;
    margin-left: 0px;
    }

</style>
@stack('styles')
