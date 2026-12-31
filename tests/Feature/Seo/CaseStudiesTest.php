<?php

namespace Tests\Feature\Seo;

use App\Models\CaseStudy;
use App\Services\CaseStudySelector;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * Case studies come from the database (tables case_studies + case_study_service, database/sql/case_studies.sql).
 * These tests use the real local database: every change is made inside a transaction and rolled back.
 */
class CaseStudiesTest extends TestCase
{
    use CrawlsPages;
    use DatabaseTransactions;

    private function selector(): CaseStudySelector
    {
        return app(CaseStudySelector::class);
    }

    /** [child, parent, grandparent] ids of a real three-level service chain */
    private function serviceChain(): array
    {
        $row = DB::table('services as c')->join('services as p', 'p.id', '=', 'c.parent_id')->join('services as g', 'g.id', '=', 'p.parent_id')
            ->orderBy('c.id')->first(['c.id as child', 'p.id as parent', 'g.id as grand']);
        $this->assertNotNull($row, 'a three-level service chain exists');

        return [(int) $row->child, (int) $row->parent, (int) $row->grand];
    }

    /** a service outside the chain, to hold "any other" case studies */
    private function otherService(array $chain): int
    {
        return (int) DB::table('services')->whereNotIn('id', $chain)->orderBy('id')->value('id');
    }

    /** replace all case studies with made-up ones (rolled back after the test) */
    private function useOnly(array $rows): array
    {
        CaseStudy::query()->delete();
        $ids = [];
        foreach ($rows as $name => $row) {
            $c = CaseStudy::create([
                'name' => $name, 'priority' => $row['priority'] ?? 100, 'is_active' => $row['active'] ?? true,
                'cover' => 'public/case-studies/v2/cover/nike.jpg', 'pdf' => 'public/case-studies/v2/' . $name . '.pdf',
            ]);
            $c->services()->sync($row['services'] ?? []);
            $ids[$name] = $c->id;
        }
        $this->selector()->forget();

        return $ids;
    }

    private function names(array $list): array
    {
        return array_column($list, 'name');
    }

    public function test_all_own_case_studies_show_by_priority_with_no_maximum(): void
    {
        [$child] = $this->serviceChain();
        $rows = ['other' => ['priority' => 1]];
        foreach ([60, 20, 40, 10, 50, 30] as $p) {
            $rows["own$p"] = ['priority' => $p, 'services' => [$child]];
        }
        $this->useOnly($rows);

        $this->assertSame(['own10', 'own20', 'own30', 'own40', 'own50', 'own60'], $this->names($this->selector()->forService($child)));
    }

    public function test_short_lists_are_filled_from_the_parent_then_the_grandparent_then_anything(): void
    {
        [$child, $parent, $grand] = $this->serviceChain();
        $other = $this->otherService([$child, $parent, $grand]);
        $rows = ['own' => ['priority' => 90, 'services' => [$child]], 'parent' => ['services' => [$parent]], 'grand' => ['services' => [$grand]]];
        foreach (range(1, 5) as $i) {
            $rows["other$i"] = ['priority' => $i, 'services' => [$other]];
        }
        $this->useOnly($rows);

        $names = $this->names($this->selector()->forService($child));

        $this->assertSame(['own', 'parent', 'grand'], array_slice($names, 0, 3), 'own first, then parent, then grandparent');
        $this->assertCount(4, $names);
        $this->assertStringStartsWith('other', $names[3]);
    }

    public function test_the_parent_is_used_up_before_the_grandparent(): void
    {
        [$child, $parent, $grand] = $this->serviceChain();
        $rows = [];
        foreach (range(1, 5) as $i) {
            $rows["parent$i"] = ['services' => [$parent]];
            $rows["grand$i"] = ['services' => [$grand]];
        }
        $this->useOnly($rows);

        $names = $this->names($this->selector()->forService($child));

        $this->assertCount(4, $names);
        $this->assertCount(4, preg_grep('/^parent/', $names));
    }

