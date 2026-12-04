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
        foreach (['How Signing an Athlete Works', 'Why Sports Personalities Ads Work in Dubai', 'Matching the Sport to Your Audience',
                  'Sports Celebrity Marketing Formats', 'How Much Does an Athlete Endorsement Cost?', 'How We Sign an Athlete for Your Brand',
                  'What Makes an Athlete Contract Different', 'Athlete Endorsement Rules in the UAE', 'Sports Celebrity Endorsements: Common Questions',
                  'Read More on Sports Marketing', 'Looking for the Right Athlete?'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq")]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-sports-short-answer', 'sv2-why-sports-personalities-work-in-the-uae', 'sv2-matching-sport-to-audience',
            'sv2-sports-marketing-formats', 'sv2-athlete-endorsement-cost', 'sv2-how-we-sign-an-athlete', 'sv2-athlete-contracts',
            'sv2-athlete-endorsement-rules-uae', 'sv2-sports-expert-note', 'sv2-faq', 'sv2-sports-guides', 'sv2-sports-quote-cta'], $order);
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
    }

    public function test_sport_table_formats_steps_fees_and_rules(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $table = '//main//table[contains(@class,"sv2-compare-table")]';
        $this->assertSame(['Sport', 'Who follows it in the UAE', 'Brands it suits'], $this->cells($x, "$table//thead//th"));
        $this->assertSame(['Cricket', 'Football', 'Tennis and golf', 'Motorsport', 'Combat sports', 'Padel, running and fitness'], $this->cells($x, "$table//tbody//th[@scope=\"row\"]"));
        $this->assertSame(['Ad Films and Print', 'Social Media Endorsements', 'Brand Ambassador Deals', 'Launches and Store Openings',
            'Meet and Greets and Signing Sessions', 'Corporate Events and Clinics'], $this->cells($x, '//main//section[contains(@class,"sv2-sp-formats")]//h3'));
        $this->assertSame(['Brief.', 'Shortlist.', 'Offer.', 'Contract.', 'Permits and logistics.', 'Delivery and report.'],
            $this->cells($x, '//main//p[contains(@class,"sv2-step-title")]'));
        $this->assertSame(['about AED 10,000 per post', 'about AED 27,500 per post', 'about AED 800,000 per deal', 'about AED 4,350,000 per year', 'On request'],
            $this->cells($x, '//main//section[contains(@class,"sv2-bw-cost")]//tbody//td[3]'));
        $this->assertSame(['Injury and form.', 'Team sponsor conflicts.', 'Kit and logos.', 'Blackout dates.', 'Morality clause.',
            'Social media posts.', 'Public events.', 'Gaming and betting brands.'], $this->cells($x, '//main//section[contains(@class,"sv2-cel-rules")]//li/b'));
    }

    public function test_old_copy_slider_logos_and_brief_notes_are_gone(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['Why Partner with Athletes', 'Making Sports Marketing Work for You', 'About Sports Personalities Advertisement', '[Keep', '[Buttons', '[Show', '[Quote', '[6 cards', '[6 numbered', '[/'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
        foreach (['hv2-cs-viewport', 'hv2-marquee-track', 'hv2-q-track'] as $block) {
            $this->assertSame(0, $x->query('//main//*[contains(concat(" ", normalize-space(@class), " "), " ' . $block . ' ")]')->length, "block not in the brief: $block");
        }
        $this->assertSame(0, $x->query('//main//iframe')->length, 'old video embed is gone');
    }

    public function test_structured_data_and_six_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertSame(['How much does it cost to sign a sports celebrity in Dubai?', 'Can an athlete appear at our store launch or corporate event?',
            'What happens if the athlete gets injured before the campaign?', 'Can the athlete wear their team kit in our ad?',
            'Can a betting brand sign an athlete in the UAE?', 'How far ahead should we book?'], array_column($faq['mainEntity'], 'name'));
    }

    public function test_meta_canonical_links_hero_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Sports Celebrity Endorsements in Dubai | DataMySite Marketing</title>', $html);
        $this->assertStringContainsString('Sign athletes for ads, endorsements and event appearances in Dubai and the UAE. Sports that suit your brand, AED fee tiers, contracts and UAE permits.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/celebrity-marketing', '/blogs', '/athletic-influence-growth-sports-celebrity-marketing', '/sports-personality-endorsements-uae-dubai',
                  '/how-much-does-celebrity-marketing-cost-in-dubai-in-2026', '/how-to-hire-a-celebrity-for-your-event-in-dubai-2026-guide'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        /* owner: no source links on this page for now (2026-12-01) */
        $external = array_filter(iterator_to_array($x->query('//main//div[@data-sv2-legacy]//a[starts-with(@href,"http")]')),
            fn ($a) => !preg_match('#//(localhost|DataMySite Marketing\.com|api\.whatsapp\.com)#', $a->getAttribute('href')));
        $this->assertSame([], $external, 'no external source links');
        $cards = '//main//div[@id="sv2-sports-guides"]//a[contains(@class,"hv2-blog")]';
        foreach (['//img', '//h3', '//p', '//small[contains(@class,"hv2-blog-meta")]'] as $part) $this->assertSame(4, $x->query($cards . $part)->length, "blog cards like the other pages: $part");
        $this->assertSame(1, substr_count($html, 'Find an Athlete for Your Brand → · <a href="https://api.whatsapp.com/'), 'hero line, plain text (owner)');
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

    public function test_signing_section_has_a_picture_and_fee_table_follows_its_heading(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $box = '//main//div[@id="sv2-sports-short-answer"]//section[contains(@class,"sv2-agency") and contains(@class,"sv2-sp-signing")]';
        $this->assertSame(1, $x->query($box . '//div[@class="sv2-agency-body"]/h2')->length);
        $this->assertSame(1, $x->query($box . '//figure[@class="sv2-agency-media"]/img[contains(@src,"athlete-signing-teamwork-w720.webp") and @srcset and @width and @height]')->length);
        $this->assertSame(0, $x->query('//main//*[contains(@class,"sv2-cel-answer")]')->length, 'old answer box');
        $cost = '//main//section[contains(@class,"sv2-bw-cost")]//h2';
        $this->assertStringContainsString('sv2-price-wrap', $x->query($cost . '/following-sibling::*[1]')->item(0)->getAttribute('class'), 'nothing between the heading and the table (owner)');
        $this->assertStringContainsString('.sv2-sp-signing .sv2-agency-media { position: static; aspect-ratio: 4 / 3; }', file_get_contents(public_path('assets/css/service-v2.css')));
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
        foreach ($x->query('//main//div[@data-sv2-legacy]//img[not(ancestor::*[contains(@class,"hv2-cta-bg")])]') as $img) {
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
