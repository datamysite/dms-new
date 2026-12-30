<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/sharjah: the SEO team's brief (database rows) plus the owner rules for rebuilt service pages. */
class OutdoorSharjahPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/sharjah';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Outdoor Advertising Sharjah: Best Locations & Prices 2027', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Outdoor advertising in Sharjah from AED 20,000 a month for a unipole. See the best roads and areas, who you reach on each, prices, permits and answers.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Outdoor Advertising in Sharjah', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            "Where Dubai's Workforce Goes Home",
            'Why Brands Plan Sharjah With DataMySite Marketing',
            'Outdoor Formats Available in Sharjah',
            'The Sharjah Areas We Book Most',
            'Where to Start for Your Goal',
            'Sharjah Lessons From Our Campaigns',
            'Outdoor Advertising Cost in Sharjah',
            'Getting Approval in Sharjah',
            'Talk to Our Sharjah Planners',
            'What Our Clients Say',
            'Outdoor Advertising in Sharjah: FAQs',
            'Start Your Sharjah Campaign',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[contains(normalize-space(.), "' . str_replace('"', '', $heading) . '")]')->length, "H2: $heading");
        }
        foreach (['Al Nahda and Al Taawun', 'Al Wahda and King Faisal Streets', 'Al Majaz, Al Khan and Al Qasba', 'University City and Muwaileh', 'Aljada and Al Zahia',
            'Industrial Areas and the Airport Corridor', 'Emirates Road and Sheikh Mohammed bin Zayed Road', 'Khor Fakkan and Kalba'] as $area) {
            $this->assertSame(1, $xpath->query('//main//article[contains(@class,"sv2-loc-card")]//h3[normalize-space(.)="' . $area . '"]')->length, "area: $area");
        }
        $this->assertSame(8, $xpath->query('//main//*[@data-sv2-locations]//*[@data-loc and @data-lat and @data-lng]')->length, 'one map marker per area');
        $this->assertSame(1, $xpath->query('//main//*[@role="region" and @aria-label="Map of outdoor advertising areas in Sharjah"]')->length);

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        foreach (['/outdoor-advertising/billboards-advertising', '/outdoor-advertising/unipoles', '/outdoor-advertising/bridge-banners', '/outdoor-advertising/lamp-post',
            '/outdoor-advertising/billboards-advertising/hoarding', '/outdoor-advertising/billboards-advertising/building-wraps',
            '/outdoor-advertising/billboards-advertising/wallscapes', '/outdoor-advertising/flyers-distribution', '/outdoor-advertising/human-billboards',
            '/outdoor-advertising/abu-dhabi', '/digital-advertising/dooh-advertising', '/outdoor-advertising'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }

        $main = $xpath->query('//main')->item(0)->textContent;
        $this->assertStringNotContainsString('DMS', $main);
        /* the page's own sections (the shared reviews slider is not ours to edit) carry no dashes */
        $own = implode(' ', array_map($text, iterator_to_array($xpath->query('//main//section[contains(@class,"sv2-sh-") or @id="hv2-process" or @id="sharjah-faqs" or @id="hv2-cta"]'))));
        $this->assertNotSame('', $own);
        $this->assertDoesNotMatchRegularExpression('/[–—]/u', $own);
        $this->assertSame(0, $xpath->query('//main//section[@id="hv2-cases"]')->length, 'campaigns row is off until two Sharjah campaigns exist');

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Outdoor advertising', $service['serviceType']);
        $this->assertSame('Sharjah', $service['areaServed'][0]['name']);
        $this->assertCount(17, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity']);
        $this->assertSame(['Home', 'Outdoor Advertising', 'Sharjah'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_staging_is_noindex(): void
    {
        $this->assertStringContainsString('noindex', $this->html(self::PATH, self::STAGING));
    }

    public function test_no_label_headings_and_the_process_is_a_flip_book(): void
    {
        config(['v2.process_book' => true]);
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $this->assertSame(0, $x->query('//main//*[contains(@class,"hv2-eyebrow")]')->length, 'owner: no label lines above headings');
        $spreads = $x->query('//main//div[@data-sv2-book]//article[contains(@class,"sv2-bk-spread")]');
        $this->assertSame(4, $spreads->length);
        foreach (['Share the brief', 'Choose your sites', 'Approvals and production', 'Go live'] as $i => $title) {
            $this->assertSame($title, trim($x->query('.//div[contains(@class,"sv2-bk-text")]/h3', $spreads->item($i))->item(0)->textContent));
        }
    }

    public function test_the_menu_links_to_the_real_url_and_the_slug_url_redirects(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $this->assertStringContainsString('href="/outdoor-advertising/sharjah"', $html, 'header menu link');
        $this->assertStringNotContainsString('/outdoor-advertising/outdoor-sharjah', $html, 'the services slug must never be a link');
        $this->get('/outdoor-advertising/outdoor-sharjah')->assertStatus(301)->assertRedirect(url('/outdoor-advertising/sharjah'));
        $this->assertSame('outdoor-sharjah', \App\Models\Services::outdoorCity('sharjah', \App\Models\Services::where('slug', 'outdoor-advertising')->value('id'))->page_key);
    }
}
