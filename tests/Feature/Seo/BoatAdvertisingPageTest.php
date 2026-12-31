<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /transit-media/boat-advertising: the boat SEO edit pack (database rows) plus the owner rules for rebuilt service pages. */
class BoatAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/transit-media/boat-advertising';

    private const DESCRIPTION = 'Boat advertising in Dubai from AED 25,000. LED boats, boat branding and yacht advertising in Dubai Marina, JBR and the Palm, with permits handled.';

    private const OLD = [
        '/ad-to-sea-advertising-dubai-trends', '/ad-to-sea-visibility-boat-ads-dubai', '/marine-advertising-agency-dubai',
        '/datamysite-introduces-its-own-floating-advertising-boat-in-dubai', '/boat-advertising-dubai-creative-branding-on-water',
    ];

    public function test_meta_headings_prices_and_one_table(): void
    {
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));

        $this->assertSame('Boat Advertising Dubai: Yacht, LED & Marine Ads | Prices', $text($x->query('//title')->item(0)));
        $this->assertSame(self::DESCRIPTION, $x->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $x->query('//h1')->length);
        $this->assertSame('Boat Advertising in Dubai', $text($x->query('//h1')->item(0)));

        $h2 = [];
        foreach ($x->query('//main//h2') as $node) {
            $h2[] = $text($node);
        }
        $expected = [
            'What Is Boat Advertising in Dubai?', 'Why Choose Boat Advertising in Dubai?', 'Types of Boat Advertising in Dubai',
            'Yacht Advertising in Dubai', 'Boat Advertising Cost in Dubai', 'Boat Advertising vs Billboards: Which Is Better?',
            'Ad to Sea in Dubai: Routes for Advertising on the Water', 'When to Run a Boat Campaign in Dubai',
            'Marine Advertising in Dubai: Permits and Rules', 'Our Own Advertising Boat in Dubai', 'How to Book a Boat Ad',
            'How to Design an Ad for a Boat', 'Creative Branding on Water: Campaign Ideas', 'Industries That Benefit from Boat Advertising',
            'Examples of Boat Campaigns in Dubai', 'How to Choose a Boat Advertising Company in Dubai',
            'Why Choose DataMySite Marketing for Boat Advertising?', 'FAQs',
        ];
        $this->assertSame($expected, array_values(array_intersect($h2, $expected)), 'brief sections in the brief order');

        $main = $text($x->query('//main')->item(0));
        foreach (['from AED 25,000 per campaign', 'from AED 30,000 per campaign', 'from AED 60,000 a month', 'from AED 350,000 a month', 'AED 25 per square foot', 'For Dubai Holding we branded a boat'] as $needle) {
            $this->assertStringContainsString($needle, $main);
        }
        $this->assertStringNotContainsString('DMS', $main);
        $this->assertStringNotContainsString('Benefits of Advertising on the Dubai Sea Route', $main);
        $this->assertSame(1, $x->query('//main//table')->length, 'only the price table');
    }

    public function test_links_faqs_and_schema(): void
    {
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));

        foreach ([
            '/book-floating-billboard-advertising-dubai', '/event-marketing/corporate-events', '/influencer-marketing',
            '/digital-advertising/hotel-digital-screens-advertising', '/outdoor-advertising/billboards-advertising',
            '/outdoor-advertising', '/transit-media/tram-advertising', '/how-much-does-led-screen-advertising-cost-in-dubai-2026', '/taxi-ads-dubai-roi-guide',
        ] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length, "link: $path");
        }
        foreach (self::OLD as $old) {
            $this->assertSame(0, $x->query('//a[contains(@href, "' . $old . '")]')->length, "no link to a redirected post: $old");
        }

        $blocks = [];
        foreach ($x->query('//script[@type="application/ld+json"]') as $node) {
            $json = json_decode($node->textContent, true);
            $this->assertNotNull($json, 'JSON-LD parses');
            if (isset($json['@type']) && is_string($json['@type'])) {
                $blocks[$json['@type']][] = $json;
            }
        }
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $blocks[$type] ?? [], $type);
        }
        $this->assertSame(self::DESCRIPTION, $blocks['Service'][0]['description']);
        $this->assertEquals(25000, $blocks['Service'][0]['offers']['priceSpecification']['minPrice']);

        $visible = [];
        foreach ($x->query('//main//*[contains(@class,"sv2-faq")]//h3') as $node) {
            $visible[] = trim(preg_replace('/\s+/u', ' ', $node->textContent));
        }
        $this->assertCount(20, $blocks['FAQPage'][0]['mainEntity']);
        $this->assertSame(array_column($blocks['FAQPage'][0]['mainEntity'], 'name'), $visible);
    }

    public function test_the_old_boat_posts_redirect_here(): void
    {
        foreach (self::OLD as $old) {
            $response = $this->get($old);
            $response->assertStatus(301);
            $this->assertStringEndsWith(self::PATH, $response->headers->get('Location'), $old);
        }
    }
}
