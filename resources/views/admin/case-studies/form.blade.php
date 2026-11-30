{{-- fields shared by the Add and Edit forms. $caseStudy is null when adding. --}}
@php $selected = $caseStudy ? $caseStudy->services->pluck('id')->all() : []; @endphp
<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>Client / Brand Name</label>
            <input type="text" class="form-control" name="name" maxlength="150" value="{{ $caseStudy->name ?? '' }}" required>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>Priority</label>
            <input type="number" class="form-control" name="priority" min="0" max="100000" value="{{ $caseStudy->priority ?? 100 }}" required>
            <small class="form-text text-muted">Lower shows first.</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="is_active">
                <option value="1" @selected(!$caseStudy || $caseStudy->is_active)>Active</option>
                <option value="0" @selected($caseStudy && !$caseStudy->is_active)>Hidden</option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group cs-services">
            <label>Services (select one or more) <span class="badge badge-info cs-selected-count">{{ count($selected) }} selected</span></label>
            <input type="search" class="form-control cs-service-search" placeholder="Search services..." autocomplete="off">
            <div class="cs-service-list">
                @foreach($serviceOptions as $serviceId => $path)
                    <label class="cs-service-option">
                        <input type="checkbox" name="services[]" value="{{ $serviceId }}" @checked(in_array($serviceId, $selected))>
                        <span>{{ $path }}</span>
                    </label>
                @endforeach
            </div>
            <small class="form-text text-muted">Tick every service page that should show this case study. Ticking a parent service does not tick its sub-services.</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Cover Image {{ $caseStudy ? '(leave empty to keep the current one)' : '' }}</label>
            @if($caseStudy)
                <div><img src="{{ URL::to('/' . $caseStudy->cover) }}" alt="" class="cs-cover-preview"></div>
            @endif
            <input type="file" class="form-control-file" name="cover" accept=".jpg,.jpeg,.png,.webp" @required(!$caseStudy)>
            <small class="form-text text-muted">JPG, PNG or WebP, at least 1080 x 605, up to 5 MB. Cropped from the centre to 1080 x 605.</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Case Study PDF {{ $caseStudy ? '(leave empty to keep the current one)' : '' }}</label>
            @if($caseStudy)
                <div class="mb-2"><a href="{{ URL::to('/' . implode('/', array_map('rawurlencode', explode('/', $caseStudy->pdf)))) }}" target="_blank" rel="noopener">View current PDF</a></div>
            @endif
            <input type="file" class="form-control-file" name="pdf" accept=".pdf" @required(!$caseStudy)>
            <small class="form-text text-muted">PDF, up to 20 MB.</small>
        </div>
    </div>
</div>
