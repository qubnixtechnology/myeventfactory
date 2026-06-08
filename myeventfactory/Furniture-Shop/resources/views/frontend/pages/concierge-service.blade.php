@extends('frontend.layouts.master')

@section('title','MyEvent || Concierge Planning Services')

@section('main-content')
<!-- Breadcrumbs -->
<div class="breadcrumbs" style="background: #fafafb; padding: 15px 0; border-bottom: 1px solid rgba(233, 30, 140, 0.05);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bread-inner">
                    <ul class="bread-list" style="display: flex; gap: 8px; font-size: 13.5px;">
                        <li><a href="{{route('home')}}" style="color: var(--muted); text-decoration: none; transition: color 0.2s;">Home</a></li>
                        <li style="color: var(--muted);"><i class="ti-arrow-right" style="font-size: 10px;"></i></li>
                        <li class="active"><a href="javascript:void(0);" style="color: var(--primary); font-weight: 600; text-decoration: none;">Concierge Service</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Stunning Hero Banner -->
<section class="concierge-hero-section" style="background: linear-gradient(135deg, #1b2030 0%, #2e354f 100%); padding: 100px 0; position: relative; overflow: hidden; color: #fff;">
    <div style="position: absolute; width: 300px; height: 300px; background: radial-gradient(circle, rgba(233,30,140,0.12) 0%, transparent 70%); top: -50px; right: -50px; border-radius: 50%; pointer-events: none;"></div>
    <div style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(33,150,243,0.1) 0%, transparent 70%); bottom: -100px; left: -100px; border-radius: 50%; pointer-events: none;"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-12 mb-4 text-left">
                <span class="mef-rotating-badge" style="background: rgba(233,30,140,0.15); color: #f48fb1; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(233,30,140,0.25);">✨ Royal Planning Directory</span>
                <h1 style="font-size: 48px; font-weight: 800; line-height: 1.2; margin-top: 15px; margin-bottom: 20px; background: linear-gradient(90deg, #ffffff, #f48fb1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Elite Event Concierge <br>& Production Services
                </h1>
                <p style="color: rgba(255,255,255,0.8); font-size: 16.5px; line-height: 1.6; max-width: 600px; margin-bottom: 30px;">
                    Experience hassle-free planning with our end-to-end concierge managers. From booking verified artists to luxury entries, catering, and sound arrangements, we cover it all.
                </p>
                <a href="#services-directory" class="btn" style="background: var(--primary); color: #fff; padding: 12px 35px; border-radius: 30px; font-weight: 600; font-size: 14.5px; box-shadow: 0 4px 15px rgba(233,30,140,0.4); text-decoration: none; display: inline-block; transition: all 0.3s;" data-confetti>Explore Directory <i class="ti-arrow-down" style="font-size: 11px; margin-left: 6px;"></i></a>
            </div>
            <div class="col-lg-4 col-12 mb-4 text-center">
                <div style="border-radius: 20px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.3); max-width: 320px; margin: 0 auto; background: rgba(255,255,255,0.05); padding: 30px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="font-size: 50px; margin-bottom: 15px;">👔</div>
                    <h3 style="font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 10px;">Dedicated Host</h3>
                    <p style="font-size: 13.5px; color: rgba(255,255,255,0.7); line-height: 1.6;">Our personal coordinators are onsite to manage vendor schedules, entries, and guest hospitality.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Directory Section -->
