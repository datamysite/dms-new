<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/flyers-distribution/sharjah: the SEO brief (database rows) under the Flyers Distribution page. */
class FlyersSharjahPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/flyers-distribution/sharjah';

    public function test_the_brief_renders_with_one_h1_and_its_sections(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Flyer Distribution in Sharjah | Door to Door & Hand to Hand', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Flyer and leaflet distribution in Sharjah: Al Nahda, Al Majaz, Al Taawun, Muwaileh and more. Permit included, GPS tracked, from AED 1,500.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Flyer Distribution in Sharjah', $text($xpath->query('//h1')->item(0)));
        // The hero is the brief's intro under the H1 and nothing else (no extra sub-line of our own).
        $heroParas = $xpath->query('//*[contains(@class,"sv2-hero-body")]/p');
        $this->assertSame(1, $heroParas->length, 'hero: only the brief intro paragraph under the H1');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-sub")]')->length, 'hero: no sub-line');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]/p//a')->length, 'hero intro has no links (brief)');
        $this->assertSame("Flyer distribution in Sharjah gets your offer to families and commuters in the emirate's busiest residential areas. We deliver door to door to apartments and villas, hand out flyers at busy streets and malls, and handle the Sharjah permit for you. Every run is GPS tracked, so you can see which buildings and streets we covered.", $text($heroParas->item(0)));
        foreach (['Areas we cover in Sharjah', 'Door to door and hand to hand flyer distribution in Sharjah', 'Sharjah permit', 'Cost of flyer distribution in Sharjah',
                  'Why brands add Sharjah to their Dubai campaigns', 'Flyer distribution in Sharjah: FAQs'] as $h) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $h . '"]')->length, "H2: $h");
        }
        $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="How to choose a flyer distribution company in Sharjah"]')->length, 'H3 under the why section');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(1, $xpath->query('//main//img[@alt="Door to door flyer distribution in Sharjah"]')->length);

        $links = [
            'flyer distribution in Dubai' => '/outdoor-advertising/flyers-distribution',
            'best areas for flyer distribution' => '/best-areas-flyer-distribution-uae',
            'flyer distribution cost guide' => '/flyer-distribution-cost-in-dubai-2026-rates-and-response-guide',
            'flyer distribution in Abu Dhabi' => '/outdoor-advertising/flyers-distribution/abu-dhabi',
            'flyer distribution service' => '/outdoor-advertising/flyers-distribution',
        ];
        foreach ($links as $words => $path) {
            $a = $xpath->query('//main//a[normalize-space(.)="' . $words . '"]');
            $this->assertSame(1, $a->length, "link: $words");
            $this->assertStringEndsWith($path, $a->item(0)->getAttribute('href'));
        }

        $main = $text($xpath->query('//main')->item(0));
        $this->assertStringNotContainsString('DMS', $main);
        $own = ''; foreach ($xpath->query('//main//section[contains(@class,"sv2-fsh-") or contains(@class,"sv2-fad-areas") or @id="hv2-cta" or @id="flyer-sharjah-faqs"]') as $s) { $own .= $text($s) . ' '; }
        $this->assertNotSame('', $own);
        $this->assertDoesNotMatchRegularExpression('/[–—]/u', $own, 'no dashes in this page\'s own copy');
        $this->assertMatchesRegularExpression('/AED 1,500/', $own);
        // Owner decision 2026-12-23: on this page the prices are exactly as in the brief (no "approx.").
        $this->assertStringContainsString('Flyer distribution in Sharjah starts from AED 1,500 for 5,000 flyers (AED 300 per 1,000), with the permit and GPS tracking included. Hand to hand is priced per promoter day. The price will depend on the number of flyers and the location.', $own);
        $this->assertStringContainsString('It starts from AED 1,500 for 5,000 flyers. The price will depend on the number of flyers and the location.', $main);
        $this->assertStringNotContainsStringIgnoringCase('approx. AED', $own);
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_schema_has_service_for_sharjah_one_faqpage_and_the_four_level_breadcrumb(): void
    {
        $jsonLd = collect($this->jsonLd($this->html(self::PATH, self::PRODUCTION)));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('Sharjah', $jsonLd->firstWhere('@type', 'Service')['areaServed']['name']);
        $faq = $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'];
        $this->assertSame(['Do you do flyer distribution in Sharjah?', 'Is the Sharjah permit included?', 'How much does flyer distribution cost in Sharjah?', 'Can you run Dubai and Sharjah together?'], array_column($faq, 'name'));
        $this->assertSame(['Home', 'Outdoor Advertising', 'Flyers Distribution', 'Sharjah'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }

    public function test_layout_pieces_the_image_and_the_icons_are_in_place(): void
    {
        $this->assertContains('flyers-sharjah', config('v2.fast_pages'));
        $this->assertContains('flyers-sharjah', config('v2.quiet_marquee'));
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);

        // Each section has its own layout (owner rule: no identical UX between sections).
        // Areas use the same coverflow UX as the Abu Dhabi page (sv2-fad-* markup + service-areas-v2.js).
        $areas = '//main//section[contains(@class,"sv2-fad-areas")]';
        $this->assertSame(6, $xpath->query($areas . '//article[contains(@class,"sv2-fad-area")]')->length, 'six area cards');
        $this->assertSame(6, $xpath->query($areas . '//button[contains(@class,"sv2-fad-open")]')->length, 'one slide button per area');
        $this->assertSame(6, $xpath->query($areas . '//*[contains(@class,"sv2-fad-dots")]/button')->length, 'six dots');
        $this->assertSame(2, $xpath->query($areas . '//button[@data-fad-nav]')->length, 'prev and next');
        $this->assertSame(1, $xpath->query('//main//*[contains(@class,"sv2-fad-count")][@aria-live="polite"]')->length, 'live counter');
        $this->assertSame(1, $xpath->query('//script[contains(@src,"service-areas-v2")]')->length, 'coverflow script loaded once');
        $this->assertIntroPinned();
        $this->assertSame(1, $xpath->query($areas . '//a[normalize-space(.)="best areas for flyer distribution"]')->length);
        $this->assertSame(2, $xpath->query('//main//section[contains(@class,"sv2-fsh-how")]//div[contains(concat(" ",@class," ")," sv2-fsh-pane ")]')->length, 'two panes: door to door, hand to hand');
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fsh-how")]//p[contains(@class,"sv2-fsh-both")]')->length);
        $this->assertStringContainsString('We run it the same way as our flyer distribution in Dubai, with the same GPS report.', $xpath->query('//main//section[contains(@class,"sv2-fsh-how")]//p[contains(@class,"sv2-fsh-both")]')->item(0)->textContent);
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fsh-permit")]//div[contains(concat(" ",@class," ")," sv2-fsh-band ")]')->length, 'permit is one ticket');
        $this->assertSame(3, $xpath->query('//main//section[contains(@class,"sv2-fsh-cost")]//div[contains(concat(" ",@class," ")," sv2-fsh-metric ")]')->length, 'cost metrics');
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-fsh-cost")]//*[@data-sv2-open="sv2-quote-modal"]')->length, 'the quote button opens the shared modal');
        $this->assertSame(3, $xpath->query('//main//section[contains(@class,"sv2-fsh-why")]//span[contains(@class,"sv2-fsh-stop")]')->length, 'one quote, one schedule, one GPS report');
        $this->assertSame(4, $xpath->query('//main//section[contains(@class,"sv2-fsh-why")]//div[contains(concat(" ",@class," ")," sv2-fsh-tile ")]')->length, 'four checklist questions');

        $img = $xpath->query('//main//img[@alt="Door to door flyer distribution in Sharjah"]')->item(0);
        $this->assertSame('lazy', $img->getAttribute('loading'));
        $this->assertMatchesRegularExpression('#\.webp\?v=\d+$#', $img->getAttribute('src'), 'versioned WebP');
        $this->assertNotSame('', $img->getAttribute('width'));
        $this->assertNotSame('', $img->getAttribute('height'));
        $this->assertStringContainsString('-w480.webp', $img->getAttribute('srcset'));
        $this->assertLessThan(150 * 1024, filesize(public_path('assets/img/flyers-sharjah/flyers-sharjah-w960.webp')));

        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css (a missing glyph draws an empty tile)');

        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $block = substr($css, strpos($css, 'Flyer distribution in Sharjah (database sections'));
        $this->assertStringNotContainsString('backdrop-filter', $block);
        $this->assertStringContainsString('prefers-reduced-motion', $block);
        $this->assertStringContainsString('.hv2-asleep .sv2-fsh-check', $block, 'the endless glass float pauses off screen');
    }

    public function test_other_sharjah_pages_keep_working_and_staging_is_noindex(): void
    {
        $this->page('/outdoor-advertising/sharjah')->assertOk();
        $this->page('/outdoor-advertising/flyers-distribution/abu-dhabi')->assertOk();
        $this->assertStringContainsString('noindex', $this->html(self::PATH, self::STAGING));
        $this->assertSame('flyers-sharjah', \App\Models\Services::where('slug', 'sharjah')->whereHas('parent', fn ($q) => $q->where('slug', 'flyers-distribution'))->first()->page_key);
        $this->assertSame('outdoor-sharjah', \App\Models\Services::where('slug', 'sharjah')->whereHas('parent', fn ($q) => $q->where('slug', 'outdoor-advertising'))->first()->page_key);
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
