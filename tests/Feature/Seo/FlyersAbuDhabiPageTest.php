<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/flyers-distribution/abu-dhabi: the SEO brief (database rows) under the Flyers Distribution page. */
class FlyersAbuDhabiPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/flyers-distribution/abu-dhabi';

    public function test_the_brief_renders_with_one_h1_and_its_sections(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Flyer Distribution Abu Dhabi | Door to Door & Hand to Hand', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Flyer and leaflet distribution in Abu Dhabi: Khalifa City, Al Reem Island, MBZ City, Yas Island and more. Permit handled, GPS tracked delivery.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Flyer Distribution in Abu Dhabi', $text($xpath->query('//h1')->item(0)));
        // The hero is the brief's intro under the H1 and nothing else (no extra sub-line of our own).
        $heroParas = $xpath->query('//*[contains(@class,"sv2-hero-body")]/p');
        $this->assertSame(1, $heroParas->length, 'hero: only the brief intro paragraph under the H1');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-sub")]')->length, 'hero: no sub-line');
        $this->assertSame("Flyer distribution in Abu Dhabi puts your offer in the hands of residents across the capital's villa communities and island towers. We plan the areas, handle the Abu Dhabi permit, and deliver door to door or hand to hand, with a GPS report for every run.", $text($heroParas->item(0)));
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]/p//a')->length, 'hero: no links in the intro');
        $note = $xpath->query('//main//section[contains(@class,"sv2-fad-how")]//p[contains(@class,"sv2-fad-how-note")]');
        $this->assertSame('We run every Abu Dhabi campaign the same way as our flyer distribution in Dubai, with the same GPS report.', $text($note->item(0)));
        $this->assertSame('flyer distribution in Dubai', $text($xpath->query('.//a', $note->item(0))->item(0)));
        foreach (['Areas we cover in Abu Dhabi', 'Door to door and hand to hand flyer distribution in Abu Dhabi', 'Abu Dhabi permit',
                  'Cost of flyer distribution in Abu Dhabi', 'Running Dubai and Abu Dhabi together', 'Flyer distribution in Abu Dhabi: FAQs'] as $h) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $h . '"]')->length, "H2: $h");
        }
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//main//img[@alt="Door to door flyer distribution in Abu Dhabi"]')->length);

        $links = [
            'flyer distribution in Dubai' => '/outdoor-advertising/flyers-distribution',
            'best areas for flyer distribution' => '/best-areas-flyer-distribution-uae',
            'flyer distribution cost guide' => '/flyer-distribution-cost-in-dubai-2026-rates-and-response-guide',
            'flyer distribution in Sharjah' => '/outdoor-advertising/flyers-distribution/sharjah',
            'flyer distribution service' => '/outdoor-advertising/flyers-distribution',
        ];
        foreach ($links as $words => $path) {
            $a = $xpath->query('//main//a[normalize-space(.)="' . $words . '"]');
            $this->assertSame(1, $a->length, "link: $words");
            $this->assertStringEndsWith($path, $a->item(0)->getAttribute('href'));
        }

        $main = $text($xpath->query('//main')->item(0));
        $this->assertStringNotContainsString('DMS', $main);
        $own = ''; foreach ($xpath->query('//main//section[contains(@class,"sv2-fad-") or @id="hv2-cta" or @id="flyer-abu-dhabi-faqs"]') as $s) { $own .= $text($s) . ' '; }
        $this->assertNotSame('', $own);
        $this->assertDoesNotMatchRegularExpression('/[–—]/u', $own, 'no dashes in this page\'s own copy');
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_schema_has_service_for_abu_dhabi_one_faqpage_and_the_four_level_breadcrumb(): void
    {
        $jsonLd = collect($this->jsonLd($this->html(self::PATH, self::PRODUCTION)));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('Abu Dhabi', $jsonLd->firstWhere('@type', 'Service')['areaServed']['name']);
        $faq = $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'];
        $this->assertSame(['Do you do flyer distribution in Abu Dhabi?', 'Do I need a permit for flyers in Abu Dhabi?', 'How much does flyer distribution cost in Abu Dhabi?', 'Can you deliver to villas in Khalifa City?'], array_column($faq, 'name'));
        $this->assertSame(['Home', 'Outdoor Advertising', 'Flyers Distribution', 'Abu Dhabi'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }

    public function test_layout_pieces_the_image_and_the_icons_are_in_place(): void
    {
        $this->assertContains('flyers-abu-dhabi', config('v2.fast_pages'));
        $this->assertContains('flyers-abu-dhabi', config('v2.quiet_marquee'));
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);

        $this->assertSame(6, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//article[contains(@class,"sv2-fad-area")]')->length, 'six areas on the coverage stage');
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//a[normalize-space(.)="best areas for flyer distribution"]')->length, 'compare link sits in the areas header');
        // Coverflow slider (service-areas-v2.js): one open button per card, prev/next, six dots, a live counter, no extra buttons or modal.
        $this->assertSame(6, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//button[contains(@class,"sv2-fad-open")]')->length, 'one slide button per area');
        $this->assertSame(6, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//*[contains(@class,"sv2-fad-dots")]/button')->length, 'six dots');
        $this->assertSame(2, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//button[@data-fad-nav]')->length, 'prev and next');
        $this->assertSame(1, $xpath->query('//main//*[contains(@class,"sv2-fad-count")][@aria-live="polite"]')->length, 'live counter');
        $this->assertSame(0, $xpath->query('//main//section[contains(@class,"sv2-fad-areas")]//*[contains(@class,"sv2-fad-toggle") or contains(@class,"sv2-fad-go") or @id="sv2-fad-modal"]')->length, 'no grid toggle, no reach-and-rates button, no modal');
        $this->assertSame(1, $xpath->query('//script[contains(@src,"service-areas-v2")]')->length, 'coverflow script loaded once');
        $this->assertIntroPinned();
        $this->assertSame(3, $xpath->query('//main//section[contains(@class,"sv2-fad-how")]//article[contains(@class,"sv2-fad-lane")]')->length, 'three lanes: door to door, towers, hand to hand');
        $this->assertSame(3, $xpath->query('//main//section[contains(@class,"sv2-fad-permit")]//*[contains(@class,"sv2-fad-lane-chip")]')->length, 'Dubai, Sharjah and Abu Dhabi chips');
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fad-cost")]//aside[contains(@class,"sv2-fad-panel")]//*[@data-sv2-open="sv2-quote-modal"]')->length, 'the quote button opens the shared modal');
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fad-cost")]//table')->length, 'the one table sits in the cost section');
        $this->assertSame(3, $xpath->query('//main//section[contains(@class,"sv2-fad-both")]//*[contains(@class,"sv2-fad-node")]')->length, 'one quote, one report, same tracking codes');

        $img = $xpath->query('//main//img[@alt="Door to door flyer distribution in Abu Dhabi"]')->item(0);
        $this->assertSame('lazy', $img->getAttribute('loading'));
        $this->assertMatchesRegularExpression('#\.webp\?v=\d+$#', $img->getAttribute('src'), 'versioned WebP');
        $this->assertNotSame('', $img->getAttribute('width'));
        $this->assertNotSame('', $img->getAttribute('height'));
        $this->assertStringContainsString('-w480.webp', $img->getAttribute('srcset'));

        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css (a missing glyph draws an empty tile)');
    }

    public function test_other_abu_dhabi_pages_keep_working_and_staging_is_noindex(): void
    {
        $this->page('/outdoor-advertising/abu-dhabi')->assertOk();
        $this->page('/seo-services/abu-dhabi')->assertOk();
        $this->assertStringContainsString('noindex', $this->html(self::PATH, self::STAGING));
        $this->assertSame('flyers-abu-dhabi', \App\Models\Services::where('slug', 'abu-dhabi')->whereHas('parent', fn ($q) => $q->where('slug', 'flyers-distribution'))->first()->page_key);
    }

    /** The areas coverflow spin-in intro (service-areas-v2.js + service-v2.css) must keep its pieces. */
    private function assertIntroPinned(): void
    {
        $js = file_get_contents(public_path('assets/js/service-areas-v2.js'));
        foreach (['.animate(', "fill: 'backwards'", 'duration: 2400', 'prefers-reduced-motion', 'rotateZ', 'IntersectionObserver'] as $needle) {
            $this->assertStringContainsString($needle, $js, "intro needs {$needle}");
        }
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-fad-areas.is-intro', $css);
        $this->assertStringContainsString(':not(.ready) .sv2-fad-board { visibility: hidden; }', $css);
        $this->assertStringContainsString('.sv2-fad-controls.show', $css);
    }
}
