<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /public-relations-pr-coverage/khaleej-time (service 21): rebuilt from the "Khaleej Times Press Release and PR Coverage" page
 * brief in the hub design (DB rows). Pins the brief's technical checklist so a later section edit cannot silently undo it.
 */
class KhaleejTimesPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/public-relations-pr-coverage/khaleej-time';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_headings_and_section_order(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['Khaleej Times Press Release and PR Coverage'], $this->cells($x, '//h1'));
        foreach (['Brands We Work With', 'Who Reads Khaleej Times', 'What Makes a Khaleej Times Press Release Get Published', 'Our Khaleej Times Press Release Service',
                  'Other Ways to Get Featured in Khaleej Times', 'Khaleej Times Advertising', 'From Your News to a Published Story', 'Khaleej Times Stories We Have Worked On',
                  'Speak With Our PR Team', 'What Our Clients Say', 'Other Publications We Place Brands In', 'Khaleej Times Press Release FAQs',
                  "Let's Plan Your Khaleej Times Coverage", 'Latest PR Insights'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq") or @id="hv2-blogs"]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-brands-we-work-with', 'sv2-kt-about', 'sv2-kt-publish', 'sv2-kt-service', 'sv2-kt-routes', 'sv2-kt-ads', 'sv2-kt-cost', 'sv2-kt-process',
            'sv2-kt-proof', 'sv2-kt-examples', 'sv2-kt-team', 'sv2-what-our-clients-say', 'sv2-available-publications', 'sv2-faq', 'sv2-khaleej-time-quote-cta', 'hv2-blogs'], $order);
        /* headings are revealed whole, so text readers keep the spaces */
        $this->assertSame(0, $x->query('//main//h2[@data-split]')->length);
    }

    public function test_services_routes_proof_and_quote(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $this->assertSame(['A clear UAE angle', 'The news in the opening line', 'Facts the editor can check', 'Someone who answers the phone', 'Which Khaleej Times section fits your news'], $this->cells($x, '//main//div[@id="sv2-kt-publish"]//h3'));
        $this->assertSame(['Business and sector features', 'Interviews and expert comment', 'Event coverage', 'Sponsored content'], $this->cells($x, '//main//div[@id="sv2-kt-routes"]//h3'));
        $this->assertSame(['A 20 minute call.', 'Our recommendation.', 'Draft and approval.', 'Pitch and follow up.', 'Coverage report.'], $this->cells($x, '//main//div[@id="sv2-kt-process"]//h3'));
        $hrefs = array_map(fn ($n) => $n->getAttribute('href'), iterator_to_array($x->query('//main//div[@id="sv2-kt-proof"]//a[@href]')));
        $this->assertCount(2, $hrefs);
        foreach ($hrefs as $h) $this->assertStringStartsWith('https://www.khaleejtimes.com/kt-network/', $h);
        foreach ($x->query('//main//div[@id="sv2-kt-proof"]//img') as $img) {
            $this->assertFileExists(public_path(preg_replace('#^.*?/public/#', '', (string) parse_url($img->getAttribute('src'), PHP_URL_PATH))));
        }
        $this->assertSame(1, $x->query('//main//cite[normalize-space(.)="Abhishek, DataMySite Marketing"]')->length);
        $this->assertSame('Mohammed Tariq', $this->cells($x, '//main//figure[contains(@class,"hv2-q ")]//strong')[0]);
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Khaleej Times" and ancestor::form[@data-sv2-lead]]')->length);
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
        $this->assertCount(17, $names);
        $this->assertSame('How do I submit a press release to Khaleej Times?', $names[0]);
        $this->assertSame('Do you also place stories in other UAE publications?', $names[8]);
    }

    public function test_meta_links_and_old_copy_is_gone(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Khaleej Times Press Release &amp; PR Coverage | DataMySite</title>', $html);
        $this->assertStringContainsString('Khaleej Times press release writing from AED 1,500 and sponsored features from AED 15,000.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//a[@href]')));
        foreach (['/public-relations-pr-coverage', '/public-relations-pr-coverage/forbes', '/public-relations-pr-coverage/gulf-news', '/public-relations-pr-coverage/arabian-news'] as $path) {
            $this->assertNotEmpty(array_filter($hrefs, fn ($h) => str_ends_with($h, $path)), "internal link: $path");
        }
        foreach (['leading Khaleej Times PR', 'Why Get Featured', 'Benefits of a Khaleej Times', 'Our Khaleej Times PR Services', 'image14', 'Frequently Asked Questions'] as $old) {
            $this->assertStringNotContainsString($old, $html, "old copy: $old");
        }
        $this->assertSame(1, substr_count($html, 'Plan My Khaleej Times Release →</a> · <a href="https://api.whatsapp.com/'));
        $this->assertSame(0, $x->query('//div[contains(@class,"sv2h-deco")]')->length, 'no 3D pieces (owner)');
    }

    public function test_blogs_section_lists_this_newspapers_posts(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $titles = $this->cells($x, '//main/section[@id="hv2-blogs"]//a[contains(@class,"hv2-blog")]//h3');
        $this->assertCount(3, $titles);
        /* the picks of the PR edit pack (2026-12-29) */
        $hrefs = array_map(fn ($a) => basename((string) parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($x->query('//main//*[@id="hv2-blogs"]//a[@href]')));
        foreach (['how-to-get-your-business-featured-in-khaleej-times-in-2026', 'pr-coverage-dubai-gulf-news-khaleej-times', 'how-much-does-a-pr-agency-cost-in-dubai-in-2026-full-guide'] as $slug) $this->assertContains($slug, $hrefs);
    }

}
