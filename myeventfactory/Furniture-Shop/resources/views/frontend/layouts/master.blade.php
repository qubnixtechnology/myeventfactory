<!DOCTYPE html>
<html lang="zxx">
<head>
	@include('frontend.layouts.head')
</head>
<body class="js">

	<!-- ══════════════════════════════════
	     FLOATING BALLOON PARTICLES
	     Subtle animated balloons in background
	     ══════════════════════════════════ -->
	<div class="mef-balloons-container" aria-hidden="true">
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
		<div class="mef-balloon"></div>
	</div>

	<!-- Preloader -->
	<div class="preloader" id="mef-preloader">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<!-- End Preloader -->

	@include('frontend.layouts.notification')
	<!-- Header -->
	@include('frontend.layouts.header')
	<!--/ End Header -->

	<!-- Page content wrapper — fades in after load -->
	<div id="mef-page-content" style="opacity:0; transition: opacity 0.5s ease;">
		@yield('main-content')
	</div>

	@include('frontend.layouts.footer')

	<!-- ══════════════════════════════════════════════════════
	     CANVAS CONFETTI — Celebration effect
	     ══════════════════════════════════════════════════════ -->
	<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
	<script>
	(function() {
		'use strict';

		/* ─── 0. CONFETTI CELEBRATION ─── */
		function fireConfetti(origin, colors) {
			confetti({
				particleCount: 80,
				spread: 70,
				origin: origin || { x: 0.5, y: 0.6 },
				colors: colors || ['#E11D48', '#7C3AED', '#F59E0B', '#EC4899', '#ffffff'],
				startVelocity: 30,
				ticks: 200,
			});
		}

		document.addEventListener('click', function(e) {
			var target = e.target.closest('[data-confetti]');
			if (!target) return;
			var rect = target.getBoundingClientRect();
			var origin = {
				x: (rect.left + rect.width / 2) / window.innerWidth,
				y: (rect.top + rect.height / 2) / window.innerHeight,
			};
			fireConfetti(origin);
			// Second burst slightly offset for more drama
			setTimeout(function() {
				confetti({
					particleCount: 30,
					spread: 100,
					origin: { x: origin.x, y: origin.y - 0.1 },
					colors: ['#F59E0B', '#E11D48', '#ffffff'],
					startVelocity: 20,
					ticks: 150,
				});
			}, 150);
		});

		/* ─── MAGIC CURSOR with sparkle trail ─── */
		if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
			var cursorDot = document.createElement('div');
			cursorDot.className = 'mef-cursor mef-cursor-dot';
			document.body.appendChild(cursorDot);

			var cursorRing = document.createElement('div');
			cursorRing.className = 'mef-cursor mef-cursor-ring';
			document.body.appendChild(cursorRing);

			var mouseX = 0, mouseY = 0;
			var ringX = 0, ringY = 0;
			var sparkleTimer = 0;

			document.addEventListener('mousemove', function(e) {
				mouseX = e.clientX;
				mouseY = e.clientY;
				cursorDot.style.left = mouseX + 'px';
				cursorDot.style.top = mouseY + 'px';
				// Sparkle trail (throttled)
				sparkleTimer++;
				if (sparkleTimer % 3 === 0) {
					var spark = document.createElement('div');
					spark.className = 'mef-cursor-sparkle';
					var size = 3 + Math.random() * 4;
					spark.style.width = size + 'px';
					spark.style.height = size + 'px';
					spark.style.left = (mouseX + (Math.random() - 0.5) * 10) + 'px';
					spark.style.top = (mouseY + (Math.random() - 0.5) * 10) + 'px';
					spark.style.background = ['#E11D48', '#7C3AED', '#F59E0B', '#EC4899'][Math.floor(Math.random() * 4)];
					document.body.appendChild(spark);
					setTimeout(function() { spark.remove(); }, 800);
				}
			}, { passive: true });

			// Smooth ring follower with lag
			function followRing() {
				ringX += (mouseX - ringX) * 0.12;
				ringY += (mouseY - ringY) * 0.12;
				cursorRing.style.left = ringX + 'px';
				cursorRing.style.top = ringY + 'px';
				requestAnimationFrame(followRing);
			}
			followRing();

			// Hover effect on interactive elements
			document.querySelectorAll('a, button, .btn, .single-product, .occasion-card').forEach(function(el) {
				el.addEventListener('mouseenter', function() {
					cursorRing.classList.add('mef-cursor-hover');
				});
				el.addEventListener('mouseleave', function() {
					cursorRing.classList.remove('mef-cursor-hover');
				});
			});
		}

		/* ─── MAGNETIC BUTTONS — CTA follows cursor ─── */
		document.querySelectorAll('.btn.ws-btn, .card-book-btn, .add-to-cart .btn, .header .single-icon, .floating-whatsapp').forEach(function(btn) {
			btn.addEventListener('mousemove', function(e) {
				var rect = btn.getBoundingClientRect();
				var x = e.clientX - rect.left - rect.width / 2;
				var y = e.clientY - rect.top - rect.height / 2;
				var strength = Math.min(rect.width, rect.height) * 0.2;
				var dist = Math.sqrt(x*x + y*y);
				if (dist > strength * 2) return;
				var moveX = (x / strength) * 5;
				var moveY = (y / strength) * 5;
				btn.style.transform = 'translate(' + moveX + 'px, ' + moveY + 'px) scale(1.04)';
			});
			btn.addEventListener('mouseleave', function() {
				btn.style.transform = '';
			});
		});

		/* ─── BLUR-UP LAZY LOAD for images ─── */
		document.querySelectorAll('img:not([data-no-blur])').forEach(function(img) {
			if (img.complete && img.naturalWidth > 0) return;
			img.classList.add('mef-blur-up');
			img.addEventListener('load', function() {
				img.classList.add('mef-loaded');
			});
			img.addEventListener('error', function() {
				img.classList.remove('mef-blur-up');
			});
			// Fallback: if image doesn't fire load within 5s, remove blur
			setTimeout(function() {
				if (img.classList.contains('mef-blur-up')) {
					img.classList.add('mef-loaded');
				}
			}, 5000);
		});

		/* ─── 1. PAGE ENTRY: fade in content after preloader + hero stagger ─── */
		window.addEventListener('load', function() {
			var preloader = document.getElementById('mef-preloader');
			var content   = document.getElementById('mef-page-content');

		setTimeout(function() {
			if (preloader) {
				preloader.style.pointerEvents = 'none';
				preloader.style.transition   = 'opacity 0.5s ease, transform 0.5s ease';
				preloader.style.opacity      = '0';
				preloader.style.transform    = 'scale(1.05)';
				setTimeout(function() {
					preloader.style.display = 'none';
				}, 500);
			}
			if (content) {
				content.style.opacity = '1';
			}
		}, 600);

			// Hero stagger entrance
			setTimeout(function() {
				document.querySelectorAll('#Gslider .carousel-item.active .mef-hero-stagger').forEach(function(el, i) {
					var delay = 700 + i * 200;
					setTimeout(function() {
						el.classList.add('mef-visible');
					}, delay);
				});
			}, 650);

			// Category circles bounce-in (sequential via wrapper)
			setTimeout(function() {
				var catWrapper = document.querySelector('.mef-cat-wrapper');
				if (catWrapper) catWrapper.classList.add('mef-visible');
			}, 1100);
		});

		// Hero stagger on carousel slide change
		$('#Gslider').on('slid.bs.carousel', function() {
			// Reset all stagger elements
			$(this).find('.mef-hero-stagger').removeClass('mef-visible').css({ opacity: '', transform: '' });
			// Re-stagger with delay
			setTimeout(function() {
				$('#Gslider .carousel-item.active .mef-hero-stagger').each(function(i) {
					var $el = $(this);
					setTimeout(function() {
						$el.addClass('mef-visible');
					}, 100 + i * 200);
				});
			}, 100);
		});

		/* ─── 2. HEADER SHRINK on scroll ─── */
		var header = document.querySelector('.header.shop');
		if (header) {
			window.addEventListener('scroll', function() {
				if (window.scrollY > 60) {
					header.classList.add('mef-header-scrolled');
				} else {
					header.classList.remove('mef-header-scrolled');
				}
			}, { passive: true });
		}

		/* ─── 3. SCROLL REVEAL using IntersectionObserver ─── */
		var revealClasses = [
			'.mef-reveal',
			'.mef-reveal-left',
			'.mef-reveal-right',
			'.mef-reveal-scale',
			'.mef-stagger-chain',
			'.mef-title-reveal',
			'.section-title',
			'.shop-section-title',
			'.single-product',
			'.single-service',
			'.shop-single-blog',
			'.single-list',
			'.single-banner',
		];

		/* Add base animation class to existing elements */
		document.querySelectorAll('.single-product').forEach(function(el, i) {
			el.classList.add('mef-reveal');
			el.style.transitionDelay = (i % 4) * 0.08 + 's';
		});
		document.querySelectorAll('.single-service').forEach(function(el, i) {
			el.classList.add('mef-reveal');
			el.style.transitionDelay = i * 0.1 + 's';
		});
		document.querySelectorAll('.shop-single-blog').forEach(function(el, i) {
			el.classList.add('mef-reveal');
			el.style.transitionDelay = i * 0.12 + 's';
		});
		document.querySelectorAll('.single-list').forEach(function(el, i) {
			el.classList.add('mef-reveal');
			el.style.transitionDelay = i * 0.1 + 's';
		});
		document.querySelectorAll('.small-banner .single-banner').forEach(function(el, i) {
			el.classList.add('mef-reveal');
			el.style.transitionDelay = i * 0.15 + 's';
		});
		document.querySelectorAll('.section-title, .shop-section-title').forEach(function(el) {
			el.classList.add('mef-reveal');
		});

		/* Start the observer */
		if ('IntersectionObserver' in window) {
			var observerConfig = {
				threshold:  0.12,
				rootMargin: '0px 0px -40px 0px'
			};

			var observer = new IntersectionObserver(function(entries) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('mef-visible');
						observer.unobserve(entry.target);
					}
				});
			}, observerConfig);

			revealClasses.forEach(function(selector) {
				document.querySelectorAll(selector).forEach(function(el) {
					observer.observe(el);
				});
			});
		} else {
			document.querySelectorAll('.mef-reveal, .mef-reveal-left, .mef-reveal-right, .mef-reveal-scale').forEach(function(el) {
				el.classList.add('mef-visible');
			});
		}

		/* ─── 4. PRODUCT BUTTON RIPPLE on click ─── */
		document.addEventListener('click', function(e) {
			var btn = e.target.closest('.btn');
			if (!btn) return;

			var ripple = document.createElement('span');
			var rect   = btn.getBoundingClientRect();
			var size   = Math.max(rect.width, rect.height);
			var x      = e.clientX - rect.left - size / 2;
			var y      = e.clientY - rect.top  - size / 2;

			ripple.style.cssText = [
				'position:absolute',
				'border-radius:50%',
				'pointer-events:none',
				'background:rgba(255,255,255,0.3)',
				'width:'  + size + 'px',
				'height:' + size + 'px',
				'left:'   + x   + 'px',
				'top:'    + y   + 'px',
				'transform:scale(0)',
				'animation:mef-ripple-anim 0.6s ease forwards',
			].join(';');

			btn.appendChild(ripple);
			setTimeout(function() { ripple.remove(); }, 700);
		});

		/* ─── 5. SMOOTH COUNTER for stats ─── */
		function animateCounter(el) {
			var target = parseInt(el.dataset.counter || el.textContent.replace(/,/g,''), 10);
			if (isNaN(target)) return;
			var duration = 1500;
			var start    = 0;
			var step     = target / (duration / 16);
			var timer    = setInterval(function() {
				start += step;
				if (start >= target) {
					start = target;
					clearInterval(timer);
					// Celebration confetti on counter completion
					if (typeof confetti === 'function') {
						var rect = el.getBoundingClientRect();
						confetti({
							particleCount: 40,
							spread: 60,
							origin: {
								x: (rect.left + rect.width / 2) / window.innerWidth,
								y: (rect.top + rect.height / 2) / window.innerHeight,
							},
							colors: ['#E11D48', '#7C3AED', '#F59E0B', '#ffffff'],
							startVelocity: 25,
							ticks: 150,
						});
					}
				}
				el.textContent = Math.floor(start).toLocaleString('en-IN');
			}, 16);
		}

		document.querySelectorAll('[data-counter]').forEach(function(el) {
			var counterObserver = new IntersectionObserver(function(entries) {
				if (entries[0].isIntersecting) {
					animateCounter(el);
					counterObserver.unobserve(el);
				}
			}, { threshold: 0.5 });
			counterObserver.observe(el);
		});

		/* ─── 6. 3D TILT on product cards, blog cards, and occasion cards ─── */
		document.querySelectorAll('.occasion-card, .single-product, .shop-single-blog').forEach(function(card) {
			card.addEventListener('mousemove', function(e) {
				var rect = card.getBoundingClientRect();
				var x    = e.clientX - rect.left;
				var y    = e.clientY - rect.top;
				var midX = rect.width  / 2;
				var midY = rect.height / 2;
				var rotX = (y - midY) / midY * -5;
				var rotY = (x - midX) / midX * 5;
				card.style.transform = 'perspective(600px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) scale(1.02)';
			});
			card.addEventListener('mouseleave', function() {
				card.style.transform = 'perspective(600px) rotateX(0) rotateY(0) scale(1)';
			});
		});

		/* ─── 7. SMOOTH NUMBER SCRUB for data-scrub elements ─── */
		document.querySelectorAll('[data-scrub]').forEach(function(el) {
			var observer = new IntersectionObserver(function(entries) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting) {
						var max = parseInt(el.dataset.scrub, 10);
						var current = 0;
						var step = max / 60;
						var timer = setInterval(function() {
							current = Math.min(current + step, max);
							el.textContent = Math.floor(current).toLocaleString('en-IN');
							if (current >= max) clearInterval(timer);
						}, 16);
						observer.unobserve(el);
					}
				});
			}, { threshold: 0.5 });
			observer.observe(el);
		});

		/* ─── 8. RELIABLE MOBILE MENU TOGGLE ─── */
		(function() {
			var menuContainer = document.querySelector('.mobile-nav');
			if (!menuContainer) return;
			// Poll until SlickNav injects its menu (or use mutation observer)
			var check = setInterval(function() {
				var btn = menuContainer.querySelector('.slicknav_btn');
				var nav = menuContainer.querySelector('.slicknav_nav');
				if (btn && nav) {
					clearInterval(check);
					btn.addEventListener('click', function(e) {
						e.preventDefault();
						e.stopPropagation();
						var isOpen = nav.style.display !== 'none';
						nav.style.display = isOpen ? 'none' : 'block';
						btn.classList.toggle('slicknav_open', !isOpen);
						btn.classList.toggle('slicknav_collapsed', isOpen);
					});
					// Also close menu on link click
					nav.querySelectorAll('a').forEach(function(link) {
						link.addEventListener('click', function() {
							nav.style.display = 'none';
							btn.classList.add('slicknav_collapsed');
							btn.classList.remove('slicknav_open');
						});
					});
				}
			}, 100);
			// Stop polling after 10s to prevent memory leak
			setTimeout(function() { clearInterval(check); }, 10000);
		})();

	})();
	</script>

	<!-- Ripple keyframe (injected dynamically) -->
	<style>
	@keyframes mef-ripple-anim {
		to { transform: scale(4); opacity: 0; }
	}
	</style>

</body>
</html>