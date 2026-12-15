<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class LocalSeoPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/seo-services/local-seo';

    public function test_local_seo_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('Local SEO Services in Dubai: Agency, Packages & Prices', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Local SEO agency in Dubai for Google Maps rankings, Business Profile, citations and reviews. Packages for small businesses across the UAE, with clear pricing.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Local SEO Services in Dubai', $text($xpath->query('//h1')->item(0)));

        foreach ([
            'Get Found by Customers Near You on Google Maps and Search',
            'Brands We Work With',
            'Local SEO in Dubai, Explained',
            'Your Local SEO Agency in Dubai',
            'Our Local SEO Services',
            'Local SEO Across Dubai and the UAE',
            'Who Needs Local SEO Services?',
            'Local SEO Services for Small Businesses in Dubai',
            'Local SEO Packages and Prices in Dubai',
            'How We Run Your Local SEO',
            'Speak With Our Local SEO Team',
            'Local SEO Results',
            'How to Choose a Local SEO Company in Dubai',
            'Local SEO Guides',
            'Local SEO Dubai FAQs',
            'Get Your Local SEO Plan',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }
        foreach ([
            'How Google Decides Who Ranks Locally', 'Why Local SEO Matters for Dubai Businesses',
            'Google Business Profile Optimization', 'Local and Location Based Keyword Research', 'Location Landing Pages',
            'Local Citations and Business Listings', 'Local Content in English and Arabic', 'Reviews and Reputation',
            'Affordable Local SEO Packages for Small Businesses', 'What Every Package Includes', 'What Changes the Price',
            'Audit and Plan', 'Profile and Listings', 'Pages, Content and Reviews', 'Ongoing Management and Reporting',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $heading . '"]')->length, "H3: $heading");
        }
        /* no H4/H5 left from the old page, and the old website-development block is gone */
        $this->assertSame(0, $xpath->query('//main//h4')->length);
        $this->assertStringNotContainsString('Don’t Settle for an Average Website', $html);
        $this->assertStringNotContainsString('GMB &amp; map rankings', $html);

        /* the eight business types are a plain list, not headings */
        $this->assertSame(8, $xpath->query('//main//ul[contains(@class,"sv2-ls-who-list")]/li')->length);
        $this->assertSame(0, $xpath->query('//main//ul[contains(@class,"sv2-ls-who-list")]//*[self::h2 or self::h3 or self::h4 or self::h5]')->length);

        /* links from the brief */
        $hrefs = collect($xpath->query('//main//a/@href'))->map(fn ($a) => $a->nodeValue)->all();
        $has = fn (string $end) => count(array_filter($hrefs, fn ($h) => str_ends_with($h, $end))) > 0;
        $this->assertTrue($has('/effective-local-seo-near-jlt-for-small-businesses'), 'JLT link');
        $this->assertTrue($has('/local-seo-services-that-help-small-businesses-grow'), 'guide link');
        $this->assertTrue($has('/seo-services/price-and-package'), 'packages link');
        $this->assertTrue($has('/seo-services/seo-audit'), 'audit link');
        $google = $xpath->query('//main//a[@href="https://support.google.com/business/answer/7091"]')->item(0);
        $this->assertNotNull($google);
        $this->assertSame('_blank', $google->getAttribute('target'));

        /* no em dash in the page's own copy; the Google review quotes keep theirs */
        foreach ($xpath->query('//main//div[@data-sv2-legacy and not(.//figure[contains(@class,"hv2-q")])]') as $row) {
            $this->assertStringNotContainsString('—', $row->textContent);
        }
        $this->assertStringContainsString('Nadia Al Farsi', $text($xpath->query('//main//figure[contains(@class,"hv2-q")]')->item(0)));
        $this->assertStringContainsString('Rated 5.0 on Google from', $text($xpath->query('//main')->item(0)));
        $this->assertSame(1, substr_count($text($xpath->query('//main')->item(0)), '(GMB)'));
        $this->assertStringNotContainsString('Google My Business', $html);

        /* three pinned guide cards */
        $cards = $xpath->query('//section[contains(@class,"hv2-blogs")]//div[contains(@class,"hv2-blog-grid")]/a');
        $slugs = ['local-seo-services-that-help-small-businesses-grow', 'local-seo-dubai-why-its-a-game-changer-for-small-businesses', 'effective-local-seo-near-jlt-for-small-businesses'];
        $this->assertSame(3, $cards->length);
        foreach ($slugs as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
        }

        /* ten FAQs equal to the FAQPage schema */
        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $answers = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $a) {
            $answers[] = $text($a);
        }
        $this->assertCount(10, $questions);
        $this->assertSame('What is local SEO and how is it different from regular SEO?', $questions[0]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Local SEO Services in Dubai', $service['name']);
        $this->assertSame('Local SEO', $service['serviceType']);
        $this->assertSame('AED', $service['offers']['priceCurrency']);
        $this->assertSame('2000', $service['offers']['lowPrice']);
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));

        /* owner rule: every price in the copy says "approx." */
        $copy = preg_replace('#<(select|script|style)\b.*?</\1>#is', ' ', $html);
        preg_match_all('/(approx\.\s+)?AED\s?[\d,]+/i', strip_tags($copy), $prices);
        $this->assertNotEmpty($prices[0]);
        $this->assertSame([], preg_grep('/^approx/i', $prices[0], PREG_GREP_INVERT), 'price without approx.');
    }
}
