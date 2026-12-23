<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /outdoor-advertising/flyers-distribution: the SEO brief of 2026-12-23 (database rows) and the reworked layout. */
class FlyersDistributionPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/outdoor-advertising/flyers-distribution';

    public function test_the_brief_renders_with_the_new_h1_prices_links_and_guides(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Flyer Distribution company in Dubai', $text($xpath->query('//h1')->item(0)));
        $this->assertSame('Flyer distribution company in Dubai from AED 1,500 for 5,000 flyers. Door to door and hand to hand, with permit and GPS tracked delivery in one quote.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]/p//a')->length, 'hero intro has no links (brief)');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');

        // old prices are gone, new ones are there
        $plain = $text($xpath->query('//main')->item(0));
        $this->assertStringNotContainsString('0.24', $plain);
        $this->assertStringNotContainsString('AED 2,400', $plain);
        $this->assertStringContainsString('starts from AED 1,500 for 5,000 flyers', $plain);
        $this->assertStringContainsString('The minimum run is 5,000 flyers', $plain);
        $this->assertSame(1, $xpath->query('//table')->length, 'one table per page (the rate sheet)');
        $this->assertSame(5, $xpath->query('//table//tbody/tr')->length, 'five rate rows');

        $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="Corporate flyer distribution in DMCC, JLT and Business Bay"]')->length);
        foreach (['Door to Door, Hand to Hand and Event Distribution', 'Areas We Cover in Dubai, Sharjah and Abu Dhabi', 'Flyer Distribution Cost in Dubai', 'What Response to Expect'] as $h) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $h . '"]')->length, "H2: $h");
        }

        $links = [
            'real estate flyer distribution' => '/leaflet-distribution-for-real-estate-projects-in-dubai',
            'door to door flyers in Jumeirah' => '/flyers-distribution-in-jumeirah-reaching-dubais-elite-homes',
            'flyer distribution near Dubai Mall' => '/flyer-distribution-near-dubai-mall',
            'corporate flyer distribution in DMCC and JLT' => '/corporate-flyer-distribution-dmcc-jlt',
            'pamphlet vs flyer: which works better in Dubai' => '/pamphlet-vs-flyer-marketing-which-works-better-in-dubai',
            'Dubai Marina' => '/flyer-distribution-in-dubai-marina-reach-tourists-and-residents',
            'Jumeirah' => '/flyers-distribution-in-jumeirah-reaching-dubais-elite-homes',
            'Downtown' => '/flyer-distribution-near-dubai-mall',
            'See flyer distribution in Sharjah' => '/outdoor-advertising/flyers-distribution/sharjah',
            'See flyer distribution in Abu Dhabi' => '/outdoor-advertising/flyers-distribution/abu-dhabi',
            'best areas for flyer distribution' => '/best-areas-flyer-distribution-uae',
            'flyer distribution cost in Dubai' => '/flyer-distribution-cost-in-dubai-2026-rates-and-response-guide',
            'what is flyer distribution' => '/flyer-distribution-vs-digital-marketing-what-works-best',
            'flyer distribution companies compared' => '/top-door-to-door-flyer-distribution-companies-in-dubai',
            'lamp post advertising' => '/outdoor-advertising/lamp-post',
        ];
        foreach ($links as $words => $path) {
            $a = $xpath->query('//main//a[starts-with(normalize-space(.),"' . $words . '")]');
            $this->assertGreaterThanOrEqual(1, $a->length, "link: $words");
            $this->assertStringEndsWith($path, $a->item(0)->getAttribute('href'), "link target: $words");
        }
    }

    public function test_faq_answers_and_schema_match_the_brief(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $this->assertSame(1, substr_count($html, '"@type":"FAQPage"') + substr_count($html, '"@type": "FAQPage"'), 'one FAQPage');
        $this->assertStringContainsString('Flyer distribution starts from AED 1,500 for 5,000 flyers, with printing, the permit and GPS tracked delivery included.', $html);
        $this->assertStringNotContainsString('Schedule Your Appointment Today', $this->faqSchema($html), 'the closing CTA is not part of the FAQ schema');
        $this->assertMatchesRegularExpression('/"price":\s*"1500"/', $html, 'Service schema starting price');
        $this->assertMatchesRegularExpression('/"priceCurrency":\s*"AED"/', $html);
    }

    public function test_guide_cards_are_pinned_in_the_brief_order(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $order = ['flyer-distribution-cost-in-dubai-2026-rates-and-response-guide', 'best-areas-flyer-distribution-uae', 'flyer-distribution-in-dubai-marina-reach-tourists-and-residents',
                  'flyers-distribution-in-jumeirah-reaching-dubais-elite-homes', 'flyer-distribution-near-dubai-mall', 'leaflet-distribution-for-real-estate-projects-in-dubai'];
        $last = 0;
        foreach ($order as $slug) {
            $pos = strpos($html, 'class="hv2-blog"' . '', $last);
            $pos = strpos($html, '/' . $slug . '"', $last);
            $this->assertNotFalse($pos, "guide card: $slug");
            $this->assertGreaterThan($last, $pos);
            $last = $pos;
        }
    }

    private function faqSchema(string $html): string
    {
        return preg_match('/\{[^{}]*"@type":\s*"FAQPage".*?<\/script>/s', $html, $m) ? $m[0] : '';
    }
}
