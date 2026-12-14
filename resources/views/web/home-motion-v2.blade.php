{{--
| HOME MOTION (/home-motion): the home page with modern scroll effects.
| Content, form and scripts are inherited from web.home-v2 (a text edit there shows here too);
| only the effects live here: public/assets/css/home-motion-v2.css.
| A preview page: kept out of search engines on every host.
--}}
@extends('web.home-v2')
@php require_once resource_path('views/web/home-v2/helpers.php'); @endphp

@section('metaAddition')
	@parent
	{{-- other hosts already get this tag from the layout --}}
	@if(\App\Http\Middleware\StagingNoindex::isProductionHost())<meta name="robots" content="noindex, nofollow">@endif
@endsection

@section('addStyle')
	@parent
	<link href="{{ v2_asset('assets/css/home-motion-v2.css') }}" rel="stylesheet">
@endsection

@section('addScript')
	{{-- before @parent: deferred scripts run in order, and home-v2.js must already see data-hscroll --}}
	<script src="{{ v2_asset('assets/js/home-motion-v2.js') }}" defer></script>
	@parent
@endsection