    public function test_a_parent_page_does_not_take_its_childrens_case_studies_first(): void
    {
        [$child, $parent] = $this->serviceChain();
        $rows = ['child' => ['priority' => 1, 'services' => [$child]]];
        foreach (range(1, 4) as $i) {
            $rows["own$i"] = ['priority' => 10 + $i, 'services' => [$parent]];
        }
        $this->useOnly($rows);

        $this->assertSame(['own1', 'own2', 'own3', 'own4'], $this->names($this->selector()->forService($parent)));
    }

    public function test_a_shared_case_study_counts_for_each_service_and_never_repeats(): void
    {
        [$child, $parent, $grand] = $this->serviceChain();
        $this->useOnly([
            'shared' => ['priority' => 1, 'services' => [$child, $parent, $grand]],
            'a' => [], 'b' => [], 'c' => [], 'd' => [],
        ]);

        foreach ([$child, $parent, $grand] as $id) {
            $names = $this->names($this->selector()->forService($id));
            $this->assertSame('shared', $names[0]);
            $this->assertCount(4, array_unique($names));
            $this->assertCount(4, $names);
        }
    }

    public function test_hidden_case_studies_are_left_out_and_fewer_than_four_is_allowed(): void
    {
        [$child] = $this->serviceChain();
        $this->useOnly(['shown' => [], 'hidden' => ['active' => false, 'services' => [$child]]]);

        $this->assertSame(['shown'], $this->names($this->selector()->forService($child)));
        $this->assertSame(['shown'], $this->names($this->selector()->all()));
    }

    public function test_the_random_pick_stays_the_same_until_the_case_studies_change(): void
    {
        [$child] = $this->serviceChain();
        $rows = [];
        foreach (range(1, 12) as $i) {
            $rows["any$i"] = [];
        }
        $this->useOnly($rows);

        $first = $this->names($this->selector()->forService($child));
        foreach (range(1, 5) as $ignored) {
            $this->assertSame($first, $this->names($this->selector()->forService($child)));
        }

        $new = CaseStudy::create(['name' => 'new', 'priority' => 1, 'is_active' => true, 'cover' => 'public/case-studies/v2/cover/nike.jpg', 'pdf' => 'public/case-studies/v2/new.pdf']);
        $new->services()->sync([$child]);
        $this->selector()->forget();

        $this->assertSame('new', $this->selector()->forService($child)[0]['name']);
    }

    public function test_the_sql_file_seeds_the_16_case_studies_with_files_that_exist(): void
    {
        $sql = file_get_contents(base_path('database/sql/case_studies.sql'));
        preg_match_all("#\\('[^']+', '(public/case-studies/v2/cover/[^']+\\.jpg)', '(public/case-studies/v2/[^']+\\.pdf)', \\d+, NOW\\(\\), NOW\\(\\)\\)#u", $sql, $m, PREG_SET_ORDER);
        $this->assertCount(16, $m);
        foreach ($m as [, $cover, $pdf]) {
            $this->assertSame('%PDF', file_get_contents(base_path($pdf), false, null, 0, 4), $pdf);
            [$w, $h, $type] = getimagesize(base_path($cover));
            $this->assertSame([1080, 605, IMAGETYPE_JPEG], [$w, $h, $type], $cover);
            foreach (['', '-w480', '-w960'] as $suffix) {
                $webp = base_path(substr($cover, 0, -4) . $suffix . '.webp');
                $this->assertFileExists($webp);
                $this->assertLessThan(80 * 1024, filesize($webp), "$webp stays light");
            }
        }
    }

    public function test_every_active_case_study_has_its_files(): void
    {
        foreach (CaseStudy::where('is_active', 1)->get() as $c) {
            $this->assertFileExists(base_path($c->cover), $c->name . ' cover');
            $this->assertFileExists(base_path($c->pdf), $c->name . ' pdf');
        }
    }

    public function test_helper_builds_encoded_urls_on_the_current_host(): void
    {
        $this->useOnly(['NIKE FINAL' => []]);
        $this->get(self::STAGING . '/');
        $first = v2_case_studies()[0];
        $this->assertSame('https://staging.datamysite.com/public/case-studies/v2/NIKE%20FINAL.pdf', $first['pdf_url']);
        $this->assertSame('public/case-studies/v2/cover/nike.jpg', $first['cover']);
        $this->assertSame('NIKE FINAL × DataMySite Marketing case study cover', $first['alt']);
    }

