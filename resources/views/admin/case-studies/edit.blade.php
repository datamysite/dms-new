<form class="case-study-form" action="{{ route('admin.casestudies.update', $caseStudy->id) }}" enctype="multipart/form-data" method="post">
    @csrf
    <div class="modal-header">
        <h4 class="modal-title">Edit Case Study</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        @include('admin.case-studies.form', ['caseStudy' => $caseStudy])
    </div>
    <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
    </div>
</form>
