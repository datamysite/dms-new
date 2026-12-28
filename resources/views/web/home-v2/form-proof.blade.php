{{-- Google rating under the submit button of the main enquiry forms (same live score as the footer and reviews). --}}
@php require_once resource_path('views/web/home-v2/helpers.php'); $fpG = v2_google_score(); @endphp
<p class="hv2-form-proof"><span class="hv2-form-stars" aria-hidden="true">{!! $fpG['stars'] !!}</span> <b>{{ number_format($fpG['rating'], 1) }}</b> on Google · {{ $fpG['total'] }} reviews</p>
