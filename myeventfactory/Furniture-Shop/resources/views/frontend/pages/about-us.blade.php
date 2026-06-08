@extends('frontend.layouts.master')

@section('title','MyEvent || About Us')

@section('main-content')

	<!-- Breadcrumbs -->
	<div class="breadcrumbs">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="bread-inner">
						<ul class="bread-list">
							<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
							<li class="active"><a href="javascript:void(0);">About Us</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Breadcrumbs -->

	<!-- About Us -->
	<section class="about-us section" style="padding: 70px 0;">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6 col-12 mb-4">
						<div class="about-content">
							<h3 style="font-size: 28px; font-weight: 700; color: var(--foreground); margin-bottom: 20px;">Welcome To <span>MyEvent Factory</span></h3>
							<p style="color: var(--muted); font-size: 15.5px; line-height: 1.7; margin-bottom: 20px;">
                                Led by veteran event director <strong>Parag Dalal</strong>, MyEvent Factory is a leading business consultancy and premium event management agency. We craft spectacular experiences across Corporate Events, Destination Weddings, birthdays, and bespoke traditional displays.
                            </p>
                            <p style="color: var(--muted); font-size: 15.5px; line-height: 1.7; margin-bottom: 25px;">
                                With years of expertise in corporate consultancy and creative planning, we bring structural precision and unparalleled aesthetic design to every occasion. Our philosophy centers on creating seamless, stress-free celebration journeys with breathtaking details.
                            </p>
							<div class="button">
								<a href="{{route('concierge-service')}}" class="btn" style="background: var(--primary); color: #fff; border-radius: 30px; font-weight: 600; padding: 10px 25px;">Our Concierge</a>
								<a href="{{route('contact')}}" class="btn primary" style="background: var(--accent); color: #fff; border-radius: 30px; font-weight: 600; padding: 10px 25px; margin-left: 10px;">Contact Us</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-12 mb-4">
						<div class="about-img overlay" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); max-width: 500px; margin: 0 auto; position: relative;">
							<img src="/storage/photos/1/products/bridal_decor.png" alt="MyEvent Factory Event Setup" style="width: 100%; height: auto; object-fit: cover;">
						</div>
					</div>
				</div>
			</div>
	</section>
	<!-- End About Us -->

    <!-- Core Specializations -->
    <section class="specializations section" style="background: #fdfdfd; padding: 60px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h3 style="font-size: 26px; font-weight: 700; color: var(--foreground);">Our Pillars of Excellence</h3>
                    <p style="color: var(--muted); font-size: 14.5px;" class="mt-2">We deliver professional brilliance across diverse consultancy and management domains.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div style="background: var(--surface); padding: 25px; border: 1px solid var(--border); border-radius: 12px; text-align: center; height: 100%;">
                        <div style="font-size: 30px; margin-bottom: 15px;">🏢</div>
                        <h5 style="font-weight: 700; color: var(--foreground); margin-bottom: 10px;">Business Consultancy</h5>
                        <p style="color: var(--muted); font-size: 13.5px;">Strategic corporate consultation, structure design, and market integration planning.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div style="background: var(--surface); padding: 25px; border: 1px solid var(--border); border-radius: 12px; text-align: center; height: 100%;">
                        <div style="font-size: 30px; margin-bottom: 15px;">📊</div>
                        <h5 style="font-weight: 700; color: var(--foreground); margin-bottom: 10px;">Corporate Events</h5>
                        <p style="color: var(--muted); font-size: 13.5px;">Flawless executions of corporate seminars, award shows, and product launch celebrations.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div style="background: var(--surface); padding: 25px; border: 1px solid var(--border); border-radius: 12px; text-align: center; height: 100%;">
                        <div style="font-size: 30px; margin-bottom: 15px;">✈️</div>
                        <h5 style="font-weight: 700; color: var(--foreground); margin-bottom: 10px;">Destination Weddings</h5>
                        <p style="color: var(--muted); font-size: 13.5px;">Exquisite wedding layout design and logistics coordination across major luxury destinations.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div style="background: var(--surface); padding: 25px; border: 1px solid var(--border); border-radius: 12px; text-align: center; height: 100%;">
                        <div style="font-size: 30px; margin-bottom: 15px;">🎂</div>
                        <h5 style="font-weight: 700; color: var(--foreground); margin-bottom: 10px;">Birthdays & Parties</h5>
                        <p style="color: var(--muted); font-size: 13.5px;">Playful and luxury themed birthdays curated down to artists, special entries, and photography.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

	<!-- Start Shop Services Area -->
	<section class="shop-services section" style="padding: 50px 0;">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-rocket"></i>
						<h4>On-time Execution</h4>
						<p>Perfect schedules always</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-reload"></i>
						<h4>Flexible Booking</h4>
						<p>Easy cancellation options</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-lock"></i>
						<h4>100% Secure</h4>
						<p>Encrypted transaction safety</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<div class="single-service">
						<i class="ti-tag"></i>
						<h4>Premium Quality</h4>
						<p>High-end event decor details</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Shop Services Area -->

	@include('frontend.layouts.newsletter')
@endsection
