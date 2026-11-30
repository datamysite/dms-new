<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Services;
use App\Services\CaseStudyFiles;
use App\Services\CaseStudySelector;
use App\Services\DmsAdmin\LiteSpeedPurge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class CaseStudyController extends Controller
{
    public function __construct(private CaseStudyFiles $files, private CaseStudySelector $selector)
    {
    }

    public function index()
    {
        return view('admin.case-studies.index', ['menu' => 'case-studies', 'serviceOptions' => $this->serviceOptions()]);
    }

    /** Table rows. ?service=<id> shows one service's case studies, ?service=none the ones without a service. */
    public function load(Request $request)
    {
        $filter = (string) $request->query('service', '');
        $query = CaseStudy::with('services:id')->orderBy('priority')->orderBy('id');
        if ($filter === 'none') {
            $query->whereDoesntHave('services');
        } elseif (ctype_digit($filter)) {
            $query->whereHas('services', fn ($q) => $q->where('services.id', (int) $filter));
        }

        return view('admin.case-studies.load', ['caseStudies' => $query->get(), 'serviceOptions' => $this->serviceOptions()]);
    }

    public function create(Request $request)
    {
        return $this->save($request, new CaseStudy());
    }

    public function edit($id)
    {
        return view('admin.case-studies.edit', [
            'caseStudy'      => CaseStudy::with('services:id')->findOrFail($id),
            'serviceOptions' => $this->serviceOptions(),
        ]);
    }

    public function update(Request $request, $id)
    {
        return $this->save($request, CaseStudy::findOrFail($id));
    }

    public function delete($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        DB::transaction(function () use ($caseStudy) {
            $caseStudy->services()->detach();
            $caseStudy->delete();
        });
        $this->files->delete($caseStudy->cover);
        $this->files->delete($caseStudy->pdf);

        return $this->changed('Success! Case study deleted.');
    }

    private function save(Request $request, CaseStudy $caseStudy)
    {
        $required = $caseStudy->exists ? 'nullable' : 'required';
        $validator = Validator::make($request->all(), [
            'name'       => ['required', 'string', 'max:150'],
            'services'   => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'distinct', 'exists:services,id'],
            'priority'   => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active'  => ['required', 'boolean'],
            'cover'      => [$required, 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120',
                'dimensions:min_width=' . CaseStudyFiles::COVER_WIDTH . ',min_height=' . CaseStudyFiles::COVER_HEIGHT . ',max_width=6000,max_height=6000'],
            'pdf'        => [$required, 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'services.required' => 'Please select at least one service.',
            'cover.dimensions'  => 'The cover must be at least 1080 x 605 pixels (and at most 6000 x 6000).',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()->first()]);
        }

        $isNew = !$caseStudy->exists;
        $old = ['cover' => $caseStudy->cover, 'pdf' => $caseStudy->pdf];
        $stored = [];
        try {
            if ($request->hasFile('cover')) {
                $stored['cover'] = $this->files->storeCover($request->file('cover'), $request->input('name'));
            }
            if ($request->hasFile('pdf')) {
                $stored['pdf'] = $this->files->storePdf($request->file('pdf'), $request->input('name'));
            }
            DB::transaction(function () use ($request, $caseStudy, $stored) {
                $caseStudy->fill($stored + [
                    'name'      => trim($request->input('name')),
                    'priority'  => (int) $request->input('priority'),
                    'is_active' => $request->boolean('is_active'),
                ]);
                $caseStudy->updated_at = $caseStudy->freshTimestamp(); /* also when only the services changed */
                $caseStudy->save();
                $caseStudy->services()->sync(array_map('intval', $request->input('services')));
            });
        } catch (\Throwable $e) {
            foreach ($stored as $path) {
                $this->files->delete($path);
            }
            if (!$e instanceof RuntimeException || $e instanceof \PDOException) {
                report($e);

                return response()->json(['success' => false, 'errors' => 'The case study could not be saved. Please try again.']);
            }

            return response()->json(['success' => false, 'errors' => $e->getMessage()]);
        }

        foreach ($stored as $field => $path) {
            $this->files->delete($old[$field]);
        }

        return $this->changed($isNew ? 'Success! Case study added.' : 'Success! Case study updated.');
    }

    /* the change must show on the site: forget the cached list and purge the cached pages */
    private function changed(string $message)
    {
        $this->selector->forget();
        LiteSpeedPurge::queue(['*']);

        return LiteSpeedPurge::attachHeader(response()->json(['success' => 'success', 'message' => $message]));
    }

    /** [service id => "Parent › Child › Service"], in menu order. */
    private function serviceOptions(): array
    {
        $services = Services::query()->select(['id', 'name', 'parent_id', 'navOrder'])->orderBy('navOrder')->orderBy('id')->get();
        $ids = $services->pluck('id')->flip();
        $children = $services->groupBy(fn ($s) => $ids->has($s->parent_id) ? (int) $s->parent_id : 0);

        $options = [];
        $walk = function (int $parent, string $prefix) use (&$walk, &$options, $children) {
            foreach ($children->get($parent, []) as $service) {
                if (isset($options[$service->id])) {
                    continue;
                }
                $options[$service->id] = $prefix . trim(strip_tags((string) $service->name));
                $walk((int) $service->id, $options[$service->id] . ' › ');
            }
        };
        $walk(0, '');

        return $options;
    }
}
