<!DOCTYPE html>
<html lang="en-US">

	<!-- Mirrored from steelblue-pony-610869.hostingersite.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 24 Feb 2026 05:29:18 GMT -->
	<!-- Added by HTTrack -->
	<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<!-- Header start -->
	@include('layout.header')

</head>
			
	<body
		class="home wp-singular page-template page-template-elementor_canvas page page-id-12 wp-embed-responsive wp-theme-twentytwentyfive elementor-default elementor-template-canvas elementor-kit-6 elementor-page elementor-page-12">
		<div data-elementor-type="wp-page" data-elementor-id="12" class="elementor elementor-12">


 <!-- content start -->

 @yield('content')

		<!-- footer start -->
		 @include('layout.footer')
		 <!-- footer end -->
		</div>


@yield('script')

		<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/twentytwentyfive/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>

		<div class="progress-wrap btn-right-side">
			<svg class="progress-circle" width="100%" height="100%" viewBox="-1 -1 102 102">
				<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
			</svg>
		</div>


		<script type="text/javascript">
			var offset = 50;
			var duration = 500;

			jQuery(window).on('load', function () {
				jQuery(window).on('scroll', function () {
					if (jQuery(this).scrollTop() > offset) {
						jQuery('.progress-wrap').addClass('active-progress');
					} else {
						jQuery('.progress-wrap').removeClass('active-progress');
					}
				});

				jQuery('.progress-wrap').on('click', function (e) {
					e.preventDefault();
					jQuery('html, body').animate({ scrollTop: 0 }, duration);
					return false;
				})
			})
		</script>

		<script>
			const lazyloadRunObserver = () => {
				const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
				const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							let lazyloadBackground = entry.target;
							if (lazyloadBackground) {
								lazyloadBackground.classList.add('e-lazyloaded');
							}
							lazyloadBackgroundObserver.unobserve(entry.target);
						}
					});
				}, { rootMargin: '200px 0px 200px 0px' });
				lazyloadBackgrounds.forEach((lazyloadBackground) => {
					lazyloadBackgroundObserver.observe(lazyloadBackground);
				});
			};
			const events = [
				'DOMContentLoaded',
				'elementor/lazyload/observe',
			];
			events.forEach((event) => {
				document.addEventListener(event, lazyloadRunObserver);
			});
		</script>

	<style>
			form.fluent_form_3 .ff-btn-submit:not(.ff_btn_no_style) {
				background-color: var(--fluentform-primary);
				color: #ffffff;
			}

		</style>
		<link rel='stylesheet' id='flatpickr-css'
			href="{{ asset('assets/wp-content/plugins/elementor/assets/lib/flatpickr/flatpickr.min4e7f.html?ver=4.6.13') }}" media='all' />


	<!-- Fluent Form CSS -->
{{-- <link rel="stylesheet" id="fluent-form-styles-css"
      href="{{ asset('assets/wp-content/plugins/fluentform/assets/css/fluent-forms-public0bf5.css') }}" media="all" /> --}}

