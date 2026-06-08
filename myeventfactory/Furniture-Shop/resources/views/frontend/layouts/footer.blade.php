@php
	$settings = DB::table('settings')->first();
	$phone = '+91 98201 31332';
	$email = 'parag@myeventfactory.in';
	$address = 'Mumbai / Delhi-NCR, India';
	$short_des = 'MyEvent Factory by Parag Dalal is India\'s premium event management and business consultancy firm. We plan grand Corporate Events, Destination Weddings, birthdays, and specialize in custom Rukhwat & Concierge services.';
	$logo = ($settings && $settings->logo) ? $settings->logo : asset('frontend/img/logo.png');
@endphp

<!-- Start Footer Area -->
<footer class="footer">
	<style>
		/* ============================================================
		   CherishX Premium Light Theme Footer Style Overrides
		   ============================================================ */
		.footer {
			background: #ffffff !important;
			color: #555555 !important;
			border-top: 1px solid #ebebeb !important;
			padding-top: 0 !important;
		}
		.footer-top.section {
			background: #ffffff !important;
			padding: 60px 0 40px 0 !important;
		}
		.single-footer {
			margin-bottom: 30px;
		}
		.single-footer h4 {
			color: #212121 !important;
			font-weight: 700 !important;
			font-size: 15px !important;
			margin-bottom: 25px !important;
			text-transform: none !important;
			position: relative;
			letter-spacing: 0.3px;
		}
		.single-footer h4::after {
			content: "";
			position: absolute;
			left: 0;
			bottom: -8px;
			width: 25px;
			height: 2px;
			background: var(--primary);
		}
		.single-footer ul li {
			margin-bottom: 12px !important;
		}
		.single-footer ul li a {
			color: #666666 !important;
			font-size: 13.5px !important;
			transition: all 0.2s ease !important;
			text-decoration: none !important;
		}
		.single-footer ul li a:hover {
			color: var(--primary) !important;
			padding-left: 4px !important;
		}
		.single-footer.about .logo img {
			max-height: 46px !important;
			margin-bottom: 20px;
			width: auto;
			display: block;
		}
		.single-footer .text {
			color: #666666 !important;
			line-height: 1.6 !important;
			margin-bottom: 20px !important;
			font-size: 13.5px;
		}
		.single-footer .call {
			color: #212121 !important;
			font-size: 13.5px !important;
			font-weight: 500 !important;
		}
		.single-footer .call span a {
			color: var(--primary) !important;
			font-size: 18px !important;
			font-weight: 700 !important;
			display: block;
			margin-top: 5px;
		}
		.single-footer.social .contact ul li {
			color: #666666 !important;
			font-size: 13.5px !important;
			line-height: 1.6 !important;
			margin-bottom: 12px !important;
			background: transparent !important;
			padding-left: 0 !important;
		}
		.single-footer.social .contact ul li i {
			color: var(--primary);
			margin-right: 8px;
			width: 14px;
			text-align: center;
		}
		.copyright {
			background: #f8f9fa !important;
			border-top: 1px solid #ebebeb !important;
			padding: 24px 0 !important;
		}
		.copyright .inner .left p {
			color: #777777 !important;
			font-size: 13px !important;
			margin: 0;
		}
		.copyright .inner .left p a {
			color: var(--primary) !important;
			font-weight: 600 !important;
			text-decoration: none;
		}
		.copyright .inner .right img {
			max-height: 25px;
			width: auto;
		}

		/* WhatsApp Floating Widget */
		.floating-whatsapp-widget {
			position: fixed;
			bottom: 30px;
			right: 30px;
			z-index: 999999;
			background: #25d366;
			color: #ffffff !important;
			width: 56px;
			height: 56px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
			transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
			cursor: pointer;
		}
		.floating-whatsapp-widget:hover {
			transform: scale(1.1) rotate(8deg);
			background: #20ba5a;
			box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
		}
		.floating-whatsapp-widget i {
			font-size: 30px;
		}

		@media only screen and (max-width: 991px) {
			.footer-top.section {
				padding: 40px 0 20px 0 !important;
			}
			.copyright .inner .left, .copyright .inner .right {
				text-align: center !important;
				margin-bottom: 10px;
			}
			.floating-whatsapp-widget {
				bottom: 20px;
				right: 20px;
				width: 50px;
				height: 50px;
			}
			.floating-whatsapp-widget i {
				font-size: 26px;
			}
		}
	</style>

	<!-- Footer Top -->
	<div class="footer-top section">
		<div class="container">
			<div class="row">
				<div class="col-lg-5 col-md-6 col-12">
					<!-- About Widget -->
					<div class="single-footer about">
						<div class="logo">
							<a href="{{route('home')}}"><img src="{{$logo}}" alt="logo"></a>
						</div>
						<p class="text">{{$short_des}}</p>
						<p class="call">Got Questions? Call us 24/7<span><a href="tel:{{$phone}}">{{$phone}}</a></span></p>
					</div>
				</div>
				<div class="col-lg-2 col-md-6 col-12">
					<!-- Links Widget -->
					<div class="single-footer links">
						<h4>Information</h4>
						<ul>
							<li><a href="{{route('about-us')}}">About Us</a></li>
							<li><a href="{{route('contact')}}">Contact Us</a></li>
							<li><a href="#">Terms & Conditions</a></li>
							<li><a href="#">Privacy Policy</a></li>
							<li><a href="#">FAQs & Help</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-2 col-md-6 col-12">
					<!-- Customer Service Widget -->
					<div class="single-footer links">
						<h4>Customer Service</h4>
						<ul>
							<li><a href="#">Payment Methods</a></li>
							<li><a href="#">Cancellation & Refund</a></li>
							<li><a href="#">Rescheduling Policy</a></li>
							<li><a href="#">Shipping & Delivery</a></li>
							<li><a href="{{route('order.track')}}">Track Booking</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-12">
					<!-- Contact/Social Widget -->
					<div class="single-footer social">
						<h4>Get In Touch</h4>
						<div class="contact">
							<ul>
								<li><i class="fa fa-map-marker"></i> {{$address}}</li>
								<li><i class="fa fa-envelope"></i> {{$email}}</li>
								<li><i class="fa fa-phone"></i> {{$phone}}</li>
							</ul>
						</div>
						<div class="sharethis-inline-follow-buttons" style="margin-top: 15px;"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Footer Top -->
	
	<!-- Copyright -->
	<div class="copyright">
		<div class="container">
			<div class="inner">
				<div class="row align-items-center">
					<div class="col-lg-6 col-12">
						<div class="left text-left">
							<p>Copyright © {{date('Y')}} <a href="{{route('home')}}" target="_blank">MyEvent Factory</a> - All Rights Reserved. | Developed by <a href="https://qubnixtechnology.com/" target="_blank">Qubnix</a></p>
						</div>
					</div>
					<div class="col-lg-6 col-12">
						<div class="right text-lg-right text-center">
							<img src="{{asset('backend/img/payments.png')}}" alt="payments">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- /End Footer Area -->

