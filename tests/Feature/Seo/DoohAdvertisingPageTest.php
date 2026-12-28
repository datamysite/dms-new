<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /digital-advertising/dooh-advertising: the Dec 2026 content brief (database rows) plus the owner rules for rebuilt service pages. */
class DoohAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising/dooh-advertising';

    private const DESCRIPTION = 'DOOH advertising in Dubai and the UAE from AED 800 per screen a month. Book mall, road, metro, airport and petrol station screens with one team.';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));

        $this->assertSame('DOOH Advertising Dubai & UAE: Screens, Rates & Reach', $text($xpath->query('//title')->item(0)));
        $this->assertSame(self::DESCRIPTION, $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('DOOH Advertising in Dubai and the UAE', $text($xpath->query('//h1')->item(0)));

        foreach ([
            'What Is DOOH Advertising?',
            'DOOH Screens We Book Across Dubai',
            'Where We Can Place Your DOOH Ads',
            'DOOH Advertising Cost in Dubai (2026)',
            'Our DOOH Advertising Services',
            'Programmatic and Dynamic DOOH',
            'How a DOOH Campaign',
            'DOOH Creative Specs and What Works on Screen',
            'How to Choose a Digital Out-of-Home Advertising Company in Dubai',
            'Why Brands Book DOOH With DataMySite Marketing',
            'DOOH Campaigns We Have Run in Dubai',
            'DOOH Advertising FAQs',
            'DOOH Advertising Guides',
        ] as $heading) {
            $this->assertGreaterThan(0, $xpath->query('//main//h2[contains(normalize-space(.), "' . $heading . '")]')->length, "H2: $heading");
        }

        $links = [
            'Roadside LED and Digital Unipoles' => '/digital-advertising/dooh-advertising/digital-unipole',
            'Mall Screens' => '/why-advertise-dubai-mall-led-screens',
            'Metro Station Screens' => '/transit-media/metro-ads/dooh-in-metro',
            'Airport Screens' => '/transit-media/airport-advertising',
            'Petrol Station Screens' => '/digital-advertising/dooh-advertising/petrol-station-digital-screen',
            'Hotel Screens' => '/digital-advertising/hotel-digital-screens-advertising',
            'Elevator Screens' => '/digital-advertising/elevator-advertising',
        ];
        $linksTo = fn (string $scope, string $path) => $xpath->query($scope . '//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length;
        $n = 0;
        foreach ($links as $screen => $href) {
            $n++;
            $this->assertSame(1, $xpath->query('//main//h3/button[@aria-controls="sv2-dh-scr-' . $n . '"]/span[normalize-space(.)="' . $screen . '"]')->length, "screen tab: $screen");
            $panel = '//main//div[@id="sv2-dh-scr-' . $n . '"]';
            $this->assertSame(1, $xpath->query($panel . '//img[@width and @height and @alt and @loading="lazy"]')->length, "$screen photo");
            $this->assertStringContainsString('From AED ', $text($xpath->query($panel . '//*[contains(@class,"sv2-dh-price")]')->item(0)), "$screen price");
            $this->assertSame(1, $linksTo($panel, $href), "$screen link");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(9, $xpath->query('//main//table/tbody/tr')->length);
        foreach ($xpath->query('//main//table/tbody/tr/td[2]') as $cell) {
            $this->assertStringStartsWith('from AED ', $text($cell));
        }
        $this->assertSame(4, $xpath->query('//main//*[contains(@class,"sv2-dh-budget")]//li')->length, 'four budget steps');
        $this->assertSame(4, $xpath->query('//main//*[contains(@class,"sv2-dh-screenwall")]/article')->length, 'four campaigns');

        /* the brief's internal links, once per section that carries them */
        foreach ([
            'sv2-dh-intro' => ['/how-dooh-advertising-in-dubai-drives-unmatched-brand-visibility', '/dooh-vs-traditional-billboards-dubai-roi-comparison'],
            'sv2-dh-places' => ['/choosing-the-right-dooh-ads-locations-in-dubai-for-maximum-roi'],
            'sv2-dh-rates' => ['/how-much-does-led-screen-advertising-cost-in-dubai-2026'],
            'sv2-dh-work' => ['/outdoor-advertising'],
            'sv2-dh-smart' => ['/programmatic-dooh-advertising-dubai'],
            'sv2-dh-creative' => ['/the-secret-to-crafting-high-converting-dooh-ads-in-dubai'],
            'sv2-dh-campaigns' => ['/reach-target-audience-dooh-advertising-deals-available-now', '/engage-your-audience-visually-dooh-screen-ads-that-captivate'],
        ] as $section => $paths) {
            foreach ($paths as $path) {
                $this->assertSame(1, $linksTo('//main//section[contains(concat(" ",@class," ")," ' . $section . ' ")]', $path), "$section -> $path");
            }
        }
        foreach (['/dooh-advertising-dubai-complete-guide-2026', '/why-dooh-advertising-is-a-must-for-product-launches-in-dubai'] as $old) {
            $this->assertSame(0, $linksTo('//main', $old), "$old redirects here, so no link to it");
        }
        foreach (['/how-dooh-advertising-in-dubai-drives-unmatched-brand-visibility', '/programmatic-dooh-advertising-dubai', '/dooh-vs-traditional-billboards-dubai-roi-comparison'] as $guide) {
            $this->assertSame(1, $linksTo('//main//*[@id="hv2-blogs"]', $guide), "guide card $guide");
        }

        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        $this->assertSame(1, $xpath->query('//main//iframe[contains(@src,"youtube.com/embed/bfcE9AMwrrM")]')->length, 'the YouTube video stays');
        $this->assertSame(5, $xpath->query('//main//*[@id="hv2-process"]//*[contains(concat(" ",normalize-space(@class)," ")," hv2-step ")]')->length);
        $this->assertSame(18, $xpath->query('//main//section[contains(@class,"sv2-faq")]//h3')->length, 'eighteen FAQs');

        /* the page's own sections never say "DMS"; the brief writes starting prices as "from AED", without "approx." */
        $own = implode(' ', array_map($text, iterator_to_array($xpath->query('//main//section[contains(@class,"sv2-dh") or contains(@class,"sv2-faq")]'))));
        $this->assertNotSame('', $own);
        $this->assertStringNotContainsString('DMS', $own);
        $this->assertSame(0, preg_match('/(approx\.|about) AED/i', $own));

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $offers = $jsonLd->firstWhere('@type', 'Service')['offers'];
        $this->assertSame('800', $offers['lowPrice']);
        $this->assertArrayNotHasKey('highPrice', $offers);
        $faq = $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'];
        $this->assertCount(18, $faq);
        $this->assertStringContainsString('AED 800 a month for one petrol station screen', $faq[0]['acceptedAnswer']['text']);
    }

    public function test_the_screen_picker_styles_are_built(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-dh-picker.is-ready .sv2-dh-panel:not(.is-open) { display: none; }', $css);
        $this->assertStringContainsString('.sv2-dh-screenwall', file_get_contents(public_path('assets/css/service-v2.min.css')));
        $this->assertStringNotContainsString('.sv2-dooh-', $css);
    }
}
