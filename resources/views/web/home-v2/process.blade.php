{{-- Home "process" section. A file of its own so App\Support\ProcessBook can turn its step cards into the open book. --}}
	<section class="hv2-section hv2-green hv2-process" id="hv2-process">
		<div class="hv2-process-fx" aria-hidden="true"><span class="r1"></span><span class="r2"></span><span class="r3"></span></div>
		<div class="hv2-container">
			<div class="hv2-head">
				<span class="hv2-eyebrow" data-reveal="up">Process</span>
				<h2 class="hv2-display hv2-h2" data-split>How a campaign <span class="hv2-outline">comes together</span></h2>
			</div>
			<div class="hv2-steps" data-steps>
				@for($l = 0; $l < count($hv2Steps) - 1; $l++)<span class="hv2-step-link" style="--i: {{ $l }}" aria-hidden="true"><i></i></span>@endfor
				@foreach($hv2Steps as $k => $step)
					<div class="hv2-step hv2-step--{{ $k + 1 }}" data-reveal="up" data-delay="{{ $k + 1 }}">
						<span class="hv2-step-no hv2-display" aria-hidden="true">0{{ $k + 1 }}</span>
						<div class="hv2-step-badge"><span>{{ $k + 1 }}</span><i class="bi {{ $step[2] }}"></i></div>
						<h3>{{ $step[0] }}</h3>
						<p>{{ $step[1] }}</p>
						<span class="hv2-step-bar" aria-hidden="true"></span>
					</div>
				@endforeach
			</div>
		</div>
	</section>
