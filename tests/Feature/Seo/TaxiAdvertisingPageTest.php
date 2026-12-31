<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/* Taxi advertising SEO edit pack (6 service pages, the taxi vs bus blog, 13 redirected posts). */
class TaxiAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const MAIN = '/transit-media/taxi-advertising';

    /* path => [H1, meta title must contain, visible FAQ count] */
    private const PAGES = [
        self::MAIN => ['Taxi Advertising', 'Taxi', 20],
        self::MAIN . '/red-taxi' => ['Red Taxi Advertising in Dubai', 'Red Taxi', 12],
        self::MAIN . '/red-airport-taxi' => ['Red Airport Taxi Advertising in Dubai', 'Airport Taxi', 12],
        self::MAIN . '/abu-dhabi-taxi' => ['Abu Dhabi Taxi Advertising', 'Abu Dhabi', 12],
        self::MAIN . '/blue-taxi' => ['Blue Taxi Advertising in Dubai', 'Blue Taxi', 12],
        self::MAIN . '/pink-taxi' => ['Pink Taxi Advertising in Dubai', 'Pink Taxi', 12],
    ];

    private const REDIRECTED = [
        'taxi-advertising-in-dubai-how-dms-drives-your-brand-across-the-city',
        'taxi-advertising-in-dubai-targeting-passengers-and-road-users',
        'taxi-ads-in-dubai-mobile-billboards-that-work-24-7',
        'why-taxi-ads-are-the-most-underrated-outdoor-media-in-dubai',
        'moving-messages-how-taxi-ads-capture-dubais-urban-audience',
        'how-moving-taxi-ads-help-brands-stay-top-of-mind-in-dubai',
        'top-benefits-of-taxi-advertising-in-a-busy-city-like-dubai',
        'city-coverage-brand-visibility-taxi-ad-solutions',
        'why-taxi-advertising-in-dubai-is-a-smart-local-branding-move',
        'taxi-advertising-in-dubai-how-dms-turns-daily-rides-into-daily-impressions',
        'targeted-advertising-opportunities-taxi-ads-available-here',
        'airport-taxi-advertising-dubai-reach-travelers-easily',
        'taxi-advertising-roi-dubai-cost-results',
    ];

    private function text($node): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $node->textContent)));
    }

    public function test_the_six_pages_render_the_new_copy_prices_and_schema(): void
    {
        foreach (self::PAGES as $path => [$h1, $inTitle, $faqs]) {
            $html = $this->html($path, self::PRODUCTION);
            $x = $this->xpath($html);
            $main = $this->text($x->query('//main')->item(0));

            $this->assertSame(1, $x->query('//h1')->length, "$path: one H1");
            $this->assertStringContainsString($h1, $this->text($x->query('//h1')->item(0)), $path);
            $this->assertStringContainsString($inTitle, $this->text($x->query('//title')->item(0)), $path);
            $this->assertStringContainsString('from AED', $main, $path);
            $this->assertStringContainsString('The price will depend on', $main, $path);
            $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $main, "$path: brand name");
            $this->assertStringNotContainsString('AED 4,000', $main, "$path: old full wrap price");
            $this->assertSame(1, $x->query('//main//table')->length, "$path: one table per page");

            $questions = array_map(fn ($n) => $this->text($n), iterator_to_array($x->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]')));
            $this->assertCount($faqs, $questions, "$path: FAQs");
            $this->assertSame(3, $x->query('//section[contains(@class,"hv2-blogs")]//a[contains(@class,"hv2-blog")]')->length, "$path: guide cards");

            $types = [];
            $schemaQuestions = [];
            foreach ($x->query('//script[@type="application/ld+json"]') as $script) {
                $json = json_decode($script->textContent, true);
                $this->assertIsArray($json, "$path: JSON-LD parses");
                foreach ($json['@graph'] ?? [$json] as $node) {
                    $types[] = $node['@type'] ?? '';
                    if (($node['@type'] ?? '') === 'FAQPage') {
                        $schemaQuestions = array_column($node['mainEntity'], 'name');
                    }
                }
            }
            foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
                $this->assertSame(1, count(array_keys($types, $type, true)), "$path: one $type");
            }
            $this->assertSame($questions, $schemaQuestions, "$path: FAQ schema matches the page");

            foreach (self::REDIRECTED as $slug) {
                $this->assertSame(0, preg_match('#/' . preg_quote($slug, '#') . '(?![a-z0-9-])#', $html), "$path links to redirected /$slug");
            }
        }
    }

    public function test_the_taxi_vs_bus_post_is_rewritten_with_matching_faq_schema_and_cards(): void
    {
        $html = $this->html('/taxi-ads-vs-bus-ads-in-dubai-which-works-best-for-your-brand', self::PRODUCTION);
        $x = $this->xpath($html);

        $this->assertSame('Taxi Ads vs Bus Ads in Dubai: Cost, Reach & Results 2027', $this->text($x->query('//title')->item(0)));
        foreach (['The short answer', 'Taxi Ads vs Bus Ads: FAQs', 'from AED 25,000 per bus a month', 'Two examples'] as $expected) {
            $this->assertStringContainsString($expected, html_entity_decode($html), $expected);
        }
        $this->assertStringContainsString('"@type": "FAQPage"', $html);
        $this->assertSame(10, substr_count($html, '"@type": "Question"'));
        $this->assertStringContainsString('dubai-bus-branding-best-routes-for-high-traffic-exposure', $html);
        $this->assertStringNotContainsString('why-taxi-ads-are-the-most-underrated', $html);
    }

    public function test_each_old_post_is_one_301_hop_to_a_kept_page(): void
    {
        foreach (self::REDIRECTED as $slug) {
            $response = $this->get(self::PRODUCTION . '/' . $slug);
            $response->assertStatus(301);
            $target = parse_url($response->headers->get('Location'), PHP_URL_PATH);
            $this->assertMatchesRegularExpression('#^/(transit-media/taxi-advertising(/red-airport-taxi)?|taxi-ads-dubai-roi-guide)$#', $target, $slug);
            $this->get(self::PRODUCTION . $target)->assertOk();
        }
    }
}
