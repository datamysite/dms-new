<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class ThreeServicePagesUpdateTest extends TestCase
{
    use CrawlsPages;

    public function test_three_local_service_pages_have_updated_metadata_headings_and_schema(): void
    {
        $pages = [
            '/experiential-marketing/mall-activations-dubai' => [
                'title' => 'Mall Activation Services in Dubai | Costs & Malls 2027',
                'description' => 'Plan mall activations in Dubai with one agency: concept, mall booking, permits, booths, staffing and reporting, from approx AED 15,000.',
                'h1' => 'Mall Activation Services in Dubai', 'price' => '15000',
            ],
            '/digital-advertising/ott-advertising' => [
                'title' => 'OTT Advertising Dubai & UAE: StarzPlay, Netflix & Shahid',
                'description' => 'OTT advertising in Dubai starts from AED 15,000 per month on StarzPlay and Shahid, with CPMs of AED 40 to 120 across the UAE\'s most watched streaming platforms.',
                'h1' => 'OTT Advertising in Dubai & UAE', 'price' => '15000',
            ],
            '/digital-advertising/dooh-advertising' => [
                'title' => 'DOOH Advertising Dubai & UAE: Screens, Rates & Reach',
                'description' => 'DOOH advertising in Dubai and across the UAE from AED 10,000 a month: mall, roadside, metro and tower screens, with rates by network and audience data.',
                'h1' => 'DOOH & Digital Screen Advertising in Dubai', 'price' => '10000',
            ],
        ];

        foreach ($pages as $path => $expected) {
            $html = $this->html($path, self::PRODUCTION);
            $xpath = $this->xpath($html);
            $this->assertSame($expected['title'], trim($xpath->query('//title')->item(0)->textContent), "$path title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'), "$path description");
            $this->assertSame($expected['title'], $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'), "$path OG title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@property="og:description"]')->item(0)->getAttribute('content'), "$path OG description");
            $this->assertSame($expected['title'], $xpath->query('//meta[@name="twitter:title"]')->item(0)->getAttribute('content'), "$path Twitter title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@name="twitter:description"]')->item(0)->getAttribute('content'), "$path Twitter description");
            $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length, "$path omits keywords");
            $this->assertSame(1, $xpath->query('//h1')->length, "$path has one H1");
            $this->assertSame($expected['h1'], trim($xpath->query('//h1')->item(0)->textContent), "$path H1");
            $this->assertSame(1, $xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," sv2-testi ")]')->length, "$path has one Reviews section");
            $this->assertSame(1, $xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," sv2-cta ")]')->length, "$path has one final CTA");

            $jsonLd = collect($this->jsonLd($html));
            $this->assertCount(1, $jsonLd->where('@type', 'Service'), "$path Service schema");
            $this->assertCount(1, $jsonLd->where('@type', 'FAQPage'), "$path FAQ schema");
            $this->assertCount(1, $jsonLd->where('@type', 'BreadcrumbList'), "$path breadcrumb schema");
            $serviceSchema = $jsonLd->firstWhere('@type', 'Service');
            $this->assertSame($expected['price'], $serviceSchema['offers']['lowPrice'], "$path starting price");
            $this->assertCount(8, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], "$path FAQ count");
        }
    }

    public function test_mall_and_dooh_blog_cards_use_the_requested_published_posts(): void
    {
        $mall = $this->html('/experiential-marketing/mall-activations-dubai', self::PRODUCTION);
        foreach (['dubai-mall-activations-experiential-marketing-guide', 'hot-air-balloon-advertising-dubai-experiential-marketing', 'entertainment-events-dubai-dynamic-brand-activations'] as $slug) {
            $this->assertStringContainsString('/' . $slug, $mall);
        }
        $dooh = $this->html('/digital-advertising/dooh-advertising', self::PRODUCTION);
        foreach (['dooh-advertising-dubai-complete-guide-2026', 'the-secret-to-crafting-high-converting-dooh-ads-in-dubai', 'why-dooh-advertising-is-a-must-for-product-launches-in-dubai'] as $slug) {
            $this->assertStringContainsString('/' . $slug, $dooh);
        }
    }
}
