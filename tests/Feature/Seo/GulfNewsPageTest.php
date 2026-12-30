<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /public-relations-pr-coverage/gulf-news (service 19): rebuilt from the "Gulf News PR Coverage" page brief in the hub design
 * (DB rows). Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class GulfNewsPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/public-relations-pr-coverage/gulf-news';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Gulf News PR Coverage in Dubai'], $this->cells($x, '//h1'));
        foreach (['Brands We Work With', 'Why UAE Brands Want Gulf News PR Coverage', 'How to Get Featured in Gulf News', 'Gulf News Press Release Writing and Distribution',
                  'Our Gulf News PR Services', 'Gulf News Advertising in the UAE', 'How We Get You Into Gulf News', 'Gulf News Stories We Have Placed', 'Speak With Our PR Team', 'What Our Clients Say',
                  'Gulf News PR FAQs', "Let's Plan Your Gulf News Story"] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq") or @id="hv2-blogs"]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-gn-why', 'sv2-gn-routes', 'sv2-gn-press-release', 'sv2-gn-services', 'sv2-gn-advertising', 'sv2-gn-cost',
            'sv2-gn-process', 'sv2-gn-proof', 'sv2-gn-examples', 'sv2-gn-team', 'sv2-what-our-clients-say', 'sv2-faq', 'sv2-gulf-news-quote-cta', 'hv2-blogs'], $order);
        /* placed stories: both are Gulf News partner content and say so */
        $this->assertSame(['SKIN111 · Partner content', 'SKIN111 · Partner content'], $this->cells($x, '//main//div[@id="sv2-gn-proof"]//span[contains(@class,"sv2-gn-tag")]'));
        $this->assertSame(2, $x->query('//main//div[@id="sv2-gn-proof"]//a[starts-with(@href,"https://gulfnews.com/") and @target="_blank"]')->length);
    }

    public function test_routes_services_steps_and_quote(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['News stories', 'Features and profiles', 'Expert comment', 'Sponsored content'], $this->cells($x, '//main//div[@id="sv2-gn-routes"]//h3'));
        $this->assertSame(['Press release writing and distribution', 'Feature story placement', 'Interviews and expert comment', 'Event coverage', 'Sponsored articles'],
            $this->cells($x, '//main//div[@id="sv2-gn-services"]//h3'));
        $this->assertSame(['Brief.', 'Angle.', 'Writing.', 'Pitching or booking.', 'Report.'], $this->cells($x, '//main//div[@id="sv2-gn-process"]//h3'));
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
        $this->assertSame('Mohammed Tariq', $this->cells($x, '//main//figure[contains(@class,"hv2-q ")]//strong')[0]);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Gulf News" and ancestor::form[@data-sv2-lead]]')->length);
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
        $this->assertSame('How do I get featured in Gulf News?', $names[0]);
        $this->assertSame('Does a story in the printed paper also appear on gulfnews.com?', end($names));
    }

    public function test_meta_links_and_old_copy_is_gone(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Gulf News Press Release &amp; PR Coverage in Dubai | DataMySite Marketing</title>', $html);
        $this->assertStringContainsString('Gulf News press release writing and PR coverage in Dubai.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/public-relations-pr-coverage', '/public-relations-pr-coverage/forbes', '/public-relations-pr-coverage/khaleej-time', '/public-relations-pr-coverage/arabian-news',
                  '/how-much-does-a-pr-agency-cost-in-dubai-in-2026-full-guide'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        foreach (['AED 3,000', 'Placement Guide', 'belong to our team', 'What We Offer', 'Why choose DataMySite', 'Available Publications'] as $old) {
            $this->assertStringNotContainsString($old, $html, "old copy: $old");
        }
        $this->assertSame(1, substr_count($html, 'Get a Free Gulf News PR Plan →</a> · <a href="https://api.whatsapp.com/'));
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner)');
    }

    public function test_images_icons_and_fast_mode(): void
    {
        $this->assertContains('gulf-news', config('v2.fast_pages'));
        $this->assertContains('gulf-news', config('v2.quiet_marquee'));
        $html = $this->html(self::PATH);
        $img = $this->xpath($html)->query('//main//div[@id="sv2-gn-why"]//img')->item(0);
        $this->assertSame('lazy', $img->getAttribute('loading'));
        $this->assertNotSame('', $img->getAttribute('alt'));
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $this->assertSame([], array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons'])), 'every icon must be in bi-v2.css');
    }

    public function test_blogs_section_lists_this_newspapers_posts(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $titles = $this->cells($x, '//main/section[@id="hv2-blogs"]//a[contains(@class,"hv2-blog")]//h3');
        $this->assertCount(3, $titles);
        /* the picks of the PR edit pack (2026-12-29) */
        $hrefs = array_map(fn ($a) => basename((string) parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($this->xpath($this->html(self::PATH))->query('//main//*[@id="hv2-blogs"]//a[@href]')));
        foreach (['pr-coverage-dubai-gulf-news-khaleej-times', 'how-much-does-a-pr-agency-cost-in-dubai-in-2026-full-guide', 'how-to-measure-pr-success'] as $slug) $this->assertContains($slug, $hrefs);
    }

}
