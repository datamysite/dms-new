<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class CgiAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/creative-and-cgi-advertising';

    public function test_cgi_advertising_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $node->textContent)));
        $texts = fn (string $q) => array_map($text, iterator_to_array($xpath->query($q)));

        $this->assertSame('CGI Advertising Dubai: CGI and FOOH Ads, Costs and Examples', $text($xpath->query('//title')->item(0)));
        $this->assertSame('CGI ads and FOOH campaigns in Dubai from approx. AED 25,000. 3D product visuals, CGI animation and launch films, with clear costs, timelines and examples.',
            $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(['CGI Advertising in Dubai'], $texts('//h1'));

        $this->assertSame([
            'CGI Ads That Make Dubai Stop and Share', 'Brands We Work With', 'CGI Advertising, Explained', 'A CGI Studio in Dubai Since 2021',
            'Our CGI Ad Formats', 'Where CGI Ads Run', 'Latest CGI and Creative Campaigns', 'CGI Advertising Costs in Dubai', 'How We Make Your CGI Ad',
            'CGI, FOOH or Real Outdoor: Which to Use', 'CGI Advertising Guides', 'What Our Clients Say', 'CGI Advertising Dubai FAQs', 'Get Your CGI Ad Plan in 60 Minutes',
        ], $texts('//main//h2'));
        foreach (['Why CGI Ads Work in Dubai', 'FOOH Films', '3D Product Visuals', 'CGI and 3D Animation', 'AR and VR Experiences', 'Cinematic Launch Films',
                  'What Changes the Price', 'Brief and concept', '3D build', 'Animation and render', 'Launch and results'] as $h3) {
            $this->assertContains($h3, $texts('//main//h3'), "H3: $h3");
        }
        $this->assertNotContains('What our customers say', $texts('//h2'), 'footer reviews popup title is not a heading');
        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertContains('CGI Advertising in Dubai', $texts('//nav[contains(@class,"breadcrumb") or contains(@aria-label,"readcrumb")]//li'));

        /* links of the brief: outdoor once, /creative only from the formats line, no old "Learn More" */
        $path = fn ($a) => preg_replace('#^/datamysite#', '', (string) parse_url($a->getAttribute('href'), PHP_URL_PATH));
        $links = array_map($path, iterator_to_array($xpath->query('//main//a[@href]')));
        $count = array_count_values($links);
        foreach (['/outdoor-advertising', '/creative-and-cgi-advertising/creative', '/transit-media/taxi-advertising', '/advertising-cost-in-dubai-complete-2026-price-list'] as $once) {
            $this->assertSame(1, $count[$once] ?? 0, "linked once: $once");
        }
        $this->assertSame(1, $xpath->query('//main//a[@href="#hv2-form"][contains(.,"Get My CGI Plan")]')->length);

        $guides = ['why-cgi-ads-are-revolutionizing-advertising-in-dubai', 'cgi-animation-ads-services-bring-your-ideas-to-life-today',
            'cgi-advertising-power-visual-storytelling-at-its-best', 'cgi-ads-in-dubai-how-datamysite-combines-imagination-innovation-in-ad-campaigns'];
        $cards = $xpath->query('//div[contains(@class,"hv2-blog-grid")]/a');
        $this->assertSame(4, $cards->length);
        foreach ($guides as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
        }

        foreach (['Creative and CGI Advertising Dubai', 'CGI animation for advertising UAE', 'Learn More', 'Benefits of Creative'] as $gone) {
            $this->assertStringNotContainsString($gone, $text($xpath->query('//main')->item(0)));
        }
        /* the page's own copy (database rows and FAQ): no em dash, no "DataMySite Marketing" outside the blog cards */
        foreach ($xpath->query('//main//div[@data-sv2-legacy] | //main//section[contains(@class,"sv2-faq")]') as $row) {
            $this->assertStringNotContainsString('—', $row->textContent);
            $this->assertStringNotContainsString('DataMySite Marketing', $row->textContent);
        }
        $this->assertStringStartsWith('O', $text($xpath->query('//main//span[contains(@class,"hv2-q-avatar")]')->item(0)));

        $questions = $texts('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]');
        $answers = $texts('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div');
        $this->assertCount(8, $questions);
        $this->assertSame('How much does CGI advertising cost in Dubai?', $questions[0]);

        $ld = collect($this->jsonLd($html));
        $of = fn (string $type) => $ld->filter(fn ($j) => ($j['@type'] ?? null) === $type)->values();
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $of($type), "one $type block");
        }
        $this->assertCount(0, $of('LocalBusiness'));
        $service = $of('Service')[0];
        $this->assertSame(['CGI Advertising in Dubai', 'CGI advertising', 'Dubai', 'DataMySite', '25000', 'AED'],
            [$service['name'], $service['serviceType'], $service['areaServed'], $service['provider']['name'], $service['offers']['price'], $service['offers']['priceCurrency']]);
        $this->assertSame($questions, array_column($of('FAQPage')[0]['mainEntity'], 'name'));
        $this->assertSame($answers, array_map(fn ($q) => trim($q['acceptedAnswer']['text']), $of('FAQPage')[0]['mainEntity']));
        $items = $of('BreadcrumbList')[0]['itemListElement'];
        $this->assertSame('CGI Advertising in Dubai', end($items)['name']);
    }
}
