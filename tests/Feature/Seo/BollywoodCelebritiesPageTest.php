<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /celebrity-marketing/bollywood-celebrities (service 24): rebuilt from the final copy in the hub design (DB rows).
 * Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class BollywoodCelebritiesPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/celebrity-marketing/bollywood-celebrities';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Bollywood Celebrity Ads in Dubai'], $this->cells($x, '//h1'));
        foreach (['How a Bollywood Endorsement Works', 'Why Bollywood Celebrity Ads Work in the UAE', 'Bollywood Celebrity Endorsement Formats',
                  'How Much Does a Bollywood Celebrity Endorsement Cost?', 'How We Book a Bollywood Celebrity for Your Ad', 'Usage Rights, Contracts and UAE Rules',
                  'Bollywood Celebrity Ads: Common Questions', 'Read More on Bollywood Marketing', 'Planning a Campaign with a Bollywood Star?'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq")]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-bollywood-short-answer', 'sv2-why-bollywood-works-in-the-uae', 'sv2-bollywood-endorsement-formats', 'sv2-bollywood-endorsement-cost',
            'sv2-how-we-book-a-bollywood-celebrity', 'sv2-bollywood-contracts-and-uae-rules', 'sv2-bollywood-expert-note', 'sv2-faq', 'sv2-bollywood-guides', 'sv2-bollywood-quote-cta'], $order);
        $this->assertSame(['TV and Digital Ad Films', 'Outdoor and Print Campaigns', 'Social Media Endorsements', 'Brand Ambassador Terms', 'Video Messages and Launch Content'],
            $this->cells($x, '//main//section[contains(@class,"sv2-bw-formats")]//h3'));
        $this->assertSame(['Brief.', 'Shortlist.', 'Offer and negotiation.', 'Contract.', 'Shoot and permits.', 'Launch and reporting.'],
            $this->cells($x, '//main//p[contains(@class,"sv2-step-title")]'));
        $this->assertSame(['Tier', 'Average in AED'], $this->cells($x, '//main//section[contains(@class,"sv2-bw-cost")]//thead//th'), 'no India fee column (owner)');
        $this->assertSame(['approx. AED 2,500,000', 'approx. AED 800,000', 'approx. AED 100,000', 'up to approx. AED 20,000'],
            $this->cells($x, '//main//section[contains(@class,"sv2-bw-cost")]//tbody//td[2]'));
        $this->assertStringContainsString('sv2-price-wrap', $x->query('//main//section[contains(@class,"sv2-bw-cost")]//h2/following-sibling::*[1]')->item(0)->getAttribute('class'), 'nothing between the heading and the table (owner)');
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
    }

    public function test_old_copy_slider_logos_and_brief_notes_are_gone(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['Transform Your Brand', 'Meet us at DataMySite', 'Premium Celebrity Partnerships', '[Keep', '[Link', '[Buttons', '[Show', '[Quote', '[5 cards', '[6 numbered'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
        foreach (['hv2-cs-viewport', 'hv2-marquee-track', 'hv2-q-track'] as $block) {
            $this->assertSame(0, $x->query('//main//*[contains(concat(" ", normalize-space(@class), " "), " ' . $block . ' ")]')->length, "block not in the brief: $block");
        }
    }

    public function test_structured_data_and_six_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertSame(['How much does a Bollywood celebrity charge for an ad in Dubai?', 'How far in advance should we book?',
            'Can a Bollywood star post about our brand on Instagram?', 'Can we use the ad outside the UAE?', 'Does the shoot have to be in Dubai?',
            'Will you tell us which stars are available?'], array_column($faq['mainEntity'], 'name'));
    }

    public function test_meta_canonical_links_hero_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Bollywood Celebrity Ads in Dubai | Book a Star | DataMySite Marketing</title>', $html);
        $this->assertStringContainsString('Book Bollywood stars for ads and brand endorsements in Dubai and the UAE. See AED fee tiers, usage rights, UAE permits and how a deal comes together.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/celebrity-marketing', '/how-much-does-celebrity-marketing-cost-in-dubai-in-2026', '/blogs',
                  '/working-with-bollywood-celebrities-for-effective-advertising-in-dubai-uae', '/impact-of-bollywood-celebrity-advertising-in-uae',
                  '/reach-the-indian-market-bollywood-celebrity-deals-await', '/star-appeal-brand-growth-bollywood-marketing-campaigns',
                  '/indian-film-influence-bollywood-celebrity-campaigns-today'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        $this->assertSame(0, $x->query('//main//a[contains(@href,"uaemc.gov.ae")]')->length, 'UAE Media Council is plain text (owner)');
        $this->assertStringContainsString('(UAE Media Council, WAM)', $x->query('//main')->item(0)->textContent);
        foreach (['https://www.mea.gov.in/population-of-overseas-indians', 'https://www.iifa.com/'] as $source) {
            $a = $x->query('//main//a[@href="' . $source . '"]');
            $this->assertSame(1, $a->length, "source link: $source");
            $this->assertSame('_blank', $a->item(0)->getAttribute('target'), "external links open in a new tab: $source");
        }
        $this->assertSame(0, $x->query('//main//div[@id="sv2-bollywood-quote-cta"]//div[contains(@class,"hv2-cta-copy")]//p//a')->length, 'no link in the final CTA text (owner)');
        $cards = '//main//div[@id="sv2-bollywood-guides"]//a[contains(@class,"hv2-blog")]';
        foreach (['//img', '//h3', '//p', '//small[contains(@class,"hv2-blog-meta")]'] as $part) $this->assertSame(5, $x->query($cards . $part)->length, "blog cards like the other pages: $part");
        $this->assertSame(1, substr_count($html, 'Check a Star\'s Availability → · <a href="https://api.whatsapp.com/'), 'hero quote line');
        $this->assertStringContainsString('/public/assets/img/service-new/entertainment.webp', $html, 'crowd hero photo');
        $this->assertStringNotContainsString('service-new/bollywood-celebrities', $html, 'old performer photo is gone');
        $this->assertSame(1, $x->query('//main//div[@id="sv2-bollywood-quote-cta"]//button[@data-sv2-open="sv2-quote-modal" and normalize-space(.)="Check a Star\'s Availability"]')->length);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Bollywood Celebrities" and ancestor::form[@data-sv2-lead]]')->length);
    }

    public function test_no_fee_footnote_and_guides_are_a_slider(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertStringNotContainsString('Averages are the midpoint', $x->query('//main')->item(0)->textContent, 'fee footnote removed (owner)');
        $box = '//main//div[@id="sv2-bollywood-guides"]//section[@data-sv2-carousel]';
        foreach (['sv2-car-prev', 'sv2-car-next'] as $arrow) {
            $this->assertSame(1, $x->query($box . '//button[@class="' . $arrow . '" and @aria-label]')->length, $arrow);
        }
        $this->assertSame(5, $x->query($box . '//div[@class="sv2-car-viewport"]/div[@class="sv2-car-track"]/a[@class="hv2-blog"]')->length);
        $this->assertSame(0, $x->query($box . '//a[@class="hv2-blog" and @data-reveal]')->length, 'off-screen slides must not wait for a reveal');
        $this->assertSame(0, $x->query($box . '//*[@class="hv2-blog-grid"]')->length, 'the grid class hides the 3rd card on tablets');
    }

    public function test_image_alt_lazy_loading_and_subset_icons(): void
    {
        $this->assertContains('bollywood-celebrities', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        foreach ($x->query('//main//div[@data-sv2-legacy]//img[not(ancestor::*[contains(@class,"hv2-cta-bg")])]') as $img) {
            $this->assertNotSame('', trim($img->getAttribute('alt')), 'descriptive alt text');
            $this->assertSame('lazy', $img->getAttribute('loading'));
            $this->assertMatchesRegularExpression('#\.(webp|avif)(\?|$)#', $img->getAttribute('src'));   /* one blog banner is AVIF */
        }
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css');
    }
}