<script>
    var fluentformElementor = {
        adminUrl: "{{ url('wp-admin/admin.php') }}"
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/fluentform/assets/js/fluent-forms-elementor-widget0bf5.js') }}"></script>

<!-- Skip Link Script -->
<script>
(function () {
    var skipLinkTarget = document.querySelector('main'),
        sibling,
        skipLinkTargetID,
        skipLink;

    if (!skipLinkTarget) return;

    sibling = document.querySelector('.wp-site-blocks');
    if (!sibling) return;

    skipLinkTargetID = skipLinkTarget.id;
    if (!skipLinkTargetID) {
        skipLinkTargetID = 'wp--skip-link--target';
        skipLinkTarget.id = skipLinkTargetID;
    }

    skipLink = document.createElement('a');
    skipLink.classList.add('skip-link', 'screen-reader-text');
    skipLink.id = 'wp-skip-link';
    skipLink.href = '#' + skipLinkTargetID;
    skipLink.innerText = 'Skip to content';

    sibling.parentElement.insertBefore(skipLink, sibling);
})();
</script>

<!-- Smooth Back To Top -->
<script src="{{ asset('assets/wp-content/plugins/smooth-back-to-top-button/assets/js/smooth-back-to-top-button62ea.js') }}"></script>

<!-- Hostinger Reach -->
<script>
    var hostinger_reach_subscription_block_data = {
        endpoint: "{{ url('wp-json/hostinger-reach/v1/contact') }}",
        nonce: "176e1cb01e",
        translations: {
            thanks: "Thanks for subscribing.",
            error: "Something went wrong. Please try again."
        }
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/hostinger-reach/frontend/dist/blocks/subscription-view234b.js') }}"></script>

<!-- Royal Elementor Addons -->
<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/lib/particles/particles7c45.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/lib/jarallax/jarallax.minf184.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/lib/parallax/parallax.min5152.js') }}"></script>

<!-- ElementsKit -->
<script src="{{ asset('assets/wp-content/plugins/elementskit-lite/libs/framework/assets/js/frontend-script3621.js') }}"></script>

<script>
    var elementskit = {
        resturl: "{{ url('wp-json/elementskit/v1/') }}"
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/elementskit-lite/widgets/init/assets/js/widget-scripts3621.js') }}"></script>

<!-- Elementor -->
<script src="{{ asset('assets/wp-content/plugins/elementor/assets/js/webpack.runtime.min46ff.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/elementor/assets/js/frontend-modules.min46ff.js') }}"></script>
<script src="{{ asset('assets/wp-includes/js/jquery/ui/core.minb37e.js') }}"></script>

<script>
    var PremiumSettings = {
        ajaxurl: "{{ url('wp-admin/admin-ajax.php') }}",
        nonce: "5c34d05cb4"
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/elementor/assets/js/frontend.min46ff.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/elementor/assets/lib/swiper/v8/swiper.min94a4.js') }}"></script>

<!-- Essential Addons -->
<script src="{{ asset('assets/wp-content/plugins/essential-addons-for-elementor-lite/assets/front-end/js/view/general.min5bdf.js') }}"></script>

<!-- Premium Addons -->
<script src="{{ asset('assets/wp-content/plugins/premium-addons-for-elementor/assets/frontend/min-js/elements-handler.mina1ac.js') }}"></script>

<!-- Mega Menu -->
<script src="{{ asset('assets/wp-includes/js/hoverIntent.min3e5a.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/megamenu/js/maxmegamenuef85.js') }}"></script>

<!-- ElementsKit Circle -->
<script src="{{ asset('assets/wp-content/plugins/elementskit-lite/widgets/init/assets/js/animate-circle.min3621.js') }}"></script>

<script>
    var ekit_config = {
        ajaxurl: "{{ url('wp-admin/admin-ajax.php') }}",
        nonce: "5a668f64be"
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/elementskit-lite/widgets/init/assets/js/elementor3621.js') }}"></script>

<!-- DOM Purify -->
<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/lib/dompurify/dompurify.min7c45.js') }}"></script>

<script>
    var WprConfig = {
        ajaxurl: "{{ url('wp-admin/admin-ajax.php') }}",
        resturl: "{{ url('wp-json/wpraddons/v1') }}",
        nonce: "7df8c0310c"
    };
</script>

<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/frontend.min5e05.js') }}"></script>
<script src="{{ asset('assets/wp-content/plugins/royal-elementor-addons/assets/js/modal-popups.min5e05.js') }}"></script>
		<script id="wp-emoji-settings" type="application/json">
{"baseUrl":"https://s.w.org/images/core/emoji/17.0.2/72x72/","ext":".png","svgUrl":"https://s.w.org/images/core/emoji/17.0.2/svg/","svgExt":".svg","source":{"concatemoji":"https://steelblue-pony-610869.hostingersite.com/wp-includes/js/wp-emoji-release.min.js?ver=6.9.1"}}
</script>
		<script type="module">
			/*! This file is auto-generated */
			const a = JSON.parse(document.getElementById("wp-emoji-settings").textContent), o = (window._wpemojiSettings = a, "wpEmojiSettingsSupports"), s = ["flag", "emoji"]; function i(e) { try { var t = { supportTests: e, timestamp: (new Date).valueOf() }; sessionStorage.setItem(o, JSON.stringify(t)) } catch (e) { } } function c(e, t, n) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data); e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0); const a = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data); return t.every((e, t) => e === a[t]) } function p(e, t) { e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0); var n = e.getImageData(16, 16, 1, 1); for (let e = 0; e < n.data.length; e++)if (0 !== n.data[e]) return !1; return !0 } function u(e, t, n, a) { switch (t) { case "flag": return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f"); case "emoji": return !a(e, "\ud83e\u1fac8") }return !1 } function f(e, t, n, a) { let r; const o = (r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : document.createElement("canvas")).getContext("2d", { willReadFrequently: !0 }), s = (o.textBaseline = "top", o.font = "600 32px Arial", {}); return e.forEach(e => { s[e] = t(o, e, n, a) }), s } function r(e) { var t = document.createElement("script"); t.src = e, t.defer = !0, document.head.appendChild(t) } a.supports = { everything: !0, everythingExceptFlag: !0 }, new Promise(t => { let n = function () { try { var e = JSON.parse(sessionStorage.getItem(o)); if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests } catch (e) { } return null }(); if (!n) { if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try { var e = "postMessage(" + f.toString() + "(" + [JSON.stringify(s), u.toString(), c.toString(), p.toString()].join(",") + "));", a = new Blob([e], { type: "text/javascript" }); const r = new Worker(URL.createObjectURL(a), { name: "wpTestEmojiSupports" }); return void (r.onmessage = e => { i(n = e.data), r.terminate(), t(n) }) } catch (e) { } i(n = f(s, u, c, p)) } t(n) }).then(e => { for (const n in e) a.supports[n] = e[n], a.supports.everything = a.supports.everything && a.supports[n], "flag" !== n && (a.supports.everythingExceptFlag = a.supports.everythingExceptFlag && a.supports[n]); var t; a.supports.everythingExceptFlag = a.supports.everythingExceptFlag && !a.supports.flag, a.supports.everything || ((t = a.source || {}).concatemoji ? r(t.concatemoji) : t.wpemoji && t.twemoji && (r(t.twemoji), r(t.wpemoji))) });
			//# sourceURL=https://steelblue-pony-610869.hostingersite.com/wp-includes/js/wp-emoji-loader.min.js
		</script>
	</body>

	<!-- Mirrored from steelblue-pony-610869.hostingersite.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 24 Feb 2026 05:31:06 GMT -->

</html>


<!-- Page cached by LiteSpeed Cache 7.7 on 2026-02-17 10:53:48 -->
