<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** /whatsapp-marketing/whatsapp-chatbot: the content brief (database rows) plus the owner rules for rebuilt service pages. */
class WhatsappChatbotPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/whatsapp-marketing/whatsapp-chatbot';

    public function test_the_brief_renders_with_one_h1_one_table_and_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('WhatsApp Chatbot Dubai | AI Chatbot and Automation Services', $text($xpath->query('//title')->item(0)));
        $this->assertSame('WhatsApp chatbot and automation services in Dubai. AI and flow bots in English and Arabic that answer, qualify leads, book and hand over to your team.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('WhatsApp Chatbot and Automation Services in Dubai', $text($xpath->query('//h1')->item(0)));
        $this->assertSame(0, $xpath->query('//main//*[self::h4 or self::h5]')->length);

        foreach ([
            'What Is a WhatsApp Chatbot?',
            'Rule Based or AI Chatbot: Which One Do You Need?',
            'WhatsApp Automation for Business: Beyond the Chatbot',
            'WhatsApp Chatbot Flows for UAE Businesses',
            'When the Bot Hands Over, and What It Won\'t Do',
            'A WhatsApp Chatbot That Speaks Arabic and English',
            'Connected to the Tools You Already Use',
            'How We Build Your WhatsApp Chatbot in 2 to 4 Weeks',
            'How Much Does a WhatsApp Chatbot Cost in Dubai?',
            'Why Choose DataMySite Marketing as Your WhatsApp Chatbot Development Company in Dubai',
            'What Our Chatbots Have Done for UAE Businesses',
            'WhatsApp Chatbot: Frequently Asked Questions',
            'Keep Reading',
            'Ready to Put a Chatbot on Your WhatsApp?',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]')->length, 'one quote modal');
        $this->assertSame(1, $xpath->query('//*[@id="sv2-quote-modal"]//input[@name="service" and @value="WhatsApp Chatbot"]')->length);
        $this->assertSame(0, $xpath->query('//*[contains(@class,"sv2-hero-body")]//button')->length, 'no hero buttons');
        foreach (['/whatsapp-marketing', '/whatsapp-marketing/whatsapp-business-api', '/whatsapp-marketing/whatsapp-business-api#pricing',
            '/whatsapp-advertising-dubai-high-engagement-ad-tactics', '/technical-seo-audit-checklist-dubai', '/whatsapp-marketing-in-dubai-2026-costs-and-setup-guide'] as $href) {
            $this->assertGreaterThan(0, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($href) - 1) . ') = "' . $href . '"]')->length, "link to $href");
        }

        $main = $xpath->query('//main')->item(0)->textContent;
        $this->assertStringNotContainsString('DMS', $main);
        /* the sample chat is real text, not a picture */
        $this->assertStringContainsString("You're booked for Saturday at 2 PM.", $main);
        $this->assertStringContainsString('Handed to Sara', $main);
        /* every price of ours says "approx." (the property budgets in the sample chat are the buyer's figures) */
        $chat = $xpath->query('//main//*[contains(@class,"sv2-wa-botchat")]')->item(0)->textContent;
        $this->assertDoesNotMatchRegularExpression('/(?<!approx\. )\bAED \d/', preg_replace('/\s+/u', ' ', str_replace($chat, '', $main)));
        /* no dash joins sentences in the page's own copy (the shared reviews are not part of the brief) */
        foreach ($xpath->query('//main//section[contains(@class,"sv2-wa") or contains(@class,"sv2-faq") or @id="hv2-process" or @id="hv2-cta"]') as $section) {
            $this->assertDoesNotMatchRegularExpression('/[–—]/u', $section->textContent);
        }

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $this->assertCount(12, $questions);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $this->assertSame('WhatsApp chatbot development and automation', $jsonLd->firstWhere('@type', 'Service')['serviceType']);
        $this->assertSame($questions, array_column($jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], 'name'));
        $this->assertSame(['Home', 'WhatsApp Marketing', 'WhatsApp Chatbot'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }

    public function test_the_shared_cta_band_closes_the_page_and_the_drawer_lists_it(): void
    {
        $xpath = $this->xpath($this->html(self::PATH, self::PRODUCTION));
        $last = $xpath->query('(//main/div[@data-sv2-legacy])[last()]/section')->item(0);
        $this->assertSame('hv2-cta', $last?->getAttribute('id'));
        $this->assertGreaterThan(0, $xpath->query('//aside[@id="hs-drawer"]//a[contains(@href, "/whatsapp-marketing/whatsapp-chatbot")]')->length, 'mobile drawer');
    }
}
