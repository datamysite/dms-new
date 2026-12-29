<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /transit-media/metro-ads/dooh-in-metro: the Dec 2026 SEO brief (database rows) plus the owner rules for rebuilt service pages. */
class DoohInMetroPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/transit-media/metro-ads/dooh-in-metro';

    private const DESCRIPTION = 'DOOH in metro advertising in Dubai from approx. AED 5,000 a month. Run video ads on platform and concourse screens on the Red and Green Lines.';

    public function test_the_brief_renders_with_one_h1_ordered_headings_and_one_table(): void
    {
        $x = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));

        $this->assertSame('DOOH in Metro Advertising Dubai: Digital Station Screens', $text($x->query('//title')->item(0)));
        $this->assertSame(self::DESCRIPTION, $x->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $x->query('//h1')->length);
        $this->assertSame('DOOH Advertising in Dubai Metro', $text($x->query('//h1')->item(0)));

        $h2 = [];
        foreach ($x->query('//main//h2') as $node) {
            $h2[] = $text($node);
        }
        $expected = [
            'What Is DOOH in Dubai Metro?', 'DOOH in Metro Advertising Cost', 'Why Choose DOOH Advertising in Dubai Metro',
            'Types of DOOH Screens in Dubai Metro', 'What to Show on a Metro Screen', 'Best Metro Stations for DOOH Advertising',
            'Industries That Benefit from Metro DOOH Advertising', 'How We Run Your Metro DOOH Campaign', 'DOOH in Dubai Metro FAQs',
            'Plan Your Metro Screens With One Team',
        ];
        $this->assertSame($expected, array_values(array_intersect($h2, $expected)), 'brief sections in the brief order');

        $this->assertSame(1, $x->query('//main//table')->length);
        $this->assertSame(4, $x->query('//main//div[contains(@class,"sv2-dm-why-grid")]//h3')->length);
        $this->assertSame(5, $x->query('//main//div[contains(@class,"sv2-dm-screen-grid")]//h3')->length);
        $this->assertSame(5, $x->query('//main//ul[contains(@class,"sv2-dm-line")]/li')->length);
        $this->assertSame(7, $x->query('//main//ul[contains(@class,"sv2-dm-ind")]/li')->length);
        $this->assertSame(4, $x->query('//main//section[@id="hv2-cases"]//a[contains(@class,"hv2-case")]')->length, 'Nike, Oscar, Lenskart and AYS');
        foreach (['Advantages of DOOH', 'Future of Advertising', 'Partner with DataMySite', 'Interactive and Programmatic'] as $gone) {
            $this->assertStringNotContainsString($gone, $text($x->query('//main')->item(0)));
        }
        $this->assertStringNotContainsString('DMS', $text($x->query('//main')->item(0)));
        preg_match_all('/(?<!approx\. )AED [\d,]+ (?:a|per)\b/', $text($x->query('//main')->item(0)), $bare);
        $this->assertSame([], $bare[0], 'every price says approx.');
    }

    public function test_the_links_and_the_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $x = $this->xpath($html);

        foreach ([
            '/transit-media/metro-ads', '/how-much-does-metro-advertising-really-cost-in-dubai-2026', '/programmatic-dooh-advertising-dubai',
            '/the-secret-to-crafting-high-converting-dooh-ads-in-dubai', '/choosing-the-right-dooh-ads-locations-in-dubai-for-maximum-roi',
            '/digital-advertising/dooh-advertising', '/how-dooh-advertising-in-dubai-drives-unmatched-brand-visibility',
        ] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length, "link: $path");
        }

        /* anchor texts as the owner listed them */
        foreach (['Dubai Metro advertising options', 'Dubai Metro advertising cost guide', 'how programmatic DOOH works in Dubai',
            'designing DOOH ads', 'how to choose DOOH ad locations in Dubai', 'DOOH advertising in Dubai'] as $anchor) {
            $this->assertSame(1, $x->query('//main//a[normalize-space(.)="' . $anchor . '"]')->length, "anchor: $anchor");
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

        $visible = [];
        foreach ($x->query('//main//*[contains(@class,"sv2-faq")]//h3') as $node) {
            $visible[] = trim(preg_replace('/\s+/u', ' ', $node->textContent));
        }
        $this->assertCount(12, $blocks['FAQPage'][0]['mainEntity']);
        $this->assertSame(array_column($blocks['FAQPage'][0]['mainEntity'], 'name'), $visible);
    }

    public function test_the_metro_ads_page_links_back(): void
    {
        $x = $this->xpath($this->html('/transit-media/metro-ads'));
        $this->assertSame(1, $x->query('//main//a[normalize-space(.)="DOOH in metro advertising" and contains(@href, "/transit-media/metro-ads/dooh-in-metro")]')->length);
    }
}
