<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * The open-book / notepad process block: App\Support\ProcessBook builds it from the stored step cards when
 * config('v2.process_book') is on (assets/{css,js}/book-v2.*). Pins the copy, which must not change.
 */
class OutdoorProcessBookTest extends TestCase
{
    use CrawlsPages;

    /** every page with a process section; their drawings are in app/Support/process-art.php */
    private const PAGES = [
        'outdoor-advertising', 'outdoor-advertising/billboards-advertising', 'outdoor-advertising/billboards-advertising/building-wraps',
        'outdoor-advertising/billboards-advertising/hoarding', 'outdoor-advertising/billboards-advertising/wallscapes', 'outdoor-advertising/billboards-advertising/abu-dhabi',
        'outdoor-advertising/bridge-banners', 'outdoor-advertising/flyers-distribution', 'outdoor-advertising/lamp-post', 'outdoor-advertising/unipoles',
        'transit-media', 'transit-media/airline-advertising', 'transit-media/airport-advertising', 'transit-media/airport-advertising/dubai-airport',
        'transit-media/airport-advertising/sharjah-airport', 'transit-media/airport-advertising/indian-airport',
        'celebrity-marketing', 'celebrity-marketing/bollywood-celebrities', 'celebrity-marketing/sport-personalities',
        'digital-advertising', 'influencer-marketing', 'public-relations-pr-coverage', 'whatsapp-marketing',
        'creative-and-cgi-advertising', 'whatsapp-marketing/whatsapp-chatbot', 'digital-advertising/elevator-advertising', 'transit-media/metro-ads/dooh-in-metro',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['v2.process_book' => true]);
    }

    public function test_every_process_page_keeps_its_step_copy_and_labels_drawings_from_it(): void
    {
        foreach (self::PAGES as $path) {
            $x = $this->xpath($this->html('/' . $path));
            $spreads = $x->query('//div[@data-sv2-book]//article[contains(@class,"sv2-bk-spread")]');
            $this->assertGreaterThanOrEqual(4, $spreads->length, "$path: no book");
            $slug = basename($path);
            $row = \App\Models\ServiceSection::where('is_active', 1)->where('content', 'like', '%hv2-steps%')
                ->whereIn('service_id', \Illuminate\Support\Facades\DB::table('services as s')->leftJoin('services as p', 'p.id', '=', 's.parent_id')->where('s.slug', $slug)
                    ->when(str_contains($path, '/'), fn ($q) => $q->where('p.slug', basename(dirname($path))))->pluck('s.id'))->first();
            $this->assertNotNull($row, "$path: stored row keeps its step cards");
            $stored = html_entity_decode(strip_tags($row->content), ENT_QUOTES | ENT_HTML5);

            foreach ($spreads as $i => $spread) {
                $page = $x->query('./div[contains(@class,"sv2-bk-text")]', $spread)->item(0);
                $copy = '';
                foreach ($page->childNodes as $node) {
                    if (in_array($node->nodeName, ['h3', 'p'], true)) {
                        $this->assertStringContainsString(trim($node->textContent), $stored, "$path step " . ($i + 1));
                        $copy .= ' ' . mb_strtolower($node->textContent);
                    }
                }
                $art = $x->query('./div[contains(@class,"sv2-bk-art")]', $spread)->item(0);
                $this->assertSame('true', $art->getAttribute('aria-hidden'), $path);
                $this->assertDoesNotMatchRegularExpression('/\d/', $art->textContent, "$path: no made-up figures");
                foreach ($x->query('.//div[contains(@class,"sv2-ill-chip") or contains(@class,"sv2-ill-stamp") or contains(@class,"sv2-ill-done") or contains(@class,"sv2-ill-item")]|.//div[contains(@class,"sv2-ill-field")]/div[1]', $art) as $label) {
                    foreach (preg_split('/[^a-z]+/', mb_strtolower($label->textContent), -1, PREG_SPLIT_NO_EMPTY) as $word) {
                        if (strlen($word) < 3 || in_array($word, ['aed', 'held', 'the', 'and'], true)) {
                            continue;
                        }
                        $this->assertStringContainsString(substr($word, 0, 4), $copy, "$path step " . ($i + 1) . ": '$word' is not in the step's own words");
                    }
                }
            }
        }
    }

    public function test_text_after_the_steps_sits_outside_the_held_book(): void
    {
        $x = $this->xpath($this->html('/outdoor-advertising/unipoles'));
        $book = '//div[@id="sv2-how-a-unipole-campaign-runs"]';
        $this->assertSame(0, $x->query($book . '//p[contains(@class,"sv2-process-foot")]')->length, 'inside the wrapper the held book was scrolled over');
        $this->assertSame(1, $x->query($book . '/following-sibling::div[1][contains(@class,"sv2-bk-tailwrap")]//p[contains(@class,"sv2-process-foot")]')->length);
    }

    public function test_sections_sharing_a_row_with_the_book_stay_light(): void
    {
        $x = $this->xpath($this->html('/influencer-marketing'));
        $this->assertSame(1, $x->query('//div[@id="sv2-datamysite-influencer-marketing-services"]/section[not(contains(@class,"hv2-process"))]//h2')->length);

        $css = file_get_contents(public_path('assets/css/book-v2.css'));
        $this->assertStringContainsString('.sv2 .sv2-legacy:has([data-sv2-book]) > section:not(.hv2-process) { background: #fff !important; }', $css, 'dark text was on the green row background');
    }

    public function test_the_home_page_gets_the_book_with_its_own_copy(): void
    {
        $x = $this->xpath($this->html('/'));
        $section = '//div[contains(@class,"sv2-legacy")]/section[@id="hv2-process"]';
        $pages = $x->query($section . '//div[@data-sv2-book]//div[contains(@class,"sv2-bk-text")]');
        $this->assertSame(4, $pages->length);
        $this->assertSame('Brief and budget', trim($x->query('./h3', $pages->item(0))->item(0)->textContent));
        $this->assertSame('Live reporting', trim($x->query('./h3', $pages->item(3))->item(0)->textContent));
        $this->assertStringContainsString('assets/js/book-v2', $this->html('/'));

        config(['v2.process_book' => false]);
        $off = $this->html('/');
        $this->assertStringContainsString('hv2-step hv2-step--4', $off);
        $this->assertStringNotContainsString('book-v2', $off);
        $this->assertStringNotContainsString('sv2-legacy', $off);
    }

    public function test_the_switch_off_leaves_the_step_cards(): void
    {
        config(['v2.process_book' => false]);
        $html = $this->html('/outdoor-advertising');
        $this->assertStringContainsString('hv2-step hv2-step--1', $html);
        $this->assertStringNotContainsString('book-v2', $html);
    }

    private const STEPS = [
        '01' => ['Brief and planning', 'You tell us your audience, budget, dates and goal. We shortlist the sites that fit and send a costed plan, usually within 60 minutes.'],
        '02' => ['Availability and booking', 'We confirm live availability with the media owners, hold your preferred sites and lock the booking once you approve.'],
        '03' => ['Artwork and permits', "Our team adapts your artwork to each site's size and specs. We check it against the Dubai Municipality content guidelines, then submit it for approval through Mada Media. You do not have to deal with either."],
        '04' => ['Installation and reporting', 'We print, install and photograph every site with a date stamp. When the campaign ends, you get a short report showing what ran and where.'],
    ];

    public function test_the_section_copy_is_unchanged_and_bound_to_the_book_spreads(): void
    {
        $x = $this->xpath($this->html('/outdoor-advertising'));
        $section = '//*[@id="sv2-how-we-run-your-outdoor-campaign"]';
        $this->assertSame('Process', trim($x->query($section . '//span[contains(@class,"hv2-eyebrow")]')->item(0)->textContent));
        $this->assertSame('How We Run Your Outdoor Campaign', trim($x->query($section . '//h2')->item(0)->textContent));

        $pages = $x->query($section . '//div[@data-sv2-book]//article[contains(@class,"sv2-bk-spread")]/div[contains(@class,"sv2-bk-text")]');
        $this->assertSame(count(self::STEPS), $pages->length);
        foreach (array_keys(self::STEPS) as $i => $no) {
            $page = $pages->item($i);
            $this->assertSame((string) $no, $page->getAttribute('data-no'));
            $this->assertSame($no . ' / 04', $page->getAttribute('data-folio'));
            $this->assertSame(self::STEPS[$no][0], trim($x->query('./h3', $page)->item(0)->textContent));
            $this->assertSame(self::STEPS[$no][1], trim($x->query('./p', $page)->item(0)->textContent));
        }
    }

    public function test_illustrations_are_hidden_from_readers_and_invent_no_figures(): void
    {
        $x = $this->xpath($this->html('/outdoor-advertising'));
        $art = $x->query('//div[@data-sv2-book]//div[contains(@class,"sv2-bk-art")]');
        $this->assertSame(count(self::STEPS), $art->length);
        foreach ($art as $page) {
            $this->assertSame('true', $page->getAttribute('aria-hidden'), 'decoration, not page copy');
            $this->assertDoesNotMatchRegularExpression('/\d/', $page->textContent, 'no made-up prices, permit numbers or results');
        }
    }

    public function test_book_assets_load_only_where_the_block_is_used(): void
    {
        $hub = $this->html('/outdoor-advertising');
        $this->assertStringContainsString('assets/css/book-v2', $hub);
        $this->assertStringContainsString('assets/js/book-v2', $hub);
        $this->assertStringNotContainsString('book-v2', $this->html('/seo-services'));

        $manifest = json_decode(file_get_contents(public_path('assets/min-manifest.json')), true);
        foreach (['assets/css/book-v2.css', 'assets/js/book-v2.js'] as $asset) {
            $this->assertSame(md5(str_replace("\r", '', file_get_contents(public_path($asset)))), $manifest[$asset] ?? null, "$asset: run tools/build-assets.ps1");
        }
    }

    public function test_engine_rules_that_must_not_regress(): void
    {
        $js = file_get_contents(public_path('assets/js/book-v2.js'));
        $this->assertStringContainsString('limit(0, cy, W);', $js, 'top and bottom corners share one spine clamp');
        $this->assertStringContainsString('limit(0, H - cy, Math.sqrt(W * W + H * H));', $js);
        $this->assertStringContainsString('COMMIT = 0.35', $js, 'a release past 35% of the book completes the turn');
        $this->assertStringContainsString('CORNER = 80', $js, 'corners lift within 80 px');
        $this->assertDoesNotMatchRegularExpression("/addEventListener\\('(wheel|touchmove)'/", $js, 'page scrolling is never taken over');

        $this->assertStringContainsString("section.style.position = 'sticky'", $js, 'owner: the whole process section is held, then the pages turn');
        $this->assertStringContainsString("window.addEventListener('scroll', onScroll, { passive: true })", $js);
        $this->assertDoesNotMatchRegularExpression("/createElement\\('button'|el\\('button'/", $js, 'owner: no slider buttons');

        $css = file_get_contents(public_path('assets/css/book-v2.css'));
        $this->assertStringContainsString('touch-action: pan-y', $css);
        $this->assertStringContainsString('.sv2.sv2-bk-onscreen .hv2-top { opacity: 0 !important;', $css, 'the back-to-top button must not cover the book');
        $this->assertDoesNotMatchRegularExpression('/filter:\s*drop-shadow/', $css, 'a drop-shadow filter dropped desktop turns to 20-30 fps');
    }

    public function test_phones_get_the_top_bound_notepad(): void
    {
        $js = file_get_contents(public_path('assets/js/book-v2.js'));
        $this->assertStringContainsString('FOLD_X = 160, FOLD_Y = 8, FOLD_Z = 16', $js, 'owner: the sheet lifts out towards the reader, not away');
        $this->assertStringContainsString('PER_STEP = 0.8', $js, 'owner spec: 320vh scroll track for four cards, the same pace for five or six');
        $this->assertStringContainsString('!pinned || phone.matches || e.button !== 0', $js, 'phones are scroll only');

        $css = file_get_contents(public_path('assets/css/book-v2.css'));
        foreach (['width: min(86vw, 300px)', 'height: 360px', 'perspective: 1100px', 'overflow-x: clip', 'padding-top: 1rem'] as $rule) {
            $this->assertStringContainsString($rule, $css);
        }
        $this->assertStringContainsString('STRIPS = 12', $js, 'owner: the paper bends in 3D like a book page');
        $this->assertDoesNotMatchRegularExpression('/overflow(-x)?:\s*hidden[^}]*}\s*\.sv2[^{]*sv2-bk-host/', $css, 'hidden would break sticky');
    }
}
