<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/billboards-advertising/abu-dhabi: the billboard edit pack's Abu Dhabi landing page (database rows). */
class BillboardsAbuDhabiPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/billboards-advertising/abu-dhabi';

    private const SECTIONS = ['How Billboards Work in Abu Dhabi', 'Types of Billboards in Abu Dhabi', 'Billboard Locations in Abu Dhabi',
        'Billboard Advertising Cost in Abu Dhabi', 'Abu Dhabi or Dubai: Where Should Your First Billboard Go?', 'How to Get a Billboard Permit in Abu Dhabi',
        'How to Design a Billboard for Abu Dhabi Roads', 'How We Run Your Abu Dhabi Billboard', 'Speak With Our Abu Dhabi Planning Team'];

    private function text($node): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));
    }

    public function test_meta_h1_and_sections_follow_the_brief(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));

        $this->assertSame('Billboard Advertising Abu Dhabi | Unipoles From AED 25,000', $this->text($xpath->query('//title')->item(0)));
        $this->assertSame('Billboard advertising in Abu Dhabi from AED 25,000 a month for a unipole. Corniche, E11, Yas Island and Mussafah, with permits, printing and photos handled.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Billboard Advertising in Abu Dhabi', $this->text($xpath->query('//h1')->item(0)));
        foreach (self::SECTIONS as $h) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $h . '"]')->length, "H2: $h");
        }
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(self::PRODUCTION . self::PATH, $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
        $this->assertStringNotContainsString('DMS', $this->text($xpath->query('//main')->item(0)));
    }

    public function test_prices_tables_and_no_developer_notes(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $rows = fn (string $class) => array_map(fn ($r) => $this->text($r), iterator_to_array($xpath->query('//main//*[contains(@class,"' . $class . '")]//tbody/tr')));

        $cost = implode(' | ', $rows('sv2-bad-cost'));
        foreach (['from 15,000 a month', 'from 20,000 a month', 'from 25,000 a month', 'from 30,000 a month', 'from 75,000 for 4 weeks', 'from AED 15,000', 'from AED 45,000'] as $price) {
            $this->assertStringContainsString($price, $cost, $price);
        }
        $this->assertCount(8, $rows('sv2-bad-cost'), '5 prices and 3 plans');
        $this->assertCount(4, $rows('sv2-bad-versus'), 'Abu Dhabi or Dubai');

        $main = $this->text($xpath->query('//main')->item(0));
        foreach (['outdooradvertisinguae', 'digitalspacedive', 'Do not publish', 'NEW:'] as $note) {
            $this->assertStringNotContainsString($note, $main, "developer note: $note");
        }
    }

    public function test_the_links_in_the_brief(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        foreach ([
            'types of billboards' => '/types-of-billboards',
            'Unipoles' => '/outdoor-advertising/unipoles',
            'Bridge banners' => '/outdoor-advertising/bridge-banners',
            'Hoardings' => '/outdoor-advertising/billboards-advertising/hoarding',
            'Building wraps' => '/outdoor-advertising/billboards-advertising/building-wraps',
            'outdoor advertising in Abu Dhabi' => '/outdoor-advertising/abu-dhabi',
            'Abu Dhabi advertising rate guide' => '/abu-dhabi-advertising-costs-2026-rate-guide',
            'billboard advertising in Dubai' => '/outdoor-advertising/billboards-advertising',
        ] as $words => $path) {
            $a = $xpath->query('//main//section[contains(@class,"sv2-bad-")]//a[normalize-space(.)="' . $words . '"]');
            $this->assertSame(1, $a->length, "link: $words");
            $this->assertStringEndsWith($path, $a->item(0)->getAttribute('href'));
        }
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]/p//a')->length, 'no links in the intro');
    }

    public function test_schema_has_one_service_one_faqpage_with_15_questions_and_the_breadcrumb(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $faq = $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'];
        $this->assertCount(15, $faq);
        $visible = array_map(fn ($n) => $this->text($n), iterator_to_array($this->xpath($html)->query('//main//h3[ancestor::*[contains(@class,"faq")]] | //main//*[contains(@class,"faq-title")]')));
        foreach ($faq as $q) {
            $this->assertContains($q['name'], $visible, 'question on the page: ' . $q['name']);
        }
        $this->assertSame(['Home', 'Outdoor Advertising', 'Billboard Advertising', 'Abu Dhabi'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
        $this->assertSame('Billboard Advertising in Abu Dhabi', $jsonLd->firstWhere('@type', 'Service')['name']);
    }

    public function test_map_photos_icons_and_page_lists(): void
    {
        $this->assertContains('billboards-abu-dhabi', config('v2.fast_pages'));
        $this->assertContains('billboards-abu-dhabi', config('v2.quiet_marquee'));
        $this->assertSame('billboards-abu-dhabi', \App\Models\Services::where('slug', 'abu-dhabi')->whereHas('parent', fn ($q) => $q->where('slug', 'billboards-advertising'))->first()->page_key);

        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $this->assertSame(6, $xpath->query('//main//section[contains(@class,"sv2-bad-locations")]//article[contains(@class,"sv2-loc-card")]')->length);
        $this->assertSame(6, $xpath->query('//main//section[contains(@class,"sv2-bad-locations")]//button[@data-loc-pick]')->length);
        foreach ($xpath->query('//main//section[contains(@class,"sv2-bad-locations")]//img') as $img) {
            $this->assertSame('lazy', $img->getAttribute('loading'));
            $this->assertMatchesRegularExpression('#\.webp\?v=\d+$#', $img->getAttribute('src'));
            $this->assertNotSame('', $img->getAttribute('alt'));
        }

        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $this->assertSame([], array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons'])), 'every icon must be in bi-v2.css');
    }

    public function test_the_outdoor_abu_dhabi_page_links_here_and_shows_the_same_unipole_price(): void
    {
        $xpath = $this->xpath($this->html('/outdoor-advertising/abu-dhabi', self::PRODUCTION));
        $this->assertGreaterThanOrEqual(1, $xpath->query('//main//a[substring(@href, string-length(@href) - 32) = "/billboards-advertising/abu-dhabi"]')->length);
        $main = $this->text($xpath->query('//main')->item(0));
        $this->assertStringContainsString('Unipoles start from AED 25,000 a month.', $main);
        $this->assertStringContainsString('AED 25,000 a month for a unipole on the Corniche or the E11', $main);
    }
}
