{{--
|==========================================================================
| CASE STUDIES V2 — redesigned /client-case-studies (independent copy of web.case-studies)
|--------------------------------------------------------------------------
| Self-contained page: this view + public/assets/css/case-studies-v2.css
|                                + public/assets/js/case-studies-v2.js
| Uses the shared V2 shell (web.home-v2.master) and the Home V2 design system
| (home-v2.css / home-v2.js). Does not include or depend on the live case-studies view,
| service-v2.* or services-landing-v2.*. Same text + images as web.case-studies.
| Preview: /case-studies-new   Switch: WebController@caseStudies -> view('web.case-studies-v2')
|==========================================================================
--}}
@extends('web.home-v2.master')
@php require_once resource_path('views/web/home-v2/helpers.php'); @endphp

@section('v2lite', '1')
@section('v2crit', 'assets/css/case-studies.critical.css')
@section('v2form', '1')

@php
	$csvPhoto = URL::to('/public/assets/img/title/faqs.webp');
	$csvPhotoSmall = URL::to('/public/assets/img/title/faqs-w720.webp');

	/* ---------- Case studies: from the database (admin panel > Case Studies) ---------- */
	$csvCases = v2_case_studies();
	$csvTotal = count($csvCases);
	$csvNames = array_slice(array_column($csvCases, 'name'), 0, 3);
	$csvBenefits = [
		['Inspire Confidence', 'Highlight our expertise and proven track record in transforming brands.'],
		['Demonstrate Value', 'Show how our customized strategies create meaningful outcomes, from increased visibility to higher ROI.'],
		['Educate and Empower', 'Help potential clients understand the scope of our services and how we can address their unique challenges.'],
		['Build Trust', 'Reinforce our commitment to results-driven marketing and advertising by presenting real examples of success.'],
	];
	$csvItems = [];
	foreach ($csvCases as $i => $c) {
		$csvItems[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'] . ' x DataMySite Marketing | Case Study', 'url' => $c['pdf_url']];
	}
	$csvSchema = [
		'@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => 'Client Case Studies', 'url' => URL::to('/client-case-studies'),
		'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => $csvTotal, 'itemListElement' => $csvItems],
	];
@endphp

@section('metaAddition')
	<script>(function(){var d=document.documentElement;try{if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;}catch(e){}d.classList.add('hv2-loading');setTimeout(function(){d.classList.remove('hv2-loading','hv2-leaving');},2500);})();</script>
	<link rel="preload" as="image" href="{{ v2_asset('assets/img/logo-white.webp', false) }}">
	{{-- self-hosted fonts: the two key files are preloaded, @font-face is inlined (font-display: swap) --}}
	<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ URL::to('/public/assets/fonts/league-spartan-latin.woff2') }}">
	<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ URL::to('/public/assets/fonts/nunito-sans-latin.woff2') }}">
	<style>{!! str_replace('../fonts/', URL::to('/public/assets/fonts') . '/', (string) @file_get_contents(public_path('assets/css/v2-fonts.css'))) !!}</style>
@endsection

