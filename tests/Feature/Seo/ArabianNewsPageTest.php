<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /public-relations-pr-coverage/arabian-news (service 22): rebuilt from the "Arabian News PR Coverage" content brief in the
 * hub design (DB rows). Pins the brief's technical checklist so a later section edit cannot silently undo it.
 */
class ArabianNewsPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/public-relations-pr-coverage/arabian-news';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Arabian News PR Coverage in Dubai'], $this->cells($x, '//h1'));
        foreach (['Brands We Work With', 'Why Arabian Business Is the Arabian News Title Leaders Read', 'How to Get Featured in Arabian Business',
                  'Arabian Business Press Release Writing', 'Our Arabian Business PR Services', 'Arabian Business Advertising',
                  'How Our Arabian News PR Coverage Works', 'Speak With Our PR Team', 'What Our Clients Say', 'Other Publications We Place Brands In',
                  'Arabian News PR Coverage FAQs', "Let's Plan Your Arabian Business Story"] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq") or @id="hv2-blogs"]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-an-about', 'sv2-an-routes', 'sv2-an-release', 'sv2-an-services', 'sv2-an-ads',
            'sv2-an-process', 'sv2-an-team', 'sv2-what-our-clients-say', 'sv2-an-publications', 'sv2-faq', 'sv2-arabian-news-quote-cta', 'hv2-blogs'], $order);
        /* the body jumps from H2 to H3 only, never to H4 or H5 */
        $this->assertSame(0, $x->query('//main//div[starts-with(@id,"sv2-an-")]//*[self::h4 or self::h5]')->length);
    }

    public function test_routes_services_and_review(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Business news', 'Leadership interviews and profiles', 'Expert comment', 'Sponsored content and partnerships', 'Awards, events and lists'],
            $this->cells($x, '//main//div[@id="sv2-an-routes"]//h3'));
        $this->assertSame(['Story finding', 'Press release writing and pitching', 'Executive positioning', 'Sponsored features', 'Awards and speaking'],
            $this->cells($x, '//main//div[@id="sv2-an-services"]//h3'));
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
        $this->assertSame('Mohammed Tariq', $this->cells($x, '//main//div[@id="sv2-what-our-clients-say"]//figure//strong')[0]);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
    }

    public function test_structured_data_and_eight_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertSame(['Is Arabian News the same as Arabian Business?', 'How do I get featured in Arabian Business?',
            'Can you guarantee Arabian News PR coverage?', 'What kind of companies does Arabian Business cover?',
            'Can a small business get Arabian News PR coverage?', 'How long does it take?',
            'Do you write the press release or do we?', 'How do you report on results?'], array_column($faq['mainEntity'], 'name'));
    }

    public function test_meta_links_and_old_copy_is_gone(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Arabian News PR Coverage in Dubai, UAE | DataMySite</title>', $html);
        $this->assertStringContainsString('We place your story in Arabian Business', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/public-relations-pr-coverage', '/public-relations-pr-coverage/forbes', '/public-relations-pr-coverage/gulf-news', '/public-relations-pr-coverage/khaleej-time'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        /* the 30 external outlet links are gone; arabianbusiness.com stays as the one source */
        $this->assertSame(0, $x->query('//main//div[contains(@class,"pub-item")]')->length);
        $this->assertSame(1, $x->query('//main//a[contains(@href,"arabianbusiness.com")]')->length);
        foreach (['PR Agency Dubai', 'Why Choose DataMySite', 'Impact of PR Coverage', 'mailto:contact@datamysite.com"><strong>', 'What We Offer', 'Available Publications'] as $old) {
            $this->assertStringNotContainsString($old, $html, "old copy: $old");
        }
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $x->query('//main')->item(0)->textContent);
        $this->assertStringNotContainsString('service-new/arabian-news.jpg', $html, 'old photo carries another newspaper\'s masthead');
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner)');
    }

    public function test_images_icons_and_fast_mode(): void
    {
        $this->assertContains('arabian-news', config('v2.fast_pages'));
        $this->assertContains('arabian-news', config('v2.quiet_marquee'));
        $html = $this->html(self::PATH);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $this->assertSame([], array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons'])), 'every icon must be in bi-v2.css');
    }
}
