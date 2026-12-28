<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /celebrity-marketing/sport-personalities (service 23): rebuilt from the final copy in the hub design (DB rows).
 * Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class SportPersonalitiesPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/celebrity-marketing/sport-personalities';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Sports Celebrity Endorsements in Dubai'], $this->cells($x, '//h1'));
        foreach (['How Signing an Athlete Works', 'Why Sports Celebrity Marketing Works in Dubai', 'Matching the Sport to Your Audience',
                  'Sports Celebrity Marketing Formats', 'How Much Does an Athlete Endorsement Cost?', 'How We Run an Athlete Campaign',
                  'What Makes an Athlete Contract Different', 'Athlete Endorsement Rules in the UAE', 'Athlete Appearances at Launches and Corporate Events', 'Athlete Endorsement FAQs',
                  'Read More on Sports Marketing', 'Looking for the Right Athlete?'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq")]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-sports-brands', 'sv2-sports-short-answer', 'sv2-why-sports-personalities-work-in-the-uae', 'sv2-matching-sport-to-audience',
            'sv2-sports-marketing-formats', 'sv2-athlete-endorsement-cost', 'sv2-how-we-sign-an-athlete', 'sv2-athlete-contracts',
            'sv2-athlete-endorsement-rules-uae', 'sv2-sports-launches-corporate-events', 'sv2-sports-expert-note', 'sv2-faq', 'sv2-what-our-clients-say',
            'sv2-sports-guides', 'sv2-sports-quote-cta'], $order);
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
    }

    public function test_sport_table_formats_steps_fees_and_rules(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        /* owner 2026-12-25: tables are for prices only; the sport matching is an expanding picker */
        $this->assertSame(1, $x->query("//main//table")->length, "the fee table is the only table");
        $this->assertSame(["Cricket", "Football", "Tennis and golf", "Motorsport", "Combat sports", "Padel, running and fitness"], $this->cells($x, "//main//section[contains(@class,\"sv2-sp-match\")]//span[contains(@class,\"sv2-xa-title\")]"));
        $this->assertSame(6, $x->query("//main//section[contains(@class,\"sv2-sp-match\")]//ul[contains(@class,\"sv2-xa-tags\")]")->length);
        $this->assertSame(['Ad Films and Print', 'Social Media Endorsements', 'Brand Ambassador Deals', 'Launches and Store Openings',
            'Meet and Greets and Signing Sessions', 'Corporate Events and Clinics'], $this->cells($x, '//main//section[contains(@class,"sv2-sp-formats")]//h3'));
        $this->assertSame(['Brief.', 'Shortlist.', 'Offer.', 'Contract.', 'Permits and logistics.', 'Delivery and report.'],
            $this->cells($x, '//main//p[contains(@class,"sv2-step-title")]'));
        $cost = '//main//section[contains(@class,"sv2-bw-cost")]';
        $this->assertSame(['What you book', 'Starting price or reported fee'], $this->cells($x, "$cost//thead//th"), 'two columns (brief)');
        $this->assertSame(['from AED 5,000, reported', 'from AED 5,000, reported', 'from AED 20,000', 'from AED 50,000',
            'from ₹1 crore (about AED 400,000), reported', 'from ₹10 crore (about AED 4,000,000), reported', 'from AED 1,000,000'], $this->cells($x, "$cost//tbody//td[2]"));
        $this->assertSame(7, $x->query("$cost//tbody//tr")->length);
        $this->assertSame(1, $x->query("$cost//a[contains(@href,\"how-much-does-celebrity-marketing-cost-in-dubai-in-2026\") and normalize-space(.)=\"celebrity endorsement costs in Dubai\"]")->length);
        $this->assertSame(['Injury and form.', 'Team sponsor conflicts.', 'Kit and logos.', 'Blackout dates.', 'Morality clause.'],
            $this->cells($x, '//main//div[@id="sv2-athlete-contracts"]//li//b'));
        $rules = '//main//section[contains(@class,"sv2-sp-rules")]';
        $this->assertSame(['Public events', 'Gaming and betting brands', 'Social media posts'], $this->cells($x, "$rules//h3"));
        $this->assertStringContainsString('The National Media Authority requires an Advertiser Permit', $x->query("$rules//aside")->item(0)->textContent);
        $this->assertStringNotContainsString('UAE Media Council', $x->query($rules)->item(0)->textContent);
        $acts = '//main//section[contains(@class,"sv2-sp-launch")]';
        $this->assertSame(3, $x->query("$acts//ul[contains(@class,\"sv2-sp-acts\")]/li")->length);
        foreach (['/how-to-hire-a-celebrity-for-your-event-in-dubai-2026-guide' => 'hiring a celebrity for a corporate event', '/celebrity-marketing' => 'celebrity marketing agency page'] as $href => $text) {
            $this->assertSame(1, $x->query("$acts//a[substring(@href, string-length(@href) - " . (strlen($href) - 1) . ")=\"$href\" and normalize-space(.)=\"$text\"]")->length, $text);
        }
    }

    public function test_old_copy_slider_logos_and_brief_notes_are_gone(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['Why Partner with Athletes', 'Making Sports Marketing Work for You', 'About Sports Personalities Advertisement', '[Keep', '[Buttons', '[Show', '[Quote', '[6 cards', '[6 numbered', '[/'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
        foreach (['hv2-cs-viewport', 'hv2-q-track'] as $block) {
            $this->assertSame(0, $x->query('//main//*[contains(concat(" ", normalize-space(@class), " "), " ' . $block . ' ")]')->length, "block not in the brief: $block");
        }
        $this->assertSame(0, $x->query('//main//iframe')->length, 'old video embed is gone');
    }

    public function test_structured_data_and_thirteen_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $names = ['How much does it cost to sign a sports celebrity in Dubai?', 'What is the difference between sponsoring an athlete and an endorsement?',
            'Can a small brand sponsor an athlete?', 'Can I pay an athlete with free products?', 'What is a typical length for an athlete deal?',
            "Do I need the club's permission to work with a footballer?", 'Can the athlete wear their team kit in our ad?',
            'Which sport reaches Indian and Pakistani customers in the UAE?', 'Can an athlete appear at our store launch or corporate event?',
            'What happens if the athlete gets injured before the campaign?', 'Can we film with an athlete while they are in the UAE for a tournament?',
            'Can a betting brand sign an athlete in the UAE?', 'How far ahead should we book an athlete?'];
        $this->assertSame($names, array_column($faq['mainEntity'], 'name'));
        /* schema = visible text, word for word */
        $x = $this->xpath($html);
        $visible = array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query('//main//*[contains(@class,"hv2-faq-text")]')));
        $this->assertSame($names, array_map(fn ($t) => trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $t))), $visible));
        $answers = array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query('//main//*[contains(@class,"hv2-faq-a")]')));
        $this->assertSame($answers, array_map(fn ($q) => trim($q['acceptedAnswer']['text']), $faq['mainEntity']));
        $this->assertStringNotContainsString('DMS', strip_tags(json_encode($faq)) . $x->query('//main')->item(0)->textContent, 'brand rule: no "DMS" in visible text');
    }

    public function test_meta_canonical_links_hero_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Athlete &amp; Sports Celebrity Endorsements in Dubai, UAE</title>', $html);
        $this->assertStringContainsString('Athlete endorsement in the UAE: cricketers, footballers, fighters and drivers for ads, launches and events. See fees in AED, formats, contracts and permits.', $html);
        $x = $this->xpath($html);
        $this->assertStringNotContainsString('todo', strtolower($x->query('//main')->item(0)->textContent), 'placeholder text must be replaced');
        foreach ($x->query('//main//a/@href') as $h) $this->assertStringNotContainsString('todo', strtolower($h->nodeValue), 'placeholder link must be replaced');
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/celebrity-marketing', '/blogs', '/how-much-does-celebrity-marketing-cost-in-dubai-in-2026', '/how-to-hire-a-celebrity-for-your-event-in-dubai-2026-guide'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        /* brief 2026-12-25: the only external source links are Kantar (and WPP Media when its URL is given); all open in a new tab */
        $external = array_values(array_filter(iterator_to_array($x->query('//main//div[@id="sv2-why-sports-personalities-work-in-the-uae"]//a[starts-with(@href,"http")]')),
            fn ($a) => !preg_match('#//(localhost|datamysite.com|api\.whatsapp\.com)#', $a->getAttribute('href'))));
        $this->assertGreaterThanOrEqual(1, count($external), 'Kantar source link');
        $this->assertCount(2, $external);
        $this->assertSame(['Kantar', 'WPP Media report'], array_map(fn ($a) => trim($a->textContent), $external));
        foreach ($external as $a) { $this->assertSame('_blank', $a->getAttribute('target')); $this->assertStringContainsString('noopener', $a->getAttribute('rel')); }
        $this->assertSame(1, $x->query('//main//div[@id="sv2-matching-sport-to-audience"]//a[normalize-space(.)="how to choose an athlete for a brand campaign"]')->length);
        $cards = '//main//div[@id="sv2-sports-guides"]//a[contains(@class,"hv2-blog")]';
        foreach (['//img', '//h3', '//p', '//small[contains(@class,"hv2-blog-meta")]'] as $part) $this->assertSame(4, $x->query($cards . $part)->length, "blog cards like the other pages: $part");
        $this->assertSame(1, substr_count($html, 'Find an Athlete for Your Brand →</a> · <a href="https://api.whatsapp.com/'), 'hero line: form link, then WhatsApp');
        $this->assertStringNotContainsString('Get a Quote in 60 Minutes →', $html);
        $this->assertStringContainsString('/public/assets/img/service-new/sport-personalities.webp', $html, 'hero photo kept (owner)');
        $this->assertSame(1, $x->query('//main//div[@id="sv2-sports-quote-cta"]//button[@data-sv2-open="sv2-quote-modal" and normalize-space(.)="Find an Athlete for Your Brand"]')->length);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        /* services.name has a trailing space in the database (older data, left as it is) */
        $this->assertSame(1, $x->query('//input[@name="service" and normalize-space(@value)="Sports Personalities" and ancestor::form[@data-sv2-lead]]')->length);
    }

    public function test_sports_photo_and_guides_are_a_slider(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(1, $x->query('//main//div[@id="sv2-why-sports-personalities-work-in-the-uae"]//img[contains(@src,"sports-running-track-dubai-w720.webp")]')->length, 'sports photo (owner)');
        $box = '//main//div[@id="sv2-sports-guides"]//section[@data-sv2-carousel]';
        foreach (['sv2-car-prev', 'sv2-car-next'] as $arrow) {
            $this->assertSame(1, $x->query($box . '//button[@class="' . $arrow . '" and @aria-label]')->length, $arrow);
        }
        $this->assertSame(4, $x->query($box . '//div[@class="sv2-car-viewport"]/div[@class="sv2-car-track"]/a[@class="hv2-blog"]')->length);
        $this->assertSame(0, $x->query($box . '//a[@class="hv2-blog" and @data-reveal]')->length, 'off-screen slides must not wait for a reveal');
        $this->assertSame(0, $x->query($box . '//*[@class="hv2-blog-grid"]')->length, 'the grid class hides the 3rd card on tablets');
    }

    public function test_ux_blocks_chips_figures_bento_and_risk_tiles(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $box = '//main//div[@id="sv2-sports-short-answer"]//section[contains(@class,"sv2-sp-answer")]';
        $this->assertSame(1, $x->query($box . '//div[contains(@class,"sv2-bw-lead-copy")]/h2[normalize-space(.)="How Signing an Athlete Works"]')->length);
        $this->assertSame(3, $x->query($box . '//ul[contains(@class,"sv2-bw-chips")]/li')->length, 'fact chips');
        $this->assertSame(0, $x->query('//main//*[contains(@class,"sv2-cel-answer")]')->length, 'old answer box');
        $this->assertSame(6, $x->query('//main//section[contains(@class,"sv2-sp-formats")]//div[contains(@class,"sv2-ad-bento")]/article')->length, 'formats bento');
        $this->assertSame(5, $x->query('//main//ul[contains(@class,"sv2-sp-risks")]/li')->length, 'contract risk tiles');
        $cost = '//main//section[contains(@class,"sv2-bw-cost")]//h2';
        $this->assertStringContainsString('sv2-price-wrap', $x->query($cost . '/following-sibling::*[2]')->item(0)->getAttribute('class'), 'only the lead line sits between the heading and the table');
        $this->assertStringContainsString('.sv2-sp-formats .sv2-ad-b:nth-child(5) { grid-column: auto; }', file_get_contents(public_path('assets/css/service-v2.css')));
    }

    /* PageSpeed fixes from the staging report of 2026-12-01 */
    public function test_pagespeed_fixes_stay(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $cards = $x->query('//main//div[@id="sv2-sports-guides"]//a[contains(@class,"hv2-blog")]//img');
        $this->assertSame(4, $cards->length);
        foreach ($cards as $img) {
            /* tracked copies, not git-ignored blog uploads: a missing upload meant no width/height and a 2.5 MB PNG on staging */
            $this->assertStringContainsString('/public/assets/img/sport-personalities/guide-', $img->getAttribute('src'));
            $this->assertGreaterThan(0, (int) $img->getAttribute('width'));
            $this->assertGreaterThan(0, (int) $img->getAttribute('height'));
            $this->assertNotSame('', $img->getAttribute('srcset'));
        }
        $this->assertSame(1, $x->query('//main//img[contains(@src,"sports-running-track-dubai") and @sizes="(max-width: 991px) 92vw, 465px"]')->length);
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-bw-expert .sv2-agency-quote cite { color: #b8302a; }', $css, 'quote name contrast');
        $fonts = file_get_contents(public_path('assets/css/v2-fonts.css'));
        $this->assertSame(2, substr_count($fonts, 'U+20AD-20B8, U+20BA-20C4'), 'the rupee sign alone must not download the latin-ext fonts');
    }

    public function test_image_alt_lazy_loading_and_subset_icons(): void
    {
        $this->assertContains('sport-personalities', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        foreach ($x->query('//main//div[@data-sv2-legacy]//img[not(ancestor::*[contains(@class,"hv2-cta-bg") or contains(@class,"hv2-clients")])]') as $img) {
            $this->assertNotSame('', trim($img->getAttribute('alt')), 'descriptive alt text');
            $this->assertSame('lazy', $img->getAttribute('loading'));
            $this->assertStringContainsString('.webp', $img->getAttribute('src'));
        }
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css');
    }
}
