<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /digital-advertising/dooh-advertising: the final page copy (database rows) plus the owner rules for rebuilt service pages. */
class DoohAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising/dooh-advertising';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));

        $this->assertSame('DOOH Advertising Dubai & UAE: Screens, Rates & Reach', $text($xpath->query('//title')->item(0)));
        $this->assertSame('DOOH advertising in Dubai and across the UAE from approx. AED 10,000 a month. Book mall, roadside, metro, airport and petrol station screens with one team.',
            $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('DOOH Advertising in Dubai and the UAE', $text($xpath->query('//h1')->item(0)));

        foreach ([
            'What Is DOOH Advertising?',
            'DOOH Screens We Book Across Dubai',
            'Where We Can Place Your DOOH Ads',
            'DOOH Advertising Rates in Dubai (2026)',
            'Our DOOH Advertising Services',
            'Programmatic and Dynamic DOOH',
            'How a DOOH Campaign',
            'DOOH Creative Specs and What Works on Screen',
            'How to Choose Between Digital Out-of-Home Advertising Companies',
            'Why Brands Book DOOH With DataMySite Marketing',
            'DOOH Advertising FAQs',
            'DOOH Advertising Guides',
            'DOOH Campaign',
        ] as $heading) {
            $this->assertGreaterThan(0, $xpath->query('//main//h2[contains(normalize-space(.), "' . $heading . '")]')->length, "H2: $heading");
        }

        $links = [
            'Roadside LED and Digital Unipoles' => '/digital-advertising/dooh-advertising/digital-unipole',
            'Mall Screens' => null,
            'Metro Station Screens' => '/transit-media/metro-ads/dooh-in-metro',
            'Airport Screens' => '/transit-media/airport-advertising',
            'Petrol Station Screens' => '/digital-advertising/dooh-advertising/petrol-station-digital-screen',
            'Hotel Screens' => '/digital-advertising/hotel-digital-screens-advertising',
            'Elevator Screens' => '/digital-advertising/elevator-advertising',
        ];
        $n = 0;
        foreach ($links as $screen => $href) {
            $n++;
            $this->assertSame(1, $xpath->query('//main//h3/button[@aria-controls="sv2-dh-scr-' . $n . '"]/span[normalize-space(.)="' . $screen . '"]')->length, "screen tab: $screen");
            $panel = '//main//div[@id="sv2-dh-scr-' . $n . '"]';
            $this->assertSame(1, $xpath->query($panel . '//img[@width and @height and @alt and @loading="lazy"]')->length, "$screen photo");
            if ($href) {
                $this->assertSame(1, $xpath->query($panel . '//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "$screen link");
            }
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(7, $xpath->query('//main//table/tbody/tr')->length);
        foreach ($xpath->query('//main//table/tbody/tr/td[2]') as $cell) {
            $this->assertStringStartsWith('Approx. AED ', $text($cell));
        }
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        $this->assertSame(1, $xpath->query('//main//iframe[contains(@src,"youtube.com/embed/bfcE9AMwrrM")]')->length, 'the YouTube video stays');
        $this->assertSame(5, $xpath->query('//main//*[@id="hv2-process"]//*[contains(concat(" ",normalize-space(@class)," ")," hv2-step ")]')->length);
        $this->assertSame(9, $xpath->query('//main//section[contains(@class,"sv2-faq")]//h3')->length, 'nine FAQs');

        /* the page's own sections never say "DMS" and never give a bare or "about" price */
        $own = implode(' ', array_map($text, iterator_to_array($xpath->query('//main//section[contains(@class,"sv2-dh") or contains(@class,"sv2-faq")]'))));
        $this->assertNotSame('', $own);
        $this->assertStringNotContainsString('DMS', $own);
        $this->assertStringNotContainsString('about AED', $own);
        $this->assertSame(0, preg_match('/(?<!approx\. )AED \d/i', $own), 'every price reads "approx. AED"');

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('10000', $jsonLd->firstWhere('@type', 'Service')['offers']['lowPrice']);
        $this->assertCount(9, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity']);
    }

    public function test_the_screen_picker_styles_are_built(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-dh-picker.is-ready .sv2-dh-panel:not(.is-open) { display: none; }', $css);
        $this->assertStringNotContainsString('.sv2-dooh-', $css);
    }
}
