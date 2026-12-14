<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /whatsapp-marketing/whatsapp-business-api: the content brief (database rows) plus the owner rules for rebuilt service pages. */
class WhatsappBusinessApiPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/whatsapp-marketing/whatsapp-business-api';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('WhatsApp Business API Provider in Dubai | Pricing and Setup', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Get the official WhatsApp Business API in Dubai, set up in 3 to 4 days. Clear AED pricing, templates, team inbox and support in English and Arabic.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('WhatsApp Business API Provider in Dubai', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            'What Is the WhatsApp Business API?',
            'WhatsApp Business App or API: When to Switch',
            'WhatsApp Business API Services and Solutions in Dubai',
            'How Messaging Works on the WhatsApp Business API',
            'WhatsApp Business API Pricing in the UAE',
            'What You Need to Get the WhatsApp Business API',
            'How We Set Up Your WhatsApp Business API in 3 to 4 Days',
            'Moving Your Current WhatsApp Number to the API',
            'Why Businesses Choose DataMySite Marketing as Their WhatsApp Business API Provider in the UAE',
            'WhatsApp Business API: Frequently Asked Questions',
            'Keep Reading',
            'Ready to Move Your Business onto the WhatsApp Business API?',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]//input[@name="service" and @value="WhatsApp Business API"]')->length);
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        $this->assertSame(1, $xpath->query('//main//*[@dir="rtl" and @lang="ar"]')->length, 'Arabic sample reads right to left');
        $this->assertSame(1, $xpath->query('//main//*[@id="pricing"]')->length);
        foreach (['/whatsapp-marketing', '/whatsapp-marketing/whatsapp-chatbot', '/whatsapp-marketing-in-dubai-2026-costs-and-setup-guide'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }

        $main = $xpath->query('//main')->item(0)->textContent;
        $this->assertStringNotContainsString('DMS', $main);
        /* owner: the template samples show example data, not {{1}} placeholders */
        $this->assertStringContainsString('Hi Sara, your order #10482', $main);
        $this->assertStringNotContainsString('{{', $main);
        $this->assertStringContainsString('info@yourcompany.ae', $main);
        /* every price says "approx." */
        $this->assertDoesNotMatchRegularExpression('/(?<!approx\. )\b(?:AED|USD) \d/', preg_replace('/\s+/u', ' ', $main));
        /* client results stay off the page until the marketing team confirms the figures */
        $this->assertStringNotContainsString('What Our Clients See', $main);

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $this->assertCount(12, $questions);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('WhatsApp Business API setup', $jsonLd->firstWhere('@type', 'Service')['serviceType']);
        $this->assertSame($questions, array_column($jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], 'name'));
        $this->assertSame(['Home', 'WhatsApp Marketing', 'WhatsApp Business API'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }

    public function test_the_shared_cta_band_closes_the_page_and_the_drawer_lists_it(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $last = $xpath->query('(//main/div[@data-sv2-legacy])[last()]/section')->item(0);
        $this->assertSame('hv2-cta', $last?->getAttribute('id'));
        $this->assertGreaterThan(0, $xpath->query('//aside[@id="hs-drawer"]//a[contains(@href, "/whatsapp-marketing/whatsapp-business-api")]')->length, 'mobile drawer');
    }
}
