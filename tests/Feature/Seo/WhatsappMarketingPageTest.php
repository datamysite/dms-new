<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /whatsapp-marketing: the content brief (database rows) plus the owner rules for rebuilt service pages. */
class WhatsappMarketingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/whatsapp-marketing';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('WhatsApp Marketing Agency in Dubai | Campaigns and API Setup', $text($xpath->query('//title')->item(0)));
        $this->assertSame('WhatsApp marketing agency in Dubai. Broadcast campaigns, Click to WhatsApp ads, API setup and chatbots in English and Arabic. Get a quote today.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('WhatsApp Marketing Agency in Dubai', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            'Brands We Work With',
            'WhatsApp Marketing in Dubai, Handled by a Marketing Agency',
            'Why WhatsApp Marketing Works in the UAE',
            'Our WhatsApp Marketing Services',
            'WhatsApp Campaigns We Run in Dubai',
            'WhatsApp Business App or the WhatsApp Business Platform?',
            'How Your WhatsApp Campaign Runs With Us',
            'Opt-In, Templates and the Rules You Need to Know',
            'WhatsApp Marketing Cost in Dubai',
            'WhatsApp Marketing for Every Kind of UAE Business',
            "WhatsApp Campaigns We've Run",
            'Why Businesses Choose DataMySite Marketing as Their WhatsApp Marketing Company',
            'Talk to Our WhatsApp Team',
            'WhatsApp Marketing FAQs', 'What Our Clients Say',
            'Learn More About WhatsApp for Business',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        foreach (['/whatsapp-marketing/whatsapp-business-api', '/whatsapp-marketing/whatsapp-chatbot', '/whatsapp-marketing-in-dubai-2026-costs-and-setup-guide'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }
        $this->assertStringNotContainsString('DMS', $xpath->query('//main')->item(0)->textContent);
        $this->assertStringNotContainsString('to confirm', $html);

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $this->assertCount(10, $questions);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('WhatsApp marketing', $jsonLd->firstWhere('@type', 'Service')['serviceType']);
        $this->assertSame($questions, array_column($jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], 'name'));
    }

    /** Owner: no two sections share a layout. */
    public function test_every_section_keeps_its_own_layout(): void
    {
        config(['v2.process_book' => true]);
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        foreach (['sv2-wa-tiles', 'sv2-wa-answer', 'sv2-wa-data', 'sv2-wa-track', 'sv2-wa-chat', 'sv2-wa-plans', 'sv2-bk-stage',
                  'sv2-wa-rules-grid', 'sv2-wa-parts', 'sv2-wa-inds', 'sv2-wa-res-grid', 'sv2-wa-ways'] as $class) {
            $this->assertSame(1, $xpath->query('//main//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]')->length, $class);
        }
    }

    /** Owner: the final CTA is the shared band and the last section, as on the other service pages. */
    public function test_the_shared_cta_band_closes_the_page(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $last = $xpath->query('(//main/div[@data-sv2-legacy])[last()]/section')->item(0);
        $this->assertSame('hv2-cta', $last?->getAttribute('id'));
        $this->assertStringContainsString('sv2-cta', $last->getAttribute('class'));
    }

    public function test_the_page_is_in_the_menus(): void
    {
        $xpath = $this->xpath($this->html('/'));
        $this->assertGreaterThan(0, $xpath->query('//nav[@aria-label="Services"]//a[substring(@href, string-length(@href) - 19) = "/whatsapp-marketing"]')->length, 'footer');
        $this->assertGreaterThan(0, $xpath->query('//aside[@id="hs-drawer"]//a[substring(@href, string-length(@href) - 19) = "/whatsapp-marketing"]')->length, 'mobile drawer');
    }
}
