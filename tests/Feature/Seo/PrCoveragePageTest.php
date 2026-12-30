<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /public-relations-pr-coverage (service 3): rebuilt from the final "PR Agency Dubai" copy in the hub design (DB rows).
 * Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class PrCoveragePageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/public-relations-pr-coverage';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['PR Agency Dubai'], $this->cells($x, '//h1'));
        foreach (['A Dubai PR Agency Built Around Media Placement', 'UAE Publications We Place Brands In', 'PR Services in Dubai', 'Industries We Work With',
                  'Where Our Clients Have Been Featured', 'PR Results for UAE Brands', 'How Our PR Service Works', 'Speak With Our PR Team',
                  'Why Brands Pick DataMySite Marketing Over Other PR Agencies in Dubai', 'PR in Dubai, Abu Dhabi and Across the UAE', 'How Much Does a PR Agency in Dubai Cost?',
                  'What Clients Say About Our PR Team', 'Brands We Work With', 'PR Agency FAQs', 'Ready to Be Featured?', 'Related Reading', 'What a PR Company in Dubai Does for You', 'PR for Small Businesses, Corporates and Government Entities',
                  'Crisis Communication in Dubai', 'What PR Coverage in the UAE Looks Like', 'How Well-Known UAE Brands Use PR'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq") or @id="hv2-blogs"]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-pr-stats', 'sv2-pr-intro', 'sv2-pr-what-we-do', 'sv2-pr-publications', 'sv2-pr-services', 'sv2-pr-business-sizes', 'sv2-pr-industries',
            'sv2-pr-crisis', 'sv2-pr-featured-in', 'sv2-pr-coverage-types', 'sv2-pr-results', 'sv2-pr-startup-result', 'sv2-pr-brand-examples', 'sv2-pr-process', 'sv2-pr-team', 'sv2-pr-why', 'sv2-pr-uae-coverage',
            'sv2-pr-cost', 'sv2-what-our-clients-say', 'sv2-pr-client-quotes', 'sv2-faq', 'sv2-pr-quote-cta', 'hv2-blogs', 'sv2-pr-related-reading'], $order);
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
        /* no word splitting on this heading: it read as "Brandsweworkwith" */
        $this->assertSame(0, $x->query('//main//div[@id="sv2-brands-we-work-with"]//h2[@data-split]')->length);
    }

    public function test_publication_cards_services_industries_steps_and_prices(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $cards = '//main//div[@id="sv2-pr-publications"]//article[contains(@class,"sv2-format-card")]';
        $this->assertSame(['Forbes Middle East', 'Gulf News', 'Khaleej Times', 'Arabian News'], $this->cells($x, "$cards//h3"));
        $links = array_map(fn ($a) => basename((string) parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($x->query("$cards//a[contains(@class,\"hv2-btn\")]")));
        $this->assertSame(['forbes', 'gulf-news', 'khaleej-time', 'arabian-news'], $links);
        $this->assertSame(['Media Relations', 'Press Release Writing and Distribution', 'Leadership and Executive Positioning', 'Corporate Communications',
            'Crisis Communication', 'Monthly PR Retainers', 'Digital PR', 'Media Training and PR Advice'], $this->cells($x, '//main//div[@id="sv2-pr-services"]//h3'));
        $this->assertCount(12, $this->cells($x, '//main//ul[contains(@class,"sv2-pr-ind")]/li'));
        $this->assertSame(12, $x->query('//main//ul[contains(@class,"sv2-pr-ind")]/li/i[contains(@class,"bi-")]')->length, 'one icon per industry tile (owner)');
        /* the 2021 stat is laid out like the other three: number on top, label under it, without "since" (owner) */
        $stat = $x->query('//main//div[@id="sv2-pr-stats"]//div[contains(@class,"hv2-stat ")][4]/div');
        $this->assertSame(['hv2-stat-num hv2-display', 'hv2-stat-label'], array_map(fn ($n) => $n->getAttribute('class'), iterator_to_array($stat)));
        $this->assertSame(['2021', 'Placing UAE coverage'], [trim($stat->item(0)->textContent), trim($stat->item(1)->textContent)]);
        $this->assertSame(['Brief (day 1 to 2).', 'Angle and outlet plan (day 3 to 5).', 'Writing and approval (week 2).', 'Pitching and placement (week 2 to 4).', 'Report.'],
            $this->cells($x, '//main//p[contains(@class,"sv2-step-title")]'));
        $table = '//main//div[@id="sv2-pr-cost"]//table';
        $this->assertSame(['Service', 'Starting price', 'Best for'], $this->cells($x, "$table//thead//th"));
        $this->assertSame(['From AED 300 an hour', 'From AED 1,500', 'From AED 5,000 a month', 'From AED 5,000', 'From AED 8,000', 'From AED 15,000', 'From AED 15,000 a month', 'From AED 40,000 a month'],
            $this->cells($x, "$table//tbody//td[1]"));
    }

    public function test_each_outlet_appears_once_and_external_links_open_a_new_tab(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $grid = '//main//div[@id="sv2-pr-featured-in"]';
        $names = $this->cells($x, "$grid//h3");
        $this->assertSame(['Forbes', 'Gulf News', 'Khaleej Times', 'Arabian News', 'Arabian Business', 'Campaign Middle East', 'Communicate', 'Zawya'], array_slice($names, 0, 8));
        $this->assertSame(count($names), count(array_unique($names)), 'each outlet once');
        foreach ($x->query('//main//div[@data-sv2-legacy]//a[starts-with(@href,"http")]') as $a) {
            if (preg_match('#//(localhost|datamysite.com)[/:]#', $a->getAttribute('href') . '/')) continue;
            $this->assertSame('_blank', $a->getAttribute('target'), $a->getAttribute('href'));
        }
    }

    public function test_four_case_study_picks_and_old_copy_is_gone(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        /* the four picks in the large case-study slider (owner); no second slider from the old shared block */
        $this->assertSame(['Century Financial', 'SKIN111', 'Dubai Duty Free', 'Aswaaq'], $this->cells($x, '//main//div[@id="sv2-pr-results"]//h3/span[1]'));
        $this->assertSame(1, $x->query('//main//*[contains(@class,"hv2-cs-viewport")]')->length, 'one case study slider');
        $this->assertSame(1, $x->query('//main//div[@id="sv2-pr-results"]/section[@id="hv2-cases"]//*[contains(@class,"hv2-cs-viewport")]')->length, 'home-v2.js drives #hv2-cases');
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['PR guides', 'The Impact of', 'Why Choose Datamysite', 'Beyond Coverage', 'What a PR Retainer', 'Outlets We Work With', 'Available Publications',
                  'Khaleej Time ', '[Keep', '[Button', '[Link', '[H'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
        $this->assertSame(0, $x->query('//main//iframe')->length, 'old video embed is gone');
    }

    public function test_structured_data_and_twenty_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $names = array_column($faq['mainEntity'], 'name');
        $this->assertCount(20, $names);
        $this->assertSame(['What does a PR agency in Dubai do?', 'How much does PR cost in Dubai?'], array_slice($names, 0, 2));
        $this->assertSame('Do you offer PR in Arabic?', end($names));
    }

    public function test_meta_canonical_links_hero_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>PR Agency in Dubai | PR Company for UAE Media Coverage</title>', $html);
        $this->assertStringContainsString('PR agency in Dubai placing brands in Forbes Middle East, Gulf News, Khaleej Times and 30+ outlets. Retainers from AED 5,000 a month. Free PR plan in 60 minutes.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/public-relations-pr-coverage/forbes', '/public-relations-pr-coverage/gulf-news', '/public-relations-pr-coverage/khaleej-time',
                  '/public-relations-pr-coverage/arabian-news', '/how-much-does-a-pr-agency-cost-in-dubai-in-2026-full-guide',
                  '/luxury-pr-agency-dubai-tailored-pr-for-premium-brands', '/best-pr-agencies-in-dubai-for-strong-media-coverage', '/client-case-studies',
                  '/pr-vs-advertising-vs-paid-media', '/press-release-distribution', '/digital-pr', '/abu-dhabi', '/real-estate-pr', '/healthcare-pr', '/finance-fintech-pr', '/hospitality-pr'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        $this->assertSame(1, substr_count($html, 'Get a Free PR Plan in 60 Minutes →</a> · <a href="https://api.whatsapp.com/'), 'hero quote line as on the other pages: form link, then WhatsApp');
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Public Relations" and ancestor::form[@data-sv2-lead]]')->length);
        $this->assertSame(0, $x->query('//*[@id="sv2-quote-modal"]//select[@name="budget"]')->length);
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner)');
    }

    /* PageSpeed fixes from the staging report of 2026-12-04 */
    public function test_pagespeed_fixes_stay(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        foreach (['content-marketing', 'forbes', 'gulf-news', 'khaleej-time'] as $name) {
            $img = $x->query('//main//div[@data-sv2-legacy]//img[contains(@src,"service-new/' . $name . '-w960.webp")]')->item(0);
            $this->assertNotNull($img, $name);
            $this->assertStringContainsString("$name-w720.webp", $img->getAttribute('srcset'), "phone size: $name");
        }
        $icons = $x->query('//main//img[@class="sv2-pr-ico"]');
        $this->assertSame(8, $icons->length);
        foreach ($icons as $icon) {
            $this->assertStringContainsString('-w56.webp', $icon->getAttribute('src'), 'icons are shown at 56 px');
            $this->assertStringContainsString(' 2x', $icon->getAttribute('srcset'));
        }
        $this->assertLessThan(36 * 1024, filesize(public_path('assets/img/service-new/content-marketing-w960.webp')));
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('near.observe(sm.previousElementSibling)', $js, '"See More" lists are measured only near the screen');
        $this->assertStringNotContainsString('setTimeout(smCheck', $js, 'no layout read at start-up');
        $this->assertStringContainsString('if (textOnly) { buildMarks(); return; }', $js, 'clean pages place the page-name text without the measuring pass');
    }

    public function test_image_alt_lazy_loading_and_subset_icons(): void
    {
        $this->assertContains('public-relations-pr-coverage', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        foreach ($x->query('//main//div[@data-sv2-legacy]//img[not(ancestor::*[contains(@class,"hv2-cta-bg") or contains(@class,"hv2-marquee-wrap")])]') as $img) {
            $this->assertNotSame('', trim($img->getAttribute('alt')), 'descriptive alt text: ' . $img->getAttribute('src'));
            $this->assertSame('lazy', $img->getAttribute('loading'));
            $this->assertStringContainsString('.webp', $img->getAttribute('src'));
        }
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css');
    }
}
