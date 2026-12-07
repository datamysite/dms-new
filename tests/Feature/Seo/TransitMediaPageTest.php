<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /transit-media (service 7): rebuilt from the final "Transit Media Hub" copy in the hub design (DB rows).
 * Pins the brief's checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class TransitMediaPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/transit-media';

    private function texts(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_and_the_section_headings_in_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Transit Media Advertising in Dubai and the UAE'], $this->texts($x, '//h1'));

        $expected = ['What is transit media?', 'Dubai transit in numbers', 'Why transit advertising works in Dubai', 'Our transit media services',
            'Transit advertising costs in Dubai', 'Which transit format suits your audience?', 'Where we place your ads in Dubai',
            'Transit advertising across the UAE', 'Industries that get the most from transit media', 'RTA rules and approvals',
            'Why brands work with DataMySite on transit', 'Frequently asked questions'];
        $h2 = $this->texts($x, '//main//h2');
        $positions = [];
        foreach ($expected as $heading) {
            $found = array_keys(array_filter($h2, fn ($t) => $t === $heading));
            $this->assertCount(1, $found, "one H2: $heading");
            $positions[] = $found[0];
        }
        $this->assertSame($positions, array_values(array_unique($positions)));
        $this->assertSame($positions, array_values(array_filter($positions, fn ($p, $i) => $i === 0 || $p > $positions[$i - 1], ARRAY_FILTER_USE_BOTH)), 'in order');
    }

    /* trust strip (micro-bento): only the six copy strings, verbatim, no headings or extra words (owner's SEO rule) */
    public function test_trust_strip_has_only_the_six_copy_strings(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $strip = '//main//section[contains(@class,"sv2-tb") and @aria-label="Key Credentials and Reach"]';
        $this->assertSame(1, $x->query($strip)->length);
        $this->assertSame(['802.1M riders in 2025 (RTA)', '95.2M DXB passengers in 2025', '5.0 Google rating', 'Dubai, Abu Dhabi, Sharjah and Ajman',
            'RTA approved formats', 'Permits handled for you'], $this->texts($x, "$strip//li"));
        $this->assertSame(0, $x->query("$strip//h1 | $strip//h2 | $strip//h3 | $strip//h4 | $strip//p")->length, 'no titles or extra copy');
        $this->assertSame(1, $x->query('//*[@id="sv2-transit-trust"]')->length, 'no duplicate id');
        $order = array_map(fn ($n) => $n->getAttribute('id'), iterator_to_array($x->query('//main/div[@data-sv2-legacy]')));
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-transit-trust'], array_slice($order, 0, 2), 'logos right after the hero, then the trust strip (owner)');
    }

    public function test_price_table_and_audience_rows(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $rows = $this->texts($x, '//main//*[contains(@class,"sv2-transit-costs")]//table//tbody//tr/th');
        $this->assertCount(12, $rows, 'twelve formats in the cost table');
        $this->assertSame('Taxi rooftop screen', $rows[0]);
        $this->assertSame('Truck mobile billboard', $rows[11]);
        $this->assertCount(7, $this->texts($x, '//main//*[contains(@class,"sv2-transit-audience")]//table//tbody//tr'));
    }

    public function test_services_cards_link_to_each_format(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Taxi Advertising', 'Bus Advertising', 'Dubai Metro Advertising', 'Tram Advertising',
            'Airport Advertising', 'Airline Advertising', 'Boat Advertising', 'Truck Advertising'], $this->texts($x, '//main//*[contains(@class,"sv2-transit-services")]//h3'));
        $hrefs = array_map(fn ($a) => (string) parse_url($a->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//*[contains(@class,"sv2-transit-services")]//div[contains(@class,"sv2-format-body")]/a[contains(@class,"hv2-btn")]')));
        $this->assertSame(['/transit-media/taxi-advertising', '/transit-media/bus-advertising', '/transit-media/metro-ads', '/transit-media/tram-advertising',
            '/transit-media/airport-advertising', '/transit-media/airline-advertising', '/transit-media/boat-advertising', '/transit-media/truck-advertising'], $hrefs);
    }

    public function test_external_links_open_a_new_tab_and_the_rta_sources_are_linked(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        foreach ($x->query('//main//a[starts-with(@href,"http")]') as $a) {
            if (preg_match('#//(localhost|datamysite.com)[/:]#', $a->getAttribute('href') . '/')) continue;
            $this->assertSame('_blank', $a->getAttribute('target'), $a->getAttribute('href'));
        }
        $this->assertSame(1, $x->query('//main//a[contains(@href,"wam.ae/en/article/byr4mqv")]')->length);
        $this->assertSame(1, $x->query('//main//a[contains(@href,"media.dubaiairports.ae")]')->length);
    }

    public function test_faqs_and_structured_data(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertCount(15, $faq['mainEntity']);
        $this->assertSame('How much does transit advertising cost in Dubai?', $faq['mainEntity'][0]['name']);
        $this->assertSame('How do I get a quote?', $faq['mainEntity'][14]['name']);
    }

    public function test_hero_quote_line_form_and_no_3d_pieces(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $x = $this->xpath($html);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and ancestor::form[@data-sv2-lead]]')->length);
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner standing rule)');
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['[Keep', '[Button', '[Link', '[Video', 'Make Your Brand Unmissable', 'Transit Media Advertising in Dubai starts from AED 1,500'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
    }

    public function test_images_have_alt_lazy_loading_and_video_has_its_size(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        foreach ($x->query('//main//img[not(ancestor::*[contains(@class,"hv2-cta-bg") or contains(@class,"hv2-marquee-wrap")])]') as $img) {
            $this->assertNotSame('', trim($img->getAttribute('alt')), 'alt text: ' . $img->getAttribute('src'));
            $this->assertSame('lazy', $img->getAttribute('loading'));
        }
        $iframe = $x->query('//main//iframe')->item(0);
        $this->assertNotNull($iframe);
        $this->assertSame('560', $iframe->getAttribute('width'));
        $this->assertSame('315', $iframe->getAttribute('height'));
    }
}
