<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/ajman: the SEO team's brief (database rows) plus the owner rules for rebuilt service pages. */
class OutdoorAjmanPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/ajman';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Outdoor Advertising Ajman: Billboards from AED 8,000', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Outdoor advertising in Ajman: roadside billboards from AED 8,000 a month, unipoles, lamp posts and taxis. Best locations, prices, permits and quick answers.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Outdoor Advertising in Ajman', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            'Small Emirate, Big Daily Traffic',
            'Why Brands Plan Ajman With DataMySite Marketing',
            'Outdoor Formats Available in Ajman',
            'Where to Advertise in Ajman',
            'Where to Start for Your Goal',
            'What Ajman Has Taught Us',
            'Outdoor Advertising Cost in Ajman',
            'Permits for Outdoor Ads in Ajman',
            'Plan Ajman With Our Team',
            'What Our Clients Say',
            'Outdoor Advertising Ajman: FAQs',
            'Start Your Ajman Campaign',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[contains(normalize-space(.), "' . $heading . '")]')->length, "H2: $heading");
        }
        foreach (['Al Nuaimiya', 'Al Rashidiya', 'Al Jurf', 'Ajman Corniche and Al Zorah', 'Al Ittihad Road link',
            'Sheikh Mohammed bin Zayed Road (E311) and Emirates Road (E611)', 'Ajman Industrial Area, Free Zone and Port', 'Masfout'] as $area) {
            $this->assertSame(1, $xpath->query('//main//article[contains(@class,"sv2-loc-card")]//h3[normalize-space(.)="' . $area . '"]')->length, "area: $area");
        }
        $this->assertSame(8, $xpath->query('//main//*[@data-sv2-locations]//*[@data-loc and @data-lat and @data-lng]')->length, 'one map marker per area');

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        foreach (['/outdoor-advertising/billboards-advertising', '/outdoor-advertising/unipoles', '/outdoor-advertising/bridge-banners', '/outdoor-advertising/lamp-post',
            '/outdoor-advertising/billboards-advertising/hoarding', '/outdoor-advertising/billboards-advertising/building-wraps',
            '/outdoor-advertising/billboards-advertising/wallscapes', '/outdoor-advertising/flyers-distribution', '/outdoor-advertising/human-billboards',
            '/outdoor-advertising/abu-dhabi', '/outdoor-advertising/sharjah', '/digital-advertising/dooh-advertising', '/outdoor-advertising'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }

        $this->assertStringNotContainsString('DMS', $xpath->query('//main')->item(0)->textContent);
        /* the page's own sections carry no dashes (the shared reviews slider is not ours to edit) */
        $own = implode(' ', array_map($text, iterator_to_array($xpath->query('//main//section[contains(@class,"sv2-aj") or @id="hv2-process" or @id="ajman-faqs" or @id="hv2-cta"]'))));
        $this->assertNotSame('', $own);
        $this->assertDoesNotMatchRegularExpression('/[–—]/u', $own);
        $this->assertSame(0, $xpath->query('//main//section[@id="hv2-cases"]')->length, 'campaigns row is off until two Ajman campaigns exist');

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Outdoor advertising', $service['serviceType']);
        $this->assertSame('Ajman', $service['areaServed'][0]['name']);
        $this->assertCount(17, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity']);
        $this->assertSame(['Home', 'Outdoor Advertising', 'Ajman'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_hub_and_sibling_city_pages_link_here(): void
    {
        foreach (['/outdoor-advertising', '/outdoor-advertising/abu-dhabi', '/outdoor-advertising/sharjah'] as $from) {
            $x = $this->xpath($this->html($from, self::PRODUCTION));
            $this->assertGreaterThan(0, $x->query('//main//a[contains(@href,"/outdoor-advertising/ajman")]')->length, "link from $from");
        }
    }

    public function test_staging_is_noindex(): void
    {
        $this->assertStringContainsString('noindex', $this->html(self::PATH, self::STAGING));
    }

    public function test_the_process_is_a_flip_book(): void
    {
        config(['v2.process_book' => true]);
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $this->assertSame(0, $x->query('//main//*[contains(@class,"hv2-eyebrow")]')->length, 'owner: no label lines above headings');
        $spreads = $x->query('//main//div[@data-sv2-book]//article[contains(@class,"sv2-bk-spread")]');
        $this->assertSame(4, $spreads->length);
        foreach (['Tell us the goal', 'Choose your sites', 'Permits and print', 'Live and reported'] as $i => $title) {
            $this->assertSame($title, trim($x->query('.//div[contains(@class,"sv2-bk-text")]/h3', $spreads->item($i))->item(0)->textContent));
        }
    }

    public function test_the_menu_links_to_the_real_url_and_the_slug_url_redirects(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $this->assertStringContainsString('href="/outdoor-advertising/ajman"', $html, 'header menu link');
        $this->assertStringNotContainsString('/outdoor-advertising/outdoor-ajman', $html, 'the services slug must never be a link');
        $this->get('/outdoor-advertising/outdoor-ajman')->assertStatus(301)->assertRedirect(url('/outdoor-advertising/ajman'));
    }
}
