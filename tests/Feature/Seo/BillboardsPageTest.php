<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /outdoor-advertising/billboards-advertising (service 16): SEO rebuild in the hub design (DB rows), then the SEO edit pack of 29 December 2026
 * (prices written "from AED" as the brief does). Pins the brief's checklist so a later section edit cannot silently undo it.
 */
class BillboardsPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/billboards-advertising';

    public function test_one_h1_and_only_h2_h3_section_headings(): void
    {
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        $h1 = $x->query('//h1');
        $this->assertSame(1, $h1->length, 'exactly one H1');
        $this->assertSame('Billboard Advertising Dubai', trim($h1->item(0)->textContent));
        $this->assertSame(0, $x->query('//main//h4')->length, 'no H4 section headings left (the old page used H4)');
        foreach (['How Billboard Advertising in Dubai Works', 'Your Billboard Advertising Agency in Dubai', 'Billboard Advertising Locations in Dubai',
                  'Billboard Sizes and Prices in Dubai', 'Speak With Our Planning Team', 'Billboard Advertising Dubai FAQs',
                  'Types of Billboards You Can Book', 'LED Billboard Advertising in Dubai', 'Billboard Advertising Across the UAE', 'How to Compare Billboard Advertising Companies'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
    }

    public function test_prices_follow_the_edit_pack(): void
    {
        $html = $this->html(self::PATH);
        foreach (['100 per sq. metre', 'Average monthly cost', 'since 2010', 'Dubai Municipality and RTA paperwork', 'Billboard Advertising Company in Dubai'] as $old) {
            $this->assertStringNotContainsString($old, $html, "old text: $old");
        }
        $x = $this->xpath($html);
        $cells = fn (int $col) => array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query('//section[contains(@class,"sv2-prices") and not(contains(@class,"sv2-bbd-led"))]//tbody//td[' . $col . ']')));
        $this->assertSame(['Unipole, secondary road', 'Construction hoarding', 'Roadside LED billboard', 'Bridge banner, one side', 'Wallscape',
            'Unipole, Sheikh Zayed Road service road', 'Unipole, prime Sheikh Zayed Road', 'Rooftop billboard'], $cells(1));
        $this->assertSame(['12,000', '20,000', '25,000', '40,000', '40,000', '45,000', '80,000', 'Quoted per site'], $cells(3));
        $led = array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query('//section[contains(@class,"sv2-bbd-led")]//tbody//td[2]')));
        $this->assertSame(['From AED 25,000 a month', 'From AED 30,000 a month', 'From AED 80,000 a month'], $led);
        $main = $x->query('//main')->item(0)->textContent;
        $this->assertSame(0, preg_match('/approx\. (avg\. )?AED/i', $main), 'the edit pack writes "from AED"');
        $this->assertStringNotContainsString('DMS', $main);
    }

    public function test_edit_pack_sections_and_links(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(10, $x->query('//section[contains(@class,"sv2-bbd-types")]//li//h3')->length);
        $this->assertSame(3, $x->query('//section[contains(@class,"sv2-bbd-uae")]//li/h3/a')->length);
        $this->assertSame(5, $x->query('//section[contains(@class,"sv2-bbd-compare")]//ol/li')->length);
        foreach (['/outdoor-advertising/unipoles', '/outdoor-advertising/bridge-banners', '/outdoor-advertising/billboards-advertising/hoarding',
            '/outdoor-advertising/billboards-advertising/wallscapes', '/outdoor-advertising/billboards-advertising/building-wraps', '/transit-media/truck-advertising',
            '/book-floating-billboard-advertising-dubai', '/outdoor-advertising/human-billboards', '/types-of-billboards', '/digital-advertising/dooh-advertising',
            '/billboard-advertising-on-sheikh-zayed-road-the-ultimate-guide', '/digital-advertising/elevator-advertising',
            '/al-khail-road-e311-and-al-ittihad-road-advertising-2026-rates', '/how-much-does-billboard-advertising-cost-in-dubai',
            '/how-much-does-unipole-advertising-cost-in-dubai-in-2026', '/large-format-hoardings-dubai-marina', '/outdoor-advertising/billboards-advertising/abu-dhabi',
            '/outdoor-advertising/sharjah', '/outdoor-advertising/ajman', '/client-case-studies'] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length, "link: $path");
        }
        $this->assertSame(0, $x->query('//main//div[contains(@class,"head-para-service")]//p//a')->length, 'no link in the intro');
    }

    public function test_hub_and_home_quote_the_same_unipole_prices(): void
    {
        // staging host: on the live host, head snippet #12 still carries the old FAQPage locally (rollout: delete that block)
        $hub = $this->html('/outdoor-advertising', self::STAGING);
        $x = $this->xpath($hub);
        $rows = [];
        foreach ($x->query('//table[contains(@class,"sv2-price-table")]//tbody/tr') as $tr) {
            $td = $x->query('./td', $tr);
            $rows[trim($td->item(0)->textContent)] = trim($td->item(1)->textContent);
        }
        $this->assertSame('12,000 a month', $rows['Unipole, secondary roads']);
        $this->assertSame('80,000 a month', $rows['Unipole, premium Sheikh Zayed Road']);
        $this->assertSame('70,000 a month', $rows['Digital unipole']);
        $this->assertSame('80,000 a month', $rows['Bridge or street hoarding, Dubai Marina']);
        $this->assertCount(8, $rows, 'the "main highways" row is gone');
        $this->assertStringContainsString('A unipole on a secondary road averages approx. AED 12,000 a month, and a premium Sheikh Zayed Road position averages approx. AED 80,000 a month.', $hub);
        $answer = 'It depends on the format and the road. On average, a lamp post route costs approx. AED 10,000 a month, a secondary road unipole approx. AED 12,000 and a premium Sheikh Zayed Road unipole approx. AED 80,000. Production and permits are added on top.';
        foreach (['/outdoor-advertising' => $hub, '/' => $this->html('/', self::STAGING)] as $path => $html) {
            $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
            $found = collect($faq['mainEntity'])->firstWhere('name', 'How much does outdoor advertising cost in Dubai?');
            $this->assertSame($answer, $found['acceptedAnswer']['text'] ?? null, "$path FAQ schema");
            $this->assertStringContainsString($answer, $this->xpath($html)->query('//main')->item(0)->textContent, "$path visible FAQ");
        }
    }

    public function test_structured_data_keeps_service_local_business_breadcrumbs_and_eighteen_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertCount(18, $faq['mainEntity'], 'the 18 FAQs of the edit pack');
        $this->assertSame('How much does it cost to advertise on a billboard in Dubai?', $faq['mainEntity'][0]['name']);
        $this->assertSame('A billboard in Dubai costs from AED 12,000 a month on a secondary road. LED billboards start from AED 25,000 and prime Sheikh Zayed Road unipoles from AED 80,000. Printing, installation and permits are added.', $faq['mainEntity'][0]['acceptedAnswer']['text']);
        $visible = array_map(fn ($n) => trim($n->textContent), iterator_to_array($this->xpath($html)->query('//main//h3[contains(@class,"faq")]|//main//*[contains(@class,"faq")]//h3')));
        foreach ($faq['mainEntity'] as $q) $this->assertStringContainsString($q['name'], implode("\n", $visible), 'schema question is visible');
        $service = collect($this->jsonLd($html))->firstWhere('@type', 'Service');
        $this->assertSame('LocalBusiness', $service['provider']['@type'] ?? null, 'LocalBusiness is kept (as the Service provider)');
        $crumbs = collect($this->jsonLd($html))->firstWhere('@type', 'BreadcrumbList');
        $this->assertSame(['Home', 'Outdoor Advertising', 'Billboard Advertising'], array_column($crumbs['itemListElement'], 'name'));
    }

    public function test_hero_quote_line_and_canonical(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com/outdoor-advertising/billboards-advertising"', $html);
        $this->assertStringNotContainsString('class="sv2-hero-ctas"', $html, 'no hero buttons');
        $this->assertStringNotContainsString('class="sv2-hero-chips"', $html, 'no hero badges');
        $this->assertStringContainsString('Get a Quote in 60 Minutes →</a> · <a href="https://api.whatsapp.com/', $html);
    }
    public function test_images_below_the_hero_are_lazy_webp_with_size_and_alt(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        foreach ($x->query('//main//section[contains(@class,"sv2-bbd-how") or contains(@class,"sv2-bbd-agency") or contains(@class,"sv2-bb-locations")]//img') as $img) {
            $src = $img->getAttribute('src');
            $this->assertStringContainsString('.webp', $src, "WebP: $src");
            $this->assertSame('lazy', $img->getAttribute('loading'), "lazy: $src");
            $this->assertNotSame('', $img->getAttribute('width') . $img->getAttribute('height'), "size: $src");
            $this->assertNotSame('', trim($img->getAttribute('alt')), "alt: $src");
        }
    }

    public function test_locations_use_the_hub_map_block_with_nine_areas(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $sec = $x->query('//section[contains(@class,"sv2-bb-locations") and @data-sv2-locations]');
        $this->assertSame(1, $sec->length, 'locations use the same map block as /outdoor-advertising');
        $this->assertSame(1, $x->query('.//div[contains(@class,"sv2-loc-map") and @data-leaflet-js]', $sec->item(0))->length);
        $cards = iterator_to_array($x->query('.//article[contains(@class,"sv2-loc-card") and @data-lat and @data-lng and @data-loc]', $sec->item(0)));
        $titles = array_map(fn ($n) => trim($x->query('.//h3', $n)->item(0)->textContent), $cards);
        $this->assertSame(['Sheikh Zayed Road', 'Downtown Dubai', 'Business Bay', 'Airport Road and DXB', 'Dubai Marina Rooftops',
            'JBR and Bluewaters', 'DMCC and JLT', 'Jumeirah Beach Road', 'Al Khail Road, E311 and Al Barsha'], $titles);
        $this->assertSame(9, $x->query('.//button[@data-loc-pick]', $sec->item(0))->length, 'one button per area (close markers overlap)');
    }

    /** PageSpeed "improve image delivery": phones must not download the 1000-1600 px originals */
    public function test_section_images_serve_small_responsive_files(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $imgs = $x->query('//section[contains(@class,"sv2-bbd-how") or contains(@class,"sv2-bb-locations")]//img');
        $this->assertSame(10, $imgs->length, 'road photo + 9 location cards');
        foreach ($imgs as $img) {
            $files = [$img->getAttribute('src')];
            foreach (array_filter(explode(',', $img->getAttribute('srcset'))) as $c) $files[] = trim(explode(' ', trim($c))[0]);
            foreach ($files as $u) {
                $this->assertMatchesRegularExpression('#-w(480|720|960)\.webp\?v=\d+$#', $u);
                $file = public_path(preg_replace('#^.*?/public/|\?.*$#', '', $u));
                $this->assertFileExists($file);
                $this->assertLessThan(150 * 1024, filesize($file), basename($file));
            }
        }
    }

    public function test_quote_author_has_enough_contrast_on_the_dark_band(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-planner-quote cite { color: #f29c90; }', $css);
    }

    public function test_fast_page_uses_only_subset_icons(): void
    {
        $this->assertContains('billboards-advertising', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('id="v2-icons"', $html);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css');
    }
}