@section('addStyle')
	<link rel="preload" as="image" href="{{ URL::to('/public/assets/img/title/faqs-w720.webp') }}" media="(max-width: 991px)">
	<link rel="preload" as="image" href="{{ URL::to('/public/assets/img/title/faqs.webp') }}" media="(min-width: 992px)">
	<script type="application/ld+json">{!! json_encode($csvSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
	<link href="{{ v2_asset('assets/css/home-v2.css') }}" rel="stylesheet">
	<link href="{{ v2_asset('assets/css/case-studies-v2.css') }}" rel="stylesheet">
@endsection

@section('content')
<main class="main hv2 csv" id="hv2">

	<div class="hv2-progress" aria-hidden="true"><span></span></div>
	<div class="hv2-cursor" aria-hidden="true"><span class="hv2-cursor-dot"></span><span class="hv2-cursor-ring"></span></div>
	<div class="hv2-grain" aria-hidden="true"></div>
	<button type="button" class="hv2-top" id="hv2-top" aria-label="Back to top">
		<svg class="hv2-top-ring" viewBox="0 0 48 48" aria-hidden="true"><circle class="trk" cx="24" cy="24" r="21"/><circle class="bar" cx="24" cy="24" r="21"/></svg>
		<i class="bi bi-arrow-up hv2-top-arrow" aria-hidden="true"></i>
		<span class="hv2-top-label" aria-hidden="true">Top</span>
	</button>
	<svg class="hv2-defs" width="0" height="0" aria-hidden="true" focusable="false">
		<filter id="hv2-distort" x="-10%" y="-10%" width="120%" height="120%">
			<feTurbulence type="fractalNoise" baseFrequency="0.012 0.02" numOctaves="2" seed="3" result="noise"/>
			<feDisplacementMap in="SourceGraphic" in2="noise" scale="0" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
	</svg>

	{{-- ===================================================================
	     HERO — same design as Home V2: breadcrumb + title, enquiry form (the live page's sidebar form)
	==================================================================== --}}
	<section class="hv2-hero hv2-dark csv-hero" id="hv2-hero">
		<div class="hv2-hero-bg" aria-hidden="true">
			<span class="csv-hero-photo" style="--photo: url('{{ $csvPhoto }}'); --photo-s: url('{{ $csvPhotoSmall }}')"></span>
			<span class="hv2-blob hv2-blob--1"></span><span class="hv2-blob hv2-blob--2"></span>
			<span class="hv2-grid-lines"></span>
		</div>
		<div class="hv2-container hv2-hero-inner">
			<div class="hv2-hero-copy">
				@include('web.home-v2.breadcrumbs', ['crumbs' => [['Home', URL::to('/')], ['Client Case Studies', null]]])
				<div class="csv-hero-body">
					<h1 data-reveal="up" data-delay="1">Client Case Studies</h1>
					@if($csvTotal)
						<p class="csv-hero-line">{{ $csvTotal }} case studies from our work with {{ implode(', ', $csvNames) }} and more.</p>
						<a class="hv2-btn hv2-btn--primary csv-hero-jump" href="#csv-cases" data-scrollto="#csv-cases"><span>See the case studies <i class="bi bi-arrow-down"></i></span></a>
					@endif
				</div>
			</div>

			<div class="hv2-hero-form-col" id="hv2-form">
				<div class="hv2-form-card hv2-glass" data-reveal="scale" data-delay="2">
					<span class="hv2-glare" aria-hidden="true"></span>
					<form action="{{ route('enquiry.submit') }}" id="hv2-enquiry-form">
						@csrf
						<input type="hidden" name="service" value="Client Case Studies">
						<span class="hv2-form-kicker"><i class="hv2-live-dot"></i> Experts online · reply in 60 min</span>
						<div class="hv2-form-title">Ready to Get <span class="hv2-hot">Results?</span></div>
						<p class="hv2-form-sub">Drop us your details and our experts will respond within 60 minutes.</p>
						<label class="hv2-field">
							<input type="text" name="name" placeholder=" " required autocomplete="name">
							<span>Your Full Name</span>
						</label>
						<div class="hv2-field hv2-field--tel">
							<input type="tel" name="mainphone" id="hv2-phone" required autocomplete="tel" placeholder="Your phone number" aria-label="Phone number">
							<input type="hidden" name="phone" id="hv2-fullphone">
						</div>
						<label class="hv2-field">
							<input type="email" name="email" id="hv2-email" placeholder=" " required autocomplete="email">
							<span>Your Email Address</span>
						</label>
						<label class="hv2-field">
							<textarea name="description" rows="3" placeholder=" " required></textarea>
							<span>Tell us what you need</span>
						</label>
						<button class="hv2-btn hv2-btn--primary hv2-btn--block" type="submit"><span>Get Free Consultation <i class="bi bi-arrow-right"></i></span></button>
						@include('web.home-v2.form-proof')
						<ul class="hv2-form-trust">
							<li><i class="bi bi-star-fill"></i> No spam, ever</li>
							<li><i class="bi bi-check-circle-fill"></i> Reply in 60 min</li>
							<li><i class="bi bi-lock-fill"></i> 100% Private</li>
						</ul>
					</form>
					<div class="hv2-form-loader" aria-hidden="true"><span class="hv2-spinner"></span></div>
				</div>
			</div>
		</div>
		<a href="#csv-cases" class="hv2-scroll-cue" data-scrollto="#csv-cases" aria-label="Scroll to content"></a>
	</section>
	<span class="js-count-particles" hidden></span>

	{{-- ===================================================================
	     CASE STUDIES — first thing after the hero; cards link to the PDFs. All are in the HTML; the script shows a few first.
	==================================================================== --}}
	<section class="hv2-section hv2-tint csv-cases" id="csv-cases">
		<div class="hv2-container">
			<h2 class="csv-cases-title hv2-display">Our case studies</h2>
			<p class="csv-cases-sub">Each one opens as a PDF in a new tab.</p>
			<div class="csv-grid" id="csv-grid">
				@foreach($csvCases as $c)
					<div class="case-studies-new csv-card-wrap">
						<a href="{{ $c['pdf_url'] }}" target="_blank" rel="noopener" class="open-case-study csv-card">
							<span class="csv-card-media hv2-media">
								<img {!! v2_img($c['cover'], '(max-width: 640px) 92vw, (max-width: 1100px) 46vw, 31vw') !!} class="{{ $loop->iteration % 2 ? 'case-studies-img' : 'case-studies-img-even' }}" alt="{{ $c['alt'] }}" loading="lazy">
								<span class="csv-card-go" aria-hidden="true">PDF <i class="bi bi-arrow-up-right"></i></span>
							</span>
							<h3><span>{{ $c['name'] }}</span> x <span>DataMySite Marketing</span> |  Case Study</h3>
						</a>
					</div>
				@endforeach
			</div>
			<button type="button" class="hv2-btn hv2-btn--primary csv-more" id="csv-more" aria-controls="csv-grid" hidden><span>Show all {{ $csvTotal }} case studies</span></button>
		</div>
	</section>

	{{-- ===================================================================
	     INTRO — "Why Does DataMySite Share Case Studies?"
	==================================================================== --}}
	<section class="hv2-section csv-intro" id="csv-intro">
		<div class="hv2-container csv-intro-grid">
			<div class="csv-intro-copy">
				<h2 class="hv2-display hv2-h2">Why Does DataMySite Marketing Share Case Studies?</h2>
				<p>At DataMySite Marketing, we believe in transparency and trust. Sharing case studies allows us to demonstrate the tangible impact of our marketing and advertising solutions. They provide a clear, evidence-based view of how we address specific business challenges and deliver measurable results.
					<br>
				By showcasing real-world success stories, we aim to:</p>
			</div>
			<ul class="csv-benefits">
				@foreach($csvBenefits as $b)
					<li class="csv-benefit"><strong>{{ $b[0] }}</strong>: {{ $b[1] }}</li>
				@endforeach
			</ul>
		</div>
		<div class="hv2-container">
			<p class="csv-closing">Each case study is a testament to our dedication, creativity, and expertise, offering a glimpse into the innovative solutions we craft to help businesses thrive in Dubai's competitive market.</p>
		</div>
	</section>

	{{-- ===================================================================
	     TRANSFORMING BRANDS + WHY CHOOSE DATAMYSITE
	==================================================================== --}}
	<section class="hv2-section hv2-tint csv-why" id="csv-why">
		<div class="hv2-container csv-why-grid">
			<article class="csv-why-card" data-tilt data-tilt-max="4" data-reveal="up" data-delay="1">
				<h2>Transforming Brands Through Comprehensive Marketing Solutions</h2>
				<p>At DataMySite Marketing, we offer a full suite of marketing and advertising services designed to drive measurable results. From digital advertising to outdoor campaigns, public relations to influencer marketing, we help brands stand out in a competitive market. Above, we highlight the before-and-after transformations our clients experienced through our tailored marketing solutions in Dubai, UAE.</p>
			</article>
			<article class="csv-why-card csv-why-card--hot" data-tilt data-tilt-max="4" data-reveal="up" data-delay="2">
				<h2>Why Choose DataMySite Marketing?</h2>
				<p>Through our comprehensive marketing and advertising services, we help businesses in Dubai achieve remarkable results. Whether you're looking to enhance your online presence with digital advertising, build brand recognition through outdoor ads, or generate qualified leads through event marketing, DataMySite Marketing has the expertise to drive success.</p>
			</article>
		</div>
	</section>
</main>
@endsection

@section('addScript')
	<script src="{{ v2_asset('assets/js/home-v2.js') }}" defer></script>
	<script src="{{ v2_asset('assets/js/case-studies-v2.js') }}" defer></script>
@endsection
