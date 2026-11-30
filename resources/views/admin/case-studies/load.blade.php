@forelse($caseStudies as $caseStudy)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td><img src="{{ URL::to('/' . $caseStudy->cover) }}" alt="" class="table-img cs-thumb"></td>
    <td>{{ $caseStudy->name }}</td>
    <td>
        @forelse($caseStudy->services as $service)
            <span class="badge badge-light border cs-badge">{{ $serviceOptions[$service->id] ?? ('#' . $service->id) }}</span>
        @empty
            <span class="badge badge-warning">Unassigned</span>
        @endforelse
    </td>
    <td>{{ $caseStudy->priority }}</td>
    <td>
        <span class="badge {{ $caseStudy->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $caseStudy->is_active ? 'Active' : 'Hidden' }}</span>
    </td>
    <td class="text-right text-nowrap">
        <a href="{{ URL::to('/' . implode('/', array_map('rawurlencode', explode('/', $caseStudy->pdf)))) }}" target="_blank" rel="noopener" class="btn btn-sm btn-default" title="View PDF"><i class="fas fa-file-pdf"></i></a>
        <a href="javascript:void(0)" class="btn btn-sm btn-info editCaseStudy" title="Edit Case Study" data-url="{{ route('admin.casestudies.edit', $caseStudy->id) }}"><i class="fas fa-edit"></i></a>
        <a href="javascript:void(0)" class="btn btn-sm btn-danger deleteCaseStudy" title="Delete Case Study" data-url="{{ route('admin.casestudies.delete', $caseStudy->id) }}"><i class="fas fa-trash"></i></a>
    </td>
</tr>
@empty
<tr class="text-center"><td colspan="7">No case studies found.</td></tr>
@endforelse
