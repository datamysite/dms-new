<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class CostPerLeadPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/lead-generation/cost-per-lead';

    public function test_cost_per_lead_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $title = 'Cost Per Lead Dubai: 2027 CPL Benchmarks by Industry | DataMySite Marketing';
        $description = 'Average cost per lead in Dubai and the UAE, from approx AED 30 for home services to AED 400 for B2B. 2027 CPL benchmarks and pay per lead pricing.';
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame($title, $text($xpath->query('//title')->item(0)));
        $this->assertSame($description, $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame($title, $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'));
        $this->assertSame($description, $xpath->query('//meta[@name="twitter:description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Cost Per Lead in Dubai (CPL)', $text($xpath->query('//h1')->item(0)));
        $this->assertSame('Cost Per Lead', $text($xpath->query('//main//*[@aria-current="page"]')->item(0)), 'visible breadcrumb');

        foreach ([
            'About Our Cost Per Lead Service',
            'Brands We Work With',
            'Average Cost Per Lead in Dubai by Industry',
            'Pay Per Lead in Dubai: How It Works',
            'Case Studies',
            'What Changes Your Cost Per Lead',
            'How to Calculate Cost Per Lead',
            'How Much Does Lead Generation Cost in Dubai?',
            'Why Choose DataMySite for Cost Per Lead Campaigns',
            'Cost Per Lead FAQs',
            'Lead Cost Guides',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }
        foreach (['Cost Per Lead by Channel', 'Why Businesses Choose Pay Per Lead', 'How We Run CPL Campaigns'] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $heading . '"]')->length, "H3: $heading");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(6, $xpath->query('//main//table/tbody/tr')->length);
        foreach (['AED 40 to 200', 'AED 80 to 400', 'AED 200 to 600', 'AED 3,000 to 7,000', 'a cost per lead of AED 125', 'updated for 2027'] as $figure) {
            $this->assertStringContainsString($figure, $html);
        }
        foreach ([
            'You only pay for actual leads', 'Effective CPL campaigns UAE', 'Impact of Cost-Per-Lead Services',
            'Common methods include', 'Get Started with DataMySite Marketing Today',
        ] as $gone) {
            $this->assertStringNotContainsString($gone, $html);
        }

        foreach ([
            'lead generation services in Dubai' => '/lead-generation',
            'pay per lead vs retainer' => '/pay-per-lead-vs-retainer',
            'CPL vs CPA guide' => '/cpl-vs-cpa-uae',
        ] as $anchor => $path) {
            $this->assertSame(1, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '" and normalize-space(.)="' . $anchor . '"]')->length, "link: $anchor");
        }

        $cards = $xpath->query('//section[contains(@class,"hv2-blogs")]//div[contains(@class,"hv2-blog-grid")]/a');
        $this->assertSame(3, $cards->length);
        foreach (['cost-per-lead-dubai', 'how-much-does-lead-generation-really-cost-in-dubai-in-2026', 'cpl-vs-cpa-uae'] as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
            $src = $xpath->query('.//img', $cards->item($i))->item(0)->getAttribute('src');
            $this->assertDoesNotMatchRegularExpression('#storage/blogs/?(\?|$)#', $src, "card $slug has a real image");
        }

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $answers = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $a) {
            $answers[] = $text($a);
        }
        $this->assertCount(6, $questions);
        $this->assertSame('What is the average cost per lead in the UAE?', $questions[1]);
        $this->assertStringStartsWith('A qualified lead costs', $answers[0]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Cost Per Lead Services in Dubai', $service['name']);
        $this->assertSame('Pay per lead lead generation', $service['serviceType']);
        $this->assertSame(30, $service['offers']['lowPrice']);
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));
        $this->assertSame(['Home', 'Lead Generation', 'Cost Per Lead'], array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name'));
    }
}
