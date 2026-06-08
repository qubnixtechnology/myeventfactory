@extends('frontend.layouts.master')

@section('title','MyEvent || Rukhwat Display Services')

@section('main-content')
<!-- Breadcrumbs -->
<div class="breadcrumbs" style="background: #fcfaf8; padding: 15px 0; border-bottom: 1px solid rgba(212, 140, 130, 0.1);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bread-inner">
                    <ul class="bread-list" style="display: flex; gap: 8px; font-size: 13.5px;">
                        <li><a href="{{route('home')}}" style="color: var(--muted); text-decoration: none; transition: color 0.2s;">Home</a></li>
                        <li style="color: var(--muted);"><i class="ti-arrow-right" style="font-size: 10px;"></i></li>
                        <li class="active"><a href="javascript:void(0);" style="color: var(--primary); font-weight: 600; text-decoration: none;">Rukhwat Display</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Stunning Hero Banner -->
<section class="rukhwat-hero-section" style="background: linear-gradient(135deg, #2b1f1a 0%, #3d2c25 100%); padding: 100px 0; position: relative; overflow: hidden; color: #fff;">
    <div style="position: absolute; width: 300px; height: 300px; background: radial-gradient(circle, rgba(212,140,130,0.12) 0%, transparent 70%); top: -50px; right: -50px; border-radius: 50%; pointer-events: none;"></div>
    <div style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(233,30,140,0.1) 0%, transparent 70%); bottom: -100px; left: -100px; border-radius: 50%; pointer-events: none;"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-12 mb-4 text-left">
                <span class="mef-rotating-badge" style="background: rgba(212,140,130,0.15); color: #d48c82; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(212,140,130,0.25);">✨ Traditional Artistry</span>
                <h1 style="font-size: 48px; font-weight: 800; line-height: 1.2; margin-top: 15px; margin-bottom: 20px; background: linear-gradient(90deg, #ffffff, #d48c82); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Traditional & Creative <br>Rukhwat Display
                </h1>
                <p style="color: rgba(255,255,255,0.8); font-size: 16.5px; line-height: 1.6; max-width: 600px; margin-bottom: 30px;">
                    Rukhwat is the artistic showcase of wedding shagun, trousseau, or baby gifts. Our specialized designers arrange handcrafted trays, clay crafts, and custom packaging.
                </p>
                <a href="#packages-section" class="btn" style="background: var(--primary); color: #fff; padding: 12px 35px; border-radius: 30px; font-weight: 600; font-size: 14.5px; box-shadow: 0 4px 15px rgba(233,30,140,0.4); text-decoration: none; display: inline-block; transition: all 0.3s;" data-confetti>View Options <i class="ti-arrow-down" style="font-size: 11px; margin-left: 6px;"></i></a>
            </div>
            <div class="col-lg-5 col-12 mb-4 text-center">
                <div style="border: 8px solid rgba(255,255,255,0.03); border-radius: 20px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.3); max-width: 420px; margin: 0 auto; transform: perspective(1000px) rotateY(-5deg);">
                    <img src="/storage/photos/1/products/bridal_decor.png" alt="Wedding Rukhwat Display" style="width: 100%; height: auto; display: block; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Package Comparison Section -->
