<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/abu-dhabi: the SEO team's brief (database rows) plus the owner rules for rebuilt service pages. */
class OutdoorAbuDhabiPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/abu-dhabi';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Outdoor Advertising Abu Dhabi: Sites, Rates & Permits', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Outdoor advertising in Abu Dhabi. Unipoles from AED 25,000 a month, bridge banners, lamp posts and mall media. Sites, permits and photos in one plan.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Outdoor Advertising in Abu Dhabi', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            'Abu Dhabi Is Not a Bigger Dubai',
            'Why Brands Book Abu Dhabi Through DataMySite Marketing',
            'Outdoor Formats We Book in Abu Dhabi',
            'Where Your Outdoor Ads Can Run in Abu Dhabi',
            'Matching the Plan to What You Need',
            'What We\'ve Learned Planning in Abu Dhabi',
            'Outdoor Advertising Cost in Abu Dhabi',
            'Permits and Approvals in Abu Dhabi',
            'Speak With Our Abu Dhabi Planning Team',
            'What Our Clients Say',
            'Outdoor Advertising in Abu Dhabi: Your Questions',
            'Plan Your Abu Dhabi Campaign',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[contains(normalize-space(.), "' . $heading . '")]')->length, "H2: $heading");
        }
        foreach (['Abu Dhabi Island', 'Al Reem and Al Maryah Island', 'Yas Island', 'Saadiyat Island', 'Khalifa City, MBZ City and Shakhbout City', 'Mussafah and KEZAD', 'Main Highways', 'Al Ain'] as $area) {
            $this->assertSame(1, $xpath->query('//main//article[contains(@class,"sv2-loc-card")]//h3[normalize-space(.)="' . $area . '"]')->length, "area: $area");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        foreach (['/outdoor-advertising/billboards-advertising/abu-dhabi', '/outdoor-advertising/unipoles', '/outdoor-advertising/bridge-banners', '/outdoor-advertising/lamp-post',
            '/outdoor-advertising/billboards-advertising/hoarding', '/outdoor-advertising/billboards-advertising/building-wraps',
            '/outdoor-advertising/billboards-advertising/wallscapes', '/outdoor-advertising/flyers-distribution', '/outdoor-advertising/human-billboards', '/outdoor-advertising'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }

        $main = $xpath->query('//main')->item(0)->textContent;
        $this->assertStringNotContainsString('DMS', $main);
        $this->assertDoesNotMatchRegularExpression('/[–—]/u', preg_replace('/\s+/u', ' ', $xpath->query('//main//section[@id="hv2-process" or @id="hv2-cta" or contains(@class,"sv2-ad-")]')->item(0)->textContent));
        /* the campaigns row is off until two Abu Dhabi campaigns exist */
        $this->assertSame(0, $xpath->query('//main//section[@id="hv2-cases"]')->length);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Outdoor advertising', $service['serviceType']);
        $this->assertSame('Abu Dhabi', $service['areaServed'][0]['name']);
        $this->assertCount(17, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity']);
        $this->assertSame(['Home', 'Outdoor Advertising', 'Abu Dhabi'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
    }

    public function test_the_seo_page_with_the_same_name_still_works_and_staging_is_noindex(): void
    {
        $this->page('/seo-services/abu-dhabi')->assertOk();
        $this->assertStringContainsString('noindex', $this->html(self::PATH, self::STAGING));
    }

    public function test_no_small_label_headings_and_the_process_is_a_flip_book(): void
    {
        config(['v2.process_book' => true]);
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $this->assertSame(0, $x->query('//main//*[contains(@class,"hv2-eyebrow")]')->length, 'owner: no label lines above headings');
        $spreads = $x->query('//main//div[@data-sv2-book]//article[contains(@class,"sv2-bk-spread")]');
        $this->assertSame(4, $spreads->length);
        foreach (['Brief', 'Plan and quote', 'Permits and print', 'Live and reporting'] as $i => $title) {
            $this->assertSame($title, trim($x->query('.//div[contains(@class,"sv2-bk-text")]/h3', $spreads->item($i))->item(0)->textContent));
        }
    }

    public function test_the_menu_links_to_the_real_url_and_the_slug_url_redirects(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $this->assertStringContainsString('href="/outdoor-advertising/abu-dhabi"', $html, 'header menu link');
        $this->assertStringNotContainsString('/outdoor-advertising/outdoor-abu-dhabi', $html, 'the services slug must never be a link');
        $this->get('/outdoor-advertising/outdoor-abu-dhabi')->assertStatus(301)->assertRedirect(url('/outdoor-advertising/abu-dhabi'));
        $this->assertSame('outdoor-abu-dhabi', \App\Models\Services::outdoorCity('abu-dhabi', \App\Models\Services::where('slug', 'outdoor-advertising')->value('id'))->page_key);
    }
}
