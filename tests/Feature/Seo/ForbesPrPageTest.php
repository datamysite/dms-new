<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /public-relations-pr-coverage/forbes (service 20): rebuilt from the "Forbes PR Coverage" page brief in the hub design
 * (DB rows). Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class ForbesPrPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/public-relations-pr-coverage/forbes';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Forbes PR Coverage in Dubai'], $this->cells($x, '//h1'));
        foreach (['Brands We Work With', 'Why Brands in the UAE Want Forbes Coverage', 'Editorial, Sponsored or Press Release: Three Ways Into Forbes',
                  'Our Forbes PR Services', 'How Much Does Forbes PR Coverage Cost?', 'How We Get You Into Forbes', 'Forbes Features We Have Placed',
                  'Benefits of Forbes Coverage', 'Speak With Our PR Team', 'What Our Clients Say', 'Forbes PR FAQs', "Let's Plan Your Forbes Feature"] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq") or @id="hv2-blogs"]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-forbes-why', 'sv2-forbes-routes', 'sv2-forbes-services', 'sv2-forbes-cost', 'sv2-forbes-process',
            'sv2-forbes-proof', 'sv2-forbes-benefits', 'sv2-forbes-team', 'sv2-what-our-clients-say', 'sv2-faq', 'sv2-forbes-quote-cta', 'hv2-blogs'], $order);
    }

    public function test_routes_services_proof_and_review(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Earned editorial coverage', 'Sponsored content and partner features', 'Press releases', 'Forbes magazine advertising', 'Forbes press release: what gets picked up'],
            $this->cells($x, '//main//div[@id="sv2-forbes-routes"]//h3'));
        $this->assertSame(['Founder and company profiles', 'Thought leadership articles', 'Forbes press release writing and distribution',
            'Sponsored features and interviews', 'Product and launch spotlights', 'Forbes councils and lists support'], $this->cells($x, '//main//div[@id="sv2-forbes-services"]//h3'));
        $this->assertSame(['Brief.', 'Angle and draft.', 'Pitch or book.', 'Live and report.'], $this->cells($x, '//main//div[@id="sv2-forbes-process"]//h3'));
        /* placed features: whether they were paid is not confirmed, so the tag is the client name only */
        $this->assertSame(['Karma Group', 'Karma Group'], $this->cells($x, '//main//div[@id="sv2-forbes-proof"]//span[contains(@class,"sv2-gn-tag")]'));
        $this->assertSame(2, $x->query('//main//div[@id="sv2-forbes-proof"]//a[starts-with(@href,"https://www.forbesmiddleeast.com/") and @target="_blank"]')->length);
        foreach ($x->query('//main//div[@id="sv2-forbes-proof"]//img') as $img) {
            $file = preg_replace('#^.*?/public/|\?.*$#', '', $img->getAttribute('src'));
            $this->assertFileExists(public_path($file));
        }
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
        $this->assertSame(['Mohammed Tariq'], $this->cells($x, '//main//div[@id="sv2-what-our-clients-say"]//figure//strong'));
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
    }

    public function test_structured_data_and_all_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $names = array_column($faq['mainEntity'], 'name');
        $this->assertCount(15, $names);
        $this->assertSame('How much does Forbes PR coverage cost?', $names[0]);
        $this->assertSame('Can I write "as seen in Forbes" on my website?', end($names));
    }

    public function test_meta_links_phrases_and_old_copy_is_gone(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Forbes PR Coverage &amp; Press Releases in Dubai | Forbes ME</title>', $html);
        $this->assertStringContainsString('Forbes PR coverage in Dubai: press releases from AED 1,500', $html);
        foreach (['Forbes PR', 'Forbes press release', 'Forbes PR coverage'] as $phrase) $this->assertStringContainsString($phrase, $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/public-relations-pr-coverage/gulf-news', '/public-relations-pr-coverage/khaleej-time',
                  '/get-featured-gulf-news-forbes-middle-east-pr'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        foreach (['Forbes UAE', 'Forbes Dubai', 'What We Offer', 'How to Secure PR Coverage', 'Why Forbes?', 'Available Publications', 'Related Reading'] as $old) {
            $this->assertStringNotContainsString($old, $html, "old copy: $old");
        }
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner)');
    }

    public function test_blogs_section_lists_forbes_posts_only(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $titles = $this->cells($x, '//main/section[@id="hv2-blogs"]//a[contains(@class,"hv2-blog")]//h3');
        $this->assertCount(3, $titles);
        /* the picks of the PR edit pack (2026-12-29) */
        $hrefs = array_map(fn ($a) => basename((string) parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($this->xpath($this->html(self::PATH))->query('//main//*[@id="hv2-blogs"]//a[@href]')));
        foreach (['get-featured-gulf-news-forbes-middle-east-pr', 'how-much-does-a-pr-agency-cost-in-dubai-in-2026-full-guide', 'pr-vs-advertising-vs-paid-media'] as $slug) $this->assertContains($slug, $hrefs);
    }

    public function test_images_icons_and_fast_mode(): void
    {
        $this->assertContains('forbes', config('v2.fast_pages'));
        $this->assertContains('forbes', config('v2.quiet_marquee'));
        $html = $this->html(self::PATH);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $this->assertSame([], array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons'])), 'every icon must be in bi-v2.css');
    }
}
