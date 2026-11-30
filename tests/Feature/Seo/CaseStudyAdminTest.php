<?php

namespace Tests\Feature\Seo;

use App\Models\Admin;
use App\Models\CaseStudy;
use App\Services\CaseStudyFiles;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Admin panel > Case Studies. Database changes are rolled back; files created by a test are removed again. */
class CaseStudyAdminTest extends TestCase
{
    use DatabaseTransactions;

    private const URL = '/admin/panel/case-studies';

    /** @var string[] */
    private array $made = [];

    protected function tearDown(): void
    {
        foreach ($this->made as $path) {
            app(CaseStudyFiles::class)->delete($path);
        }
        parent::tearDown();
    }

    private function signIn(): void
    {
        $admin = Admin::query()->first();
        if (!$admin) {
            $this->markTestSkipped('no admin user in the local database');
        }
        $this->actingAs($admin, 'admin');
    }

    private function serviceIds(int $count = 2): array
    {
        return DB::table('services')->orderBy('id')->limit($count)->pluck('id')->all();
    }

    private function form(array $change = []): array
    {
        return array_merge([
            'name' => 'Test Brand', 'services' => $this->serviceIds(), 'priority' => 5, 'is_active' => 1,
            'cover' => UploadedFile::fake()->image('cover.png', 1600, 1200),
            'pdf' => UploadedFile::fake()->createWithContent('study.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"),
        ], $change);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get(self::URL)->assertRedirect(route('admin.login'));
        $this->get(self::URL . '/load')->assertRedirect(route('admin.login'));
        $this->post(self::URL . '/create', [])->assertRedirect(route('admin.login'));
        $this->post(self::URL . '/delete/1')->assertRedirect(route('admin.login'));
    }

    public function test_the_screens_render(): void
    {
        $this->signIn();
        $this->get(self::URL)->assertOk()->assertSee('Add Case Study')->assertSee('name="services[]"', false);
        $this->get(self::URL . '/load')->assertOk();
        $this->get(self::URL . '/load?service=none')->assertOk();
        $this->get(self::URL . '/edit/' . CaseStudy::query()->value('id'))->assertOk()->assertSee('Edit Case Study');
    }

    /** the shared admin CSS hides file inputs and stretches them over their parent: it covered Save, which opened the file picker */
    public function test_the_forms_keep_their_file_inputs_ordinary(): void
    {
        $this->assertStringContainsString('input[type="file"]{', file_get_contents(public_path('dist/css/style.css')));
        $this->signIn();
        $this->get(self::URL)->assertSee('.case-study-form input[type="file"] { position: static; width: 100%; height: auto; opacity: 1; z-index: auto; }', false);
    }

    public function test_required_fields_and_file_types_are_checked(): void
    {
        $this->signIn();
        $before = CaseStudy::count();
        /* a real upload object: UploadedFile::fake() takes the type from the file name, a real one from the content */
        $tmp = tempnam(sys_get_temp_dir(), 'cs');
        file_put_contents($tmp, '<?php echo 1;');
        foreach ([
            ['name' => ''],
            ['services' => []],
            ['services' => [99999999]],
            ['cover' => null],
            ['cover' => UploadedFile::fake()->image('small.jpg', 600, 400)],
            ['pdf' => new UploadedFile($tmp, 'page.pdf', 'application/pdf', null, true)],
        ] as $change) {
            $this->post(self::URL . '/create', $this->form($change))->assertOk()->assertJson(['success' => false]);
        }
        $this->assertSame($before, CaseStudy::count());
    }

    public function test_add_edit_and_delete_with_several_services(): void
    {
        $this->signIn();
        if (!app(CaseStudyFiles::class)->canMakeCovers()) {
            $this->markTestSkipped('PHP gd with WebP support is not enabled');
        }

        $this->post(self::URL . '/create', $this->form())->assertJson(['success' => 'success'])->assertHeader('X-LiteSpeed-Purge', '*');
        $study = CaseStudy::where('name', 'Test Brand')->firstOrFail();
        array_push($this->made, $study->cover, $study->pdf);

        $this->assertEqualsCanonicalizing($this->serviceIds(), $study->services->pluck('id')->all());
        $this->assertStringStartsWith(CaseStudyFiles::DIR . 'test-brand-', $study->pdf);
        $this->assertFileExists(base_path($study->pdf));
        $base = substr($study->cover, 0, -4);
        foreach (['.jpg' => [1080, 605], '.webp' => [1080, 605], '-w960.webp' => [960, 538], '-w480.webp' => [480, 269]] as $suffix => $size) {
            $this->assertSame($size, array_slice(getimagesize(base_path($base . $suffix)), 0, 2), $suffix);
        }

        /* edit without new files: they are kept, the services are replaced */
        $one = $this->serviceIds(1);
        $this->post(self::URL . '/update/' . $study->id, ['name' => 'Test Brand 2', 'services' => $one, 'priority' => 7, 'is_active' => 0])
            ->assertJson(['success' => 'success']);
        $study = $study->fresh();
        $this->assertSame(['Test Brand 2', 7, false], [$study->name, $study->priority, $study->is_active]);
        $this->assertSame($one, $study->services->pluck('id')->all());
        $this->assertFileExists(base_path($study->pdf));

        $this->post(self::URL . '/delete/' . $study->id)->assertJson(['success' => 'success']);
        $this->assertNull(CaseStudy::find($study->id));
        $this->assertSame(0, DB::table('case_study_service')->where('case_study_id', $study->id)->count());
        $this->assertFileDoesNotExist(base_path($study->pdf));
        $this->assertFileDoesNotExist(base_path($base . '-w480.webp'));
    }

    public function test_files_outside_the_upload_folder_are_never_deleted(): void
    {
        $seeded = 'public/case-studies/v2/NIKE FINAL CASE STUDY.pdf';
        app(CaseStudyFiles::class)->delete($seeded);
        app(CaseStudyFiles::class)->delete(CaseStudyFiles::DIR . '../../case-studies/v2/NIKE FINAL CASE STUDY.pdf');
        $this->assertFileExists(base_path($seeded));
    }
}
