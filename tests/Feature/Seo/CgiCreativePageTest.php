<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class CgiCreativePageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/creative-and-cgi-advertising/creative';

    public function test_creative_cgi_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $node->textContent)));
        $texts = fn (string $q) => array_map($text, iterator_to_array($xpath->query($q)));

        $this->assertSame('Creative CGI Ads UAE: CGI Concepts and Content for Brands', $text($xpath->query('//title')->item(0)));
        $this->assertSame('Creative CGI advertising for brands across the UAE: the ideas, styles and CGI content behind ads people share, from Abu Dhabi to Dubai and Sharjah.',
            $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(['Creative CGI Advertising in the UAE'], $texts('//h1'));

        $this->assertSame([
            'CGI Ads UAE Audiences Remember', 'Brands We Work With', 'Creative CGI Advertising, Explained', 'How We Develop a CGI Concept',
            'CGI Styles We Create', 'CGI Content Across the Emirates', 'Creative CGI Ideas by Industry', 'Creative Campaigns We Have Made',
            'What Creative CGI Costs', 'CGI Ideas and Guides', 'What Our Clients Say', 'Creative CGI Ads FAQs', 'Get a CGI Concept for Your Brand',
        ], $texts('//main//h2'));
        $h3 = $texts('//main//h3');
        foreach (['Understand the brand', 'Find the twist', 'Choose the setting and style', 'Storyboard and test', 'Photoreal', 'Stylised 3D', 'Surreal FOOH',
                  'Motion Graphics', 'Dubai', 'Abu Dhabi', 'Sharjah and the Northern Emirates'] as $h) {
            $this->assertContains($h, $h3, "H3: $h");
        }
        $this->assertSame(0, $xpath->query('//main//h4')->length, 'no H4 left in the page');
        $this->assertNotContains('What our customers say', $texts('//h2'));

        /* the four links of the brief and the mid page button */
        $path = fn ($a) => preg_replace('#^/datamysite#', '', (string) parse_url($a->getAttribute('href'), PHP_URL_PATH));
        $anchors = [];
        foreach ($xpath->query('//main//a[@href]') as $a) { $anchors[$text($a)] = $path($a); }
        $this->assertSame('/creative-and-cgi-advertising', $anchors['CGI advertising service in Dubai'] ?? null);
        $this->assertSame('/cgi-animation-ads-services-bring-your-ideas-to-life-today', $anchors['CGI animation guide'] ?? null);
        $this->assertSame('/cgi-ads-in-dubai-how-datamysite-combines-imagination-innovation-in-ad-campaigns', $anchors['CGI for product advertising guide'] ?? null);
        $this->assertSame('/creative-and-cgi-advertising', $anchors['CGI advertising Dubai page'] ?? null);
        $this->assertSame(1, $xpath->query('//main//button[@data-sv2-open="sv2-quote-modal"][contains(.,"Get My CGI Concept")]')->length);

        /* three pinned guides, in the brief's order */
        $guides = ['cgi-advertising-power-visual-storytelling-at-its-best', 'cgi-ads-in-dubai-how-datamysite-combines-imagination-innovation-in-ad-campaigns',
            'why-cgi-ads-are-revolutionizing-advertising-in-dubai'];
        $cards = $xpath->query('//div[contains(@class,"hv2-blog-grid")]/a');
        $this->assertSame(3, $cards->length);
        foreach ($guides as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
        }

        /* banned wording and dashes in the page's own copy */
        $main = $text($xpath->query('//main')->item(0));
        foreach (['Creative Advertising UAE', 'CGI campaigns Dubai', 'How DataMySite Marketing Delivers', 'Why Partner with DataMySite'] as $gone) {
            $this->assertStringNotContainsString($gone, $main);
        }
        foreach ($xpath->query('//main//div[@data-sv2-legacy] | //main//section[contains(@class,"sv2-faq")]') as $row) {
            $this->assertStringNotContainsString('—', $row->textContent);
            $this->assertStringNotContainsString('–', $row->textContent);
            $this->assertStringNotContainsString('DataMySite Marketing', $row->textContent);
        }
        $this->assertStringContainsString('approx. AED 25,000', $main);

        $questions = $texts('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]');
        $answers = $texts('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div');
        $this->assertSame([
            'What is creative CGI advertising?', 'Do you make CGI ads for brands outside Dubai?', 'What CGI styles can you create?',
            'How do you make sure the CGI fits our brand?', 'How long does a creative CGI ad take?', 'Can CGI content be used on every platform?',
        ], $questions);

        $ld = collect($this->jsonLd($html));
        $of = fn (string $type) => $ld->filter(fn ($j) => ($j['@type'] ?? null) === $type)->values();
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $of($type), "one $type block");
        }
        $service = $of('Service')[0];
        $this->assertSame(['Creative CGI Advertising in the UAE', 'CGI advertising', 'United Arab Emirates', 'DataMySite'],
            [$service['name'], $service['serviceType'], $service['areaServed'], $service['provider']['name']]);
        $this->assertSame($questions, array_column($of('FAQPage')[0]['mainEntity'], 'name'));
        $this->assertSame($answers, array_map(fn ($q) => trim($q['acceptedAnswer']['text']), $of('FAQPage')[0]['mainEntity']));
        $items = $of('BreadcrumbList')[0]['itemListElement'];
        $this->assertSame('Creative CGI Advertising in the UAE', end($items)['name']);
    }
}