<section id="services-directory" class="directory-section" style="padding: 90px 0 60px; background: #fafbfc;">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span style="color: var(--primary); font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 2px;">End-To-End Execution</span>
                <h2 style="font-size: 32px; font-weight: 800; color: #1b2030; margin-top: 10px;">Select Event Concierge</h2>
                <div style="width: 50px; height: 3px; background: var(--primary); margin: 15px auto 30px; border-radius: 2px;"></div>
                
                <!-- Tab Controls -->
                <div class="nav-tabs-wrapper d-flex justify-content-center">
                    <ul class="nav nav-pills" id="conciergeTab" role="tablist" style="border: 1px solid rgba(0,0,0,0.05); padding: 6px; border-radius: 40px; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.02);">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="birthday-service-tab" data-toggle="pill" href="#birthday-services" role="tab" aria-controls="birthday-services" aria-selected="true" style="border-radius: 30px; font-weight: 700; padding: 10px 30px; transition: all 0.3s; font-size: 14.5px; letter-spacing: 0.5px;">🎂 Birthday Services</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="wedding-service-tab" data-toggle="pill" href="#wedding-services" role="tab" aria-controls="wedding-services" aria-selected="false" style="border-radius: 30px; font-weight: 700; padding: 10px 30px; transition: all 0.3s; font-size: 14.5px; letter-spacing: 0.5px;">💍 Wedding Services</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-content mt-4" id="conciergeTabContent">
            
            <!-- 1. Birthday Concierge Services -->
            <div class="tab-pane fade show active" id="birthday-services" role="tabpanel" aria-labelledby="birthday-service-tab">
                <div class="row align-items-stretch">
                    
                    <!-- Card 1 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">🎭</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Birthday Artists</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Book top-rated entertainers who keep the party alive and engaging.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Professional Magicians</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Tattoo & Face Painters</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Balloon Artists & Clowns</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Theme Mascot Bookings</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Birthday Artist Booking" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">🏎️</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Special Entries (SFX)</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Stunning entry production for the birthday boy or girl.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Thar Car Entry Setup</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Fairytale Buggi / Carriage</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Balloon & Ribbon Blasts</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Matak Pot & Machine Fog</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Birthday Special Entry Setup" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">📸</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Photography & Cinematic</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Capture clean, timeless memories of your baby or kid.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> New Born (Home service)</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Maternity (Indoor/Outdoor)</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Pre-Birthday Outdoor shoots</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Cinematic Highlight Videos</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Birthday Photography/Cinematography" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 2. Wedding Concierge Services -->
            <div class="tab-pane fade" id="wedding-services" role="tabpanel" aria-labelledby="wedding-service-tab">
                <div class="row align-items-stretch">
                    
                    <!-- Card 1 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">💄</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Wedding Styling</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Premium beauty planning for the bride, groom, and wedding party.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Professional Mehndi Artists</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Luxury Makeup Artists</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Bride & Groom Shadow assistants</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Saree Draping specialists</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Wedding Styling & Artist Booking" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">🎸</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Entertainment</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Verified performance artists, live bands, and stage setups.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Live Music Bands & Dhol groups</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Bollywood Celebrity performances</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Professional DJs & Dance Troupes</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Sangeet Choreographers</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Wedding Entertainment Booking" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4 d-flex">
                        <div class="service-category-card" style="border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; background: #fff; padding: 35px 30px; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; width: 100%;">
                            <div>
                                <div style="font-size: 36px; margin-bottom: 20px;">🍽️</div>
                                <h4 style="font-size: 19px; font-weight: 800; color: #1b2030; margin-bottom: 15px;">Gourmet & Logistics</h4>
                                <p style="color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 20px;">Complete catering, mocktail bar services, and luxury transport.</p>
                                <ul style="list-style: none; padding: 0; margin: 0; color: #444; font-size: 14.5px; line-height: 2;">
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> High-End Catering Buffets</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Professional Bartending setups</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Luxury Pick & Drop Sedans</li>
                                    <li><i class="ti-angle-right mr-2" style="color: var(--primary); font-weight: bold;"></i> Invites & Trousseau wrap design</li>
                                </ul>
                            </div>
                            <div class="mt-4">
                                <a href="#inquiry-form-section" class="btn select-service-btn" data-service="Wedding Catering & Logistics" style="background: var(--primary-alpha); color: var(--primary); font-weight: 700; border-radius: 30px; padding: 8px 20px; font-size: 13px; display: inline-block; text-decoration: none; border: 1px solid transparent; transition: all 0.3s;">Select Booking</a>
                            </div>
                        </div>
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
                        <h3 class="mt-2" style="font-size: 28px; font-weight: 800; color: #1b2030;">Book Concierge Services</h3>
                        <p style="color: var(--muted); font-size: 14.5px; margin-top: 5px;">Share your event details, and a dedicated planner will connect you shortly.</p>
                    </div>
                    
                    <form class="form-contact form" method="post" action="{{route('contact.store')}}" id="conciergeInquiryForm">
                        @csrf
                        <input type="hidden" name="subject" id="inquiry-subject" value="Concierge Service Inquiry">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1b2030; margin-bottom: 8px; display: block;">Your Name <span style="color: var(--primary);">*</span></label>
                                    <input name="name" type="text" placeholder="Enter your full name" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1b2030; margin-bottom: 8px; display: block;">Contact Number <span style="color: var(--primary);">*</span></label>
                                    <input name="phone" type="text" placeholder="Enter mobile number" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1b2030; margin-bottom: 8px; display: block;">Event Date <span style="color: var(--primary);">*</span></label>
                                    <input name="date" type="date" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1b2030; margin-bottom: 8px; display: block;">Selected Service <span style="color: var(--primary);">*</span></label>
                                    <select name="package" id="package-selector" required style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; color: #555; height: auto;">
                                        <option value="Birthday Planning Concierge">Birthday Planning Concierge</option>
                                        <option value="Wedding Planning Concierge">Wedding Planning Concierge</option>
                                        <option value="Corporate / Custom Consultation">Corporate / Custom Consultation</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group" style="margin-bottom: 22px;">
                                    <label style="font-size: 13.5px; font-weight: 700; color: #1b2030; margin-bottom: 8px; display: block;">Services Required & Special Requests</label>
                                    <textarea name="message" cols="30" rows="5" placeholder="Specify specific concierge requirements (e.g. Thar entry, Makeup artist, djs, transport services)..." style="width: 100%; padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border); font-size: 14px; outline: none; background: #fafafa; transition: all 0.3s; resize: vertical;"></textarea>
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
    .service-category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.05) !important;
        border-color: var(--primary) !important;
    }
    .select-service-btn:hover {
        background: var(--primary) !important;
        color: #fff !important;
    }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
        background-color: var(--primary) !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(233,30,140,0.2);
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
        $('.select-service-btn').on('click', function(e) {
            e.preventDefault();
            var targetService = $(this).attr('data-service');
            $('#package-selector').val(targetService);
            $('#inquiry-subject').val("Inquiry: " + targetService);
            
            $('html, body').animate({
                scrollTop: $("#inquiry-form-section").offset().top - 100
            }, 800);
        });
    });
</script>
@endpush