<section id="packages-section" class="packages-section" style="padding: 90px 0 60px; background: #fafaf9;">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">Bespoke Art</span>
                <h2 style="font-size: 32px; font-weight: 800; color: #2b1f1a; margin-top: 10px;">Select Your Rukhwat Setup</h2>
                <div style="width: 50px; height: 3px; background: var(--primary); margin: 15px auto 20px; border-radius: 2px;"></div>
            </div>
        </div>
        <div class="row justify-content-center align-items-stretch">
            
            <!-- Baby Shower Rukhwat Card -->
            <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                <div class="package-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 20px; background: #fff; padding: 45px 35px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow: 0 10px 30px rgba(0,0,0,0.01);">
                    <div>
                        <div class="text-center mb-4">
                            <span class="package-badge" style="background: #fdf6e2; color: #b78a10; padding: 6px 18px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">BABY SHOWER</span>
                            <h3 class="mt-3" style="font-size: 26px; font-weight: 800; color: #2b1f1a;">Baby Shower Rukhwat</h3>
                            <p class="mt-2" style="color: var(--muted); font-size: 14px; line-height: 1.5;">Traditional miniature clay items, toys, and custom gift boxes setup.</p>
                            <div class="price-box mt-4">
                                <span style="font-size: 38px; font-weight: 800; color: var(--primary); font-family: 'Outfit';">₹14,999</span>
                                <span style="color: var(--muted); font-size: 14.5px; font-weight: 500;"> onwards</span>
                            </div>
                        </div>
                        
                        <div style="border-top: 1px dashed rgba(0,0,0,0.08); margin: 30px 0;"></div>
                        
                        <ul class="package-features" style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Decorated miniature wooden cradles & swings
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Handmade clay baby dolls, toys, and baby booties display
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Custom decorated boxes and trays for baby clothes/trousseau
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Artistically styled dry fruit and sweet platter designs
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: var(--primary); font-size: 12px; background: var(--primary-alpha); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold;"></i> Setup of Rukhwat display table with silk table covers
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mt-5">
                        <a href="#inquiry-form-section" class="btn btn-block select-package-btn" data-package="Baby Shower Rukhwat" style="border: 2px solid var(--primary); color: var(--primary); background: transparent; padding: 14px; border-radius: 30px; font-weight: 700; text-align: center; display: block; text-decoration: none; transition: all 0.3s; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase;">Select Package</a>
                    </div>
                </div>
            </div>

            <!-- Wedding Rukhwat Card -->
            <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                <div class="package-card featured-card" style="border: 2px solid var(--primary); border-radius: 20px; background: #fff; padding: 45px 35px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; position: relative; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow: 0 15px 45px rgba(233,30,140,0.08);">
                    <div class="popular-ribbon" style="position: absolute; top: -14px; right: 25px; background: var(--primary); color: #fff; font-size: 10px; font-weight: 800; padding: 6px 18px; border-radius: 20px; letter-spacing: 1px; text-transform: uppercase; box-shadow: 0 4px 10px rgba(233,30,140,0.25);">VIP ROYALE</div>
                    <div>
                        <div class="text-center mb-4">
                            <span class="package-badge" style="background: var(--primary-alpha); color: var(--primary); padding: 6px 18px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">WEDDING SELECTION</span>
                            <h3 class="mt-3" style="font-size: 26px; font-weight: 800; color: #2b1f1a;">Wedding Rukhwat</h3>
                            <p class="mt-2" style="color: var(--muted); font-size: 14px; line-height: 1.5;">Elaborate bridal trousseau display, shagun platters, and designer gift packaging.</p>
                            <div class="price-box mt-4">
                                <span style="font-size: 38px; font-weight: 800; color: var(--primary); font-family: 'Outfit';">₹24,999</span>
                                <span style="color: var(--muted); font-size: 14.5px; font-weight: 500;"> onwards</span>
                            </div>
                        </div>
                        
                        <div style="border-top: 1px dashed rgba(233,30,140,0.15); margin: 30px 0;"></div>
                        
                        <ul class="package-features" style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> <strong>Luxury Trousseau Packing</strong> (Saree rolls, designer gown hangers, jewelry boxes)
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Gold & Silver Plated display plates for Shagun
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Custom dry fruit baskets and handmade miniature sweet boxes
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Handcrafted traditional artifacts (Ganesh idols, mini temples, diyas)
                            </li>
                            <li style="margin-bottom: 14px; display: flex; align-items: flex-start; font-size: 15px; color: #333;">
                                <i class="ti-check" style="color: #fff; font-size: 10px; background: var(--primary); padding: 5px; border-radius: 50%; margin-right: 12px; margin-top: 3px; font-weight: bold; box-shadow: 0 2px 6px rgba(233,30,140,0.3);"></i> Premium lighting, floral backdrop, and table arrangements for display
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mt-5">
                        <a href="#inquiry-form-section" class="btn btn-block select-package-btn" data-package="Wedding Rukhwat" style="background: var(--primary); color: #fff; padding: 14px; border-radius: 30px; font-weight: 700; text-align: center; display: block; text-decoration: none; transition: all 0.3s; font-size: 14px; letter-spacing: 0.5px; text-transform: uppercase; box-shadow: 0 4px 15px rgba(233,30,140,0.3);" data-confetti>Select Package</a>
                    </div>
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
                        <span style="color: var(--primary); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 2px;">Inquiry</span>
                        <h3 class="mt-2" style="font-size: 28px; font-weight: 800; color: #2b1f1a;">Book Your Rukhwat Display</h3>
                        <p style="color: var(--muted); font-size: 14.5px; margin-top: 5px;">Share your details, and our premium planners will contact you shortly.</p>
                    </div>
                    
                    <form class="form-contact form" method="post" action="{{route('contact.store')}}" id="rukhwatInquiryForm">
                        @csrf
                        <input type="hidden" name="subject" id="inquiry-subject" value="Rukhwat Display Inquiry">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #2b1f1a; margin-bottom: 8px; display: block;">Your Name <span style="color: var(--primary);">*</span></label>
                                    <input name="name" type="text" placeholder="Enter your full name" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #2b1f1a; margin-bottom: 8px; display: block;">Contact Number <span style="color: var(--primary);">*</span></label>
                                    <input name="phone" type="text" placeholder="Enter mobile number" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #2b1f1a; margin-bottom: 8px; display: block;">Event Date <span style="color: var(--primary);">*</span></label>
                                    <input name="date" type="date" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #2b1f1a; margin-bottom: 8px; display: block;">Selected Service <span style="color: var(--primary);">*</span></label>
                                    <select name="package" id="package-selector" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555; height: auto;">
                                        <option value="Baby Shower Rukhwat">Baby Shower Rukhwat</option>
                                        <option value="Wedding Rukhwat">Wedding Rukhwat</option>
                                        <option value="Custom Gift Wrap / Pack Service">Custom Gift Wrapping / Packaging</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #2b1f1a; margin-bottom: 8px; display: block;">Event Venue & Special Requests</label>
                                    <textarea name="message" cols="30" rows="5" placeholder="Specify number of items to display, approximate space available, theme preferences..." style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; resize: vertical;"></textarea>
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
        border-color: rgba(0,0,0,0.05) !important;
    }
    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.04) !important;
        border-color: rgba(212,140,130,0.15) !important;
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
