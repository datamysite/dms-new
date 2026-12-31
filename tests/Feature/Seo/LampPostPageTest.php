<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /outdoor-advertising/lamp-post (service 52) and the lamp post sections of the city pages: "Lamp Post Advertising: SEO edit pack".
 * Pins the brief's headings, price set, FAQs, schema, meta, links and the 3 redirects. URL, H1 and canonical stay.
 */
class LampPostPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/lamp-post';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_and_the_briefs_headings(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $h1 = $x->query('//h1');
        $this->assertSame(1, $h1->length, 'exactly one H1');
        $this->assertSame('Lamppost Advertising in Dubai', trim($h1->item(0)->textContent));
        foreach (['What Is Lamppost Advertising?', 'Why Brands Book Lamp Posts in Dubai', 'What You Get When You Book Lamp Posts with DataMySite Marketing',
                  'Lamppost Advertising Formats', 'Roads and Areas We Book', 'How Many Poles Your Campaign Needs', 'Lamp Post Advertising Cost in Dubai',
                  'Lamp Posts or Billboards?', 'How We Run Your Lamp Post Campaign', 'Lamp Post Advertising Permits and Rules in Dubai',
                  'Artwork That Works on a Lamp Post', 'How to Measure a Lamp Post Campaign', 'How to Choose a Lamppost Advertising Agency in Dubai',
                  'Lamppost Advertising Across the UAE', 'Lamp Post Advertising FAQs'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        foreach (['Who gets the most from lamp post ads?', 'What size is a lamp post banner in Dubai?', 'Sheikh Zayed Road (SZR) lamppost advertising',
                  'What a lamp post campaign costs in total', 'What changes the price', 'Official permit fees'] as $h3) {
            $this->assertSame(1, $x->query('//main//h3[normalize-space(.)="' . $h3 . '"]')->length, "H3: $h3");
        }
    }

    public function test_section_order_follows_the_brief(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $ids = array_map(fn ($n) => $n->getAttribute('id'), iterator_to_array($x->query('//main//div[@data-sv2-legacy]')));
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-lp-what-is', 'sv2-why-brands-book-lamp-posts', 'sv2-why-dms-for-lamp-posts', 'sv2-lamp-post-formats',
            'sv2-lamp-post-roads-and-areas', 'sv2-how-many-lamp-posts', 'sv2-lamp-post-advertising-cost-in-dubai', 'sv2-lamp-posts-or-billboards',
            'sv2-how-a-lamp-post-campaign-runs', 'sv2-lp-permits', 'sv2-lamp-post-artwork-and-uae-coverage', 'sv2-lp-measure', 'sv2-lp-agency', 'sv2-lp-uae',
            'sv2-lamp-post-case-studies', 'sv2-what-our-clients-say', 'sv2-lamp-post-quote-cta'], array_values(array_filter($ids)));
    }

    public function test_one_price_set(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['from AED 300 per pole a month', 'from AED 400 per pole a month', 'from AED 500 per pole a month',
            'from AED 600 per unit a month', 'from AED 4,000 per unit a month', 'from AED 80 per banner'],
            $this->cells($x, '//section[contains(@class,"sv2-lamp-cost")]//table//tbody//td[1]'));
        $this->assertSame(5, $x->query('//ul[contains(@class,"sv2-lp-plans")]/li')->length, 'five sample plans');
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['Approx. avg.', 'AED 2,000 per pole', 'AED 4,800', 'AED 40,000', 'AED 120 per banner', 'DMS '] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text: $old");
        }
        $this->assertStringContainsString('are our starting prices for 2027', $main);
    }

    public function test_structured_data_and_twenty_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        foreach (['FAQPage', 'Service', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $types[$type] ?? 0, "one $type block");
        }
        $ld = collect($this->jsonLd($html));
        $this->assertSame('300', $ld->firstWhere('@type', 'Service')['offers']['price']);
        $faq = $ld->firstWhere('@type', 'FAQPage');
        $this->assertCount(20, $faq['mainEntity']);
        $this->assertSame('How much does lamp post advertising cost in Dubai?', $faq['mainEntity'][0]['name']);
        $this->assertSame('Do you offer lamppost advertising in Abu Dhabi and Sharjah?', $faq['mainEntity'][19]['name']);
        $this->assertSame(['Home', 'Outdoor Advertising', 'Lamp Post'], array_column($ld->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }

    public function test_meta_canonical_links_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Lamppost Advertising Dubai | Lamp Post Banners from AED 300</title>', $html);
        $x = $this->xpath($html);
        foreach (['/outdoor-advertising/abu-dhabi', '/outdoor-advertising/sharjah', '/outdoor-advertising/ajman', '/outdoor-advertising/bridge-banners',
                  '/how-to-measure-outdoor-advertising-roi-for-dubai-brands'] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//a[contains(@href,"' . $path . '")]')->length, "link: $path");
        }
        $this->assertSame(0, $x->query('//a[contains(@href,"how-much-does-lamp-post-advertising-cost-in-dubai-2026")]')->length);
        $this->assertSame(1, $x->query('//main//button[@data-sv2-open="sv2-quote-modal" and normalize-space(.)="Get My Route Plan"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Lamp Post" and ancestor::form[@data-sv2-lead]]')->length);
    }

    public function test_city_pages_carry_their_lamp_section_and_link_back(): void
    {
        foreach (['abu-dhabi' => ['ad', 'from AED 8,000 a month'], 'sharjah' => ['sh', 'from AED 5,000 a month'], 'ajman' => ['aj', 'from AED 1,500 per unit a month']] as $city => [$key, $price]) {
            $x = $this->xpath($this->html("/outdoor-advertising/$city"));
            $section = $x->query("//main//div[@id='sv2-$key-lamp-posts']");
            $this->assertSame(1, $section->length, "$city: lamp section");
            $this->assertStringContainsString($price, $section->item(0)->textContent, "$city: price");
            $this->assertSame(1, $x->query(".//a[contains(@href,'" . self::PATH . "')]", $section->item(0))->length, "$city: link to the main page");
        }
    }

    public function test_the_three_old_posts_redirect_to_the_page(): void
    {
        foreach (['how-much-does-lamp-post-advertising-cost-in-dubai-2026', 'lamp-post-advertising-dubai-2026-costs-locations', 'benefits-of-lamppost-advertising-in-dubai'] as $slug) {
            $this->get("/$slug")->assertStatus(301)->assertRedirect(url(self::PATH));
        }
    }

    public function test_fast_page_uses_only_subset_icons(): void
    {
        $this->assertContains('lamp-post', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $this->assertSame([], array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons'])), 'every icon on this page must be in bi-v2.css');
    }
}
