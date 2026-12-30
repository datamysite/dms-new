<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /digital-advertising as rebuilt from the owner brief (database rows of service "digital-advertising"). */
class DigitalAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising';

    private const FORMATS = [
        'OTT and Streaming Advertising' => '/digital-advertising/ott-advertising',
        'DOOH Screens' => '/digital-advertising/dooh-advertising',
        'Digital Unipoles' => '/digital-advertising/dooh-advertising/digital-unipole',
        'Elevator Screens' => '/digital-advertising/elevator-advertising',
        'Hotel Digital Screens' => '/digital-advertising/hotel-digital-screens-advertising',
        'Petrol Station Screens' => '/digital-advertising/dooh-advertising/petrol-station-digital-screen',
    ];

    private function text($node): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $node->textContent)));
    }

    public function test_meta_and_heading_order(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);

        $title = 'Digital Advertising Dubai & UAE: OTT, DOOH & Screen Ads';
        $description = 'Digital advertising in Dubai and the UAE: OTT, DOOH, unipole, elevator, hotel and petrol station screens. Approx rates and a costed plan in 60 minutes.';
        $this->assertSame($title, $this->text($xpath->query('//title')->item(0)));
        $this->assertSame($description, $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame($title, $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'));
        $this->assertSame($description, $xpath->query('//meta[@property="og:description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Digital Advertising in Dubai', $this->text($xpath->query('//h1')->item(0)));

        $h2 = [];
        foreach ($xpath->query('//main//h2') as $h) {
            $h2[] = $this->text($h);
        }
        $this->assertSame([
            'Digital Advertising Solutions That Reach Dubai Where It Watches, Waits and Drives',
            'Brands We Work With',
            'Digital Advertising in the UAE, Explained',
            'Your Digital Advertising Agency in Dubai',
            'Our Digital Advertising Solutions',
            'How to Choose the Right Format',
            'Where Digital Ads Run in Dubai',
            'Latest Digital Campaigns',
            'Digital Advertising Prices in Dubai',
            'How We Run Your Digital Campaign',
            'Digital Advertising Guides',
            'What Our Clients Say',
            'Digital Advertising Dubai FAQs',
            'Get Your Digital Advertising Plan in 60 Minutes',
        ], $h2);
        $this->assertStringContainsString('sv2-quiet-mq', $html, 'brands sit right after the hero, so the marquee stays quiet until first use');

        foreach (array_merge(['Why Advertising in Dubai Is Moving to Screens', 'What Changes the Price', 'Brief and planning', 'Booking and targeting', 'Creative and approvals', 'Launch and reporting'], array_keys(self::FORMATS)) as $h3) {
            $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $h3 . '"]')->length, "H3: $h3");
        }
        $this->assertSame(0, $xpath->query('//main//div[@data-sv2-legacy]//h4 | //main//div[@data-sv2-legacy]//h5')->length, 'no H4/H5 sections');
    }

    public function test_cards_table_links_and_removed_content(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $main = $this->text($xpath->query('//main')->item(0));

        foreach (self::FORMATS as $title => $path) {
            $link = $xpath->query('//main//article[.//h3[normalize-space(.)="' . $title . '"]]//a[normalize-space(.)="See rates and options"]');
            $this->assertSame(1, $link->length, "card link: $title");
            $this->assertStringEndsWith($path, $link->item(0)->getAttribute('href'));
        }
        $this->assertSame(6, $xpath->query('//main//section[@data-sv2-carousel]//div[contains(@class,"sv2-car-track")]/article[contains(@class,"sv2-format-card")]')->length, 'solutions slider like the outdoor page');
        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(6, $xpath->query('//main//table/tbody/tr')->length);
        $this->assertStringContainsString('Starting cost (AED, approx.)', $main);
        $this->assertStringContainsString('From AED 30,000/month', $main);

        foreach (['Social media and Google ads' => '/digital-marketing', 'outdoor' => '/outdoor-advertising', 'complete Dubai advertising cost guide' => '/advertising-cost-in-dubai-complete-2026-price-list'] as $anchor => $path) {
            $link = $xpath->query('//main//div[@data-sv2-legacy]//a[normalize-space(.)="' . $anchor . '"]');
            $this->assertSame(1, $link->length, "link: $anchor");
            $this->assertStringEndsWith($path, $link->item(0)->getAttribute('href'));
        }

        $this->assertStringContainsString('Get a Quote in 60 Minutes', $main);
        $this->assertStringNotContainsString('—', $main, 'no em dashes in the page body');
        foreach (['Hulu', 'No one watches traditional TV', 'Our AI tools', 'each one has the 2026 rates'] as $gone) {
            $this->assertStringNotContainsString($gone, $main);
        }
        foreach (['digital-advertising-in-dubai-how-datamysite-bridges-strategy-creativity-roi', 'reddit-advertising-dubai-reach-niche-audiences-easily'] as $slug) {
            $this->assertSame(0, $xpath->query('//main//a[contains(@href,"' . $slug . '")]')->length, "removed guide link: $slug");
        }
        $this->assertSame(3, $xpath->query('//section[contains(@class,"hv2-blogs")]//a[contains(@class,"hv2-blog")]')->length);
        $this->assertStringContainsString('360 campaign, digital', $this->text($xpath->query('//main//figure[contains(@class,"hv2-q ")]')->item(0)), 'the digital campaign review comes first');
    }

    public function test_faqs_and_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $this->text($q);
        }
        $answers = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $a) {
            $answers[] = $this->text($a);
        }
        $this->assertCount(9, $questions);
        $this->assertSame('What is digital advertising in Dubai?', $questions[0]);
        $this->assertSame('How do you measure results?', $questions[8]);

        $all = collect($this->jsonLd($html));
        $nodes = $all->flatMap(fn ($block) => $block['@graph'] ?? [$block]);
        foreach (['FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $nodes->where('@type', $type)->count(), "$type once");
        }
        $faq = $nodes->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));

        $services = $nodes->where('@type', 'Service')->values();
        $this->assertCount(7, $services, 'the page service + one per format');
        $this->assertSame('Digital Advertising in Dubai', $services[0]['name']);
        $this->assertSame('Digital advertising', $services[0]['serviceType']);
        $this->assertSame(['Dubai', 'United Arab Emirates'], array_column($services[0]['areaServed'], 'name'));
        $this->assertSame('AED', $services[0]['offers']['priceCurrency']);
        $this->assertSame(800, $services[0]['offers']['lowPrice']);
        $this->assertSame(array_keys(self::FORMATS), $services->slice(1)->pluck('name')->values()->all());
    }
}
