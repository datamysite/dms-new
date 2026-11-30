@extends('admin.layout.main')
@section('title', 'Case Studies')
@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Case Studies</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Case Studies</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-5">
                                    <select class="form-control" id="caseStudyFilter" aria-label="Filter by service">
                                        <option value="">All case studies</option>
                                        <option value="none">Unassigned</option>
                                        @foreach($serviceOptions as $serviceId => $path)
                                            <option value="{{ $serviceId }}">{{ $path }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7 text-right">
                                    <a href="javascript:void(0)" class="btn btn-primary" data-toggle="modal" data-target="#addCaseStudyModal"><i class="fas fa-plus"></i> Add Case Study</a>
                                </div>
                            </div>
                            <small class="form-text text-muted mt-2">A service page shows all of its own case studies by priority. With fewer than 4, it is filled up to 4 from its parent services, then from all case studies.</small>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="4%">#</th>
                                        <th width="12%">Cover</th>
                                        <th width="17%">Name</th>
                                        <th>Services</th>
                                        <th width="7%">Priority</th>
                                        <th width="7%">Status</th>
                                        <th width="12%" class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="caseStudiesTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="addCaseStudyModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form class="case-study-form" action="{{ route('admin.casestudies.create') }}" enctype="multipart/form-data" method="post">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Add Case Study</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @include('admin.case-studies.form', ['caseStudy' => null])
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCaseStudyModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content"></div>
    </div>
</div>
@endsection

@section('addStyle')
<style type="text/css">
    /* public/dist/css/style.css makes every file input invisible and stretches it over its parent (for the image drop boxes of
       other screens). Here that covered Save / Close, which then opened the file picker: keep these inputs ordinary. */
    .case-study-form input[type="file"] { position: static; width: 100%; height: auto; opacity: 1; z-index: auto; }
    /* style.css also turns every <span> in a form label small, orange and block-level (meant for field error notes) */
    .case-study-form .form-group label span.cs-selected-count { display: inline-block; margin-left: 6px; color: #fff; font-size: 75%; }
    .case-study-form .form-group label.cs-service-option span { display: inline; color: inherit; font-size: 14px; }
    .cs-service-list { max-height: 260px; overflow-y: auto; border: 1px solid #ced4da; border-radius: .25rem; padding: 8px 12px; margin-top: 8px; }
    .cs-service-option { display: flex; gap: 8px; align-items: flex-start; margin: 0; padding: 3px 0; font-weight: 400 !important; cursor: pointer; }
    .cs-service-option input { margin-top: 5px; }
    .cs-service-option[hidden] { display: none; }
    .cs-cover-preview { max-width: 240px; height: auto; margin-bottom: 8px; }
    .cs-thumb { width: 120px; height: auto; }
    .cs-badge { margin: 0 4px 4px 0; white-space: normal; text-align: left; font-weight: 400; }
</style>
@endsection

@section('addScript')
<script>
    $(function () {
        var csrf = $('meta[name="csrf-token"]').attr('content');
        var genericError = 'Something went wrong. Check the file sizes and try again.';

        function loadCaseStudies() {
            $('#caseStudiesTableBody').html('<tr class="text-center"><td colspan="7">Loading...</td></tr>');
            $.get("{{ route('admin.casestudies.load') }}", { service: $('#caseStudyFilter').val() })
                .done(function (html) { $('#caseStudiesTableBody').html(html); })
                .fail(function () { $('#caseStudiesTableBody').html('<tr class="text-center"><td colspan="7">The list could not be loaded.</td></tr>'); });
        }

        loadCaseStudies();
        $('#caseStudyFilter').on('change', loadCaseStudies);

        $(document).on('input', '.cs-service-search', function () {
            var words = $(this).val().toLowerCase();
            $(this).closest('.cs-services').find('.cs-service-option').each(function () {
                this.hidden = $(this).text().toLowerCase().indexOf(words) === -1;
            });
        });
        $(document).on('keydown', '.cs-service-search', function (event) {
            if (event.key === 'Enter') event.preventDefault();
        });
        $(document).on('change', '.cs-service-option input', function () {
            var box = $(this).closest('.cs-services');
            box.find('.cs-selected-count').text(box.find('.cs-service-option input:checked').length + ' selected');
        });

        $(document).on('submit', '.case-study-form', function (event) {
            event.preventDefault();
            var form = $(this);
            if (!form.find('input[name="services[]"]:checked').length) {
                Toast.fire({ icon: 'error', title: 'Please select at least one service.' });
                return;
            }
            var button = form.find('[type="submit"]').prop('disabled', true);
            $.ajax({ type: 'POST', url: form.attr('action'), data: new FormData(this), dataType: 'json', processData: false, contentType: false })
                .done(function (data) {
                    if (data.success !== 'success') {
                        Toast.fire({ icon: 'error', title: data.errors });
                        return;
                    }
                    Toast.fire({ icon: 'success', title: data.message });
                    form.trigger('reset');
                    form.find('.cs-selected-count').text('0 selected');
                    form.find('.cs-service-option').prop('hidden', false);
                    form.closest('.modal').modal('hide');
                    loadCaseStudies();
                })
                .fail(function () { Toast.fire({ icon: 'error', title: genericError }); })
                .always(function () { button.prop('disabled', false); });
        });

        $(document).on('click', '.editCaseStudy', function () {
            var box = $('#editCaseStudyModal .modal-content').html('<div class="text-center p-5">Loading...</div>');
            $('#editCaseStudyModal').modal('show');
            $.get($(this).data('url'))
                .done(function (html) { box.html(html); })
                .fail(function () { $('#editCaseStudyModal').modal('hide'); Toast.fire({ icon: 'error', title: genericError }); });
        });

        $(document).on('click', '.deleteCaseStudy', function () {
            var url = $(this).data('url');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then(function (result) {
                if (!result.isConfirmed) return;
                $.post(url, { _token: csrf })
                    .done(function (data) { Toast.fire({ icon: 'success', title: data.message }); loadCaseStudies(); })
                    .fail(function () { Toast.fire({ icon: 'error', title: genericError }); });
            });
        });
    });
</script>
@endsection