<!-- WhatsApp Floating Button -->
@php
	$clean_phone = preg_replace('/[^0-9]/', '', $phone);
	if (substr($clean_phone, 0, 2) !== '91' && strlen($clean_phone) == 10) {
		$clean_phone = '91' . $clean_phone;
	}
@endphp
<a href="https://api.whatsapp.com/send?phone={{$clean_phone}}&text=Hi%20Team%2C%20I%20need%20some%20assistance%20with%20bookings..." class="floating-whatsapp-widget" target="_blank" title="Chat with us on WhatsApp">
	<i class="fa fa-whatsapp"></i>
</a>

<!-- Jquery -->
<script src="{{asset('frontend/js/jquery.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery-migrate-3.0.0.js')}}"></script>
<script src="{{asset('frontend/js/jquery-ui.min.js')}}"></script>
<!-- Popper JS -->
<script src="{{asset('frontend/js/popper.min.js')}}"></script>
<!-- Bootstrap JS -->
<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
<!-- Color JS -->
<script src="{{asset('frontend/js/colors.js')}}"></script>
<!-- Slicknav JS -->
<script src="{{asset('frontend/js/slicknav.min.js')}}"></script>
<!-- Owl Carousel JS -->
<script src="{{asset('frontend/js/owl-carousel.js')}}"></script>
<!-- Magnific Popup JS -->
<script src="{{asset('frontend/js/magnific-popup.js')}}"></script>
<!-- Waypoints JS -->
<script src="{{asset('frontend/js/waypoints.min.js')}}"></script>
<!-- Nice Select JS -->
<script src="{{asset('frontend/js/nicesellect.js')}}"></script>
<!-- Flex Slider JS -->
<script src="{{asset('frontend/js/flex-slider.js')}}"></script>
<!-- ScrollUp JS -->
<script src="{{asset('frontend/js/scrollup.js')}}"></script>
<!-- Onepage Nav JS -->
<script src="{{asset('frontend/js/onepage-nav.min.js')}}"></script>
{{-- Isotope --}}
<script src="{{asset('frontend/js/isotope/isotope.pkgd.min.js')}}"></script>
<!-- Easing JS -->
<script src="{{asset('frontend/js/easing.js')}}"></script>

<!-- Active JS -->
<script src="{{asset('frontend/js/active.js')}}"></script>

@stack('scripts')
<script>
	setTimeout(function(){
	  $('.alert').slideUp();
	},5000);
	$(function() {
		// Multi Level dropdowns
		$("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
			event.preventDefault();
			event.stopPropagation();
			$(this).siblings().toggleClass("show");
			if (!$(this).next().hasClass('show')) {
				$(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
			}
			$(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
				$('.dropdown-submenu .show').removeClass("show");
			});
		});
	});
</script>