    private function cards(string $html): \DOMNodeList
    {
        return $this->xpath($html)->query('//section[@id="hv2-cases"]//a[contains(@class,"hv2-case")]');
    }

    public function test_home_case_studies_page_and_about_list_every_active_case_study(): void
    {
        $count = CaseStudy::where('is_active', 1)->count();
        foreach (['/', '/client-case-studies', '/about-us'] as $path) {
            $html = $this->html($path);
            /* the JETOUR 2026 card opens its blog instead of the PDF (v2_case_url) */
            preg_match_all('#href="(https://datamysite\.com/(?:public/(?:case-studies/v2|storage/case-studies)/[^"]+\.pdf|jetour-g700-car-display-dubai-airport-case-study))"#', $html, $m);
            $this->assertCount($count, array_unique($m[1]), "$path links every case study");
        }
    }

    public function test_service_pages_show_their_own_case_studies_or_at_least_four(): void
    {
        /* both kinds of section: the shared template block and a rebuilt page whose database row calls the helper */
        foreach (['/lead-generation' => 'lead-generation', '/outdoor-advertising' => 'outdoor-advertising'] as $path => $slug) {
            $service = (int) DB::table('services')->where('slug', $slug)->value('id');
            $rows = [];
            foreach (range(1, 9) as $i) {
                $rows["Filler $i"] = [];
            }
            $this->useOnly($rows);
            $this->assertSame(4, $this->cards($this->html($path))->length, "$path with none of its own shows 4");

            $rows = [];
            foreach (range(1, 6) as $i) {
                $rows["Own $i"] = ['priority' => $i, 'services' => [$service]];
            }
            $this->useOnly($rows + ['Filler' => ['priority' => 0]]);

            $html = $this->html($path); /* also proves the cached section HTML follows the change */
            $this->assertSame(6, $this->cards($html)->length, "$path shows all 6 of its own");
            $this->assertStringContainsString('<span>Own 6</span> x <span>DataMySite Marketing</span>', $html);
            $this->assertStringNotContainsString('<span>Filler</span>', $html);
        }
    }

    public function test_service_pages_hide_the_section_when_there_are_no_case_studies(): void
    {
        $this->useOnly([]);
        foreach (['/seo-services', '/outdoor-advertising'] as $path) {
            $this->assertStringNotContainsString('id="hv2-cases"', $this->html($path), $path);
        }
    }

    public function test_cached_service_sections_expire_when_the_case_studies_change(): void
    {
        $view = file_get_contents(resource_path('views/web/services-v2/page.blade.php'));
        $this->assertMatchesRegularExpression('#\$sv2Sig = md5\(json_encode\(\[.*?\$hv2Cases,.*?\]\)\);#s', $view);
    }

    public function test_case_study_images_have_descriptive_alt_text_and_sizes(): void
    {
        $count = CaseStudy::where('is_active', 1)->count();
        foreach (['/', '/client-case-studies', '/about-us'] as $path) {
            $html = $this->html($path);
            preg_match_all('#<img\b[^>]*(?:case-studies/v2/cover|storage/case-studies)/[^>]*>#', $html, $m);
            $this->assertCount($count, $m[0], $path);
            foreach ($m[0] as $img) {
                $this->assertMatchesRegularExpression('#alt="[^"]+ × DataMySite Marketing case study cover"#u', $img, "$path alt");
                $this->assertMatchesRegularExpression('#width="1080" height="605"#', $img, "$path has intrinsic size (no layout shift)");
            }
        }
    }

    public function test_pdf_links_open_in_a_new_tab_safely_and_names_are_shown(): void
    {
        $list = CaseStudy::where('is_active', 1)->get();
        $html = $this->html('/client-case-studies');
        $this->assertSame($list->count(), preg_match_all('#<a href="https://datamysite\.com/(?:public/[^"]+\.pdf|jetour-g700-car-display-dubai-airport-case-study)" target="_blank" rel="noopener"#', $html));
        foreach ($list as $c) {
            $this->assertStringContainsString('<span>' . e($c->name) . '</span> x <span>DataMySite Marketing</span>', $html, $c->name);
        }
    }
}
