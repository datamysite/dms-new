<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class SeoAuditPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/seo-services/seo-audit';

    public function test_seo_audit_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $this->assertSame('SEO Audit in Dubai: What We Check and What It Costs', $text($xpath->query('//title')->item(0)));
        $this->assertSame('SEO audit in Dubai: crawl, indexation, Core Web Vitals, content, links and competitors, delivered as a per-URL fix list. Start with a free SEO audit.', $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);

        foreach ([
            'Free SEO Audit in Dubai: The 15-Point Check',
            'The Full Audit: 120 Checks in Six Areas',
            'What You Get',
            'SEO Audit Pricing and Timing',
            'SEO Audit Guides',
            "Find Out What's Holding Your Site Back",
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }
        foreach (['A Free Website SEO Audit for Small Businesses', 'Crawl and Indexation', 'Technical and Speed', 'On-Page', 'Content and Cannibalisation', 'Links and Toxicity', 'Competitors'] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $heading . '"]')->length, "H3: $heading");
        }
        /* plain text and button labels, not headings */
        foreach (['SEO insights', 'Free SEO audit first', 'SEO Is About Leads', 'Send Your URL', 'Start With the Free', 'See What Your Site Needs', 'blocking your rankings', 'The Free 15-Point Audit', 'Blogs'] as $plain) {
            foreach ($xpath->query('//main//*[self::h2 or self::h3 or self::h4 or self::h5]') as $h) {
                $this->assertStringNotContainsString($plain === 'Blogs' ? "\nBlogs" : $plain, $plain === 'Blogs' ? "\n" . $text($h) : $text($h));
            }
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $xpath->query('//main//*[@id="full-audit"]')->length);
        $this->assertSame(1, $xpath->query('//main//a[@href="#full-audit"]')->length);
        $this->assertStringContainsString('Full audit in 3 to 5 working days', $html);
        $this->assertStringContainsString('500 to 5,000 pages', $html);

        /* no em dash in the page's own copy (the two Google review quotes keep theirs) */
        foreach ($xpath->query('//main//div[@data-sv2-legacy and not(.//figure[contains(@class,"hv2-q")])]') as $row) {
            $this->assertStringNotContainsString('—', $row->textContent);
        }
        $this->assertStringStartsWith('N', $text($xpath->query('//main//span[contains(@class,"hv2-q-avatar")]')->item(0)));
        $this->assertStringContainsString('Nadia Al Farsi', $text($xpath->query('//main//figure[contains(@class,"hv2-q")]')->item(0)));

        $cards = $xpath->query('//section[contains(@class,"hv2-blogs")]//div[contains(@class,"hv2-blog-grid")]/a');
        $this->assertSame(3, $cards->length);
        foreach (['technical-seo-audit-checklist-dubai', 'why-website-not-ranking-dubai', 'ai-seo-dubai-business-rankings-2026'] as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
        }
        $this->assertStringNotContainsString('free-seo-audit"', $html);

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $q) {
            $questions[] = $text($q);
        }
        $answers = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $a) {
            $answers[] = $text($a);
        }
        $this->assertCount(8, $questions);
        $this->assertSame([
            'Is a free site audit tool enough?',
            'How is this different from a cheap SEO report?',
            'Can a small business get a free website SEO audit?',
        ], array_slice($questions, 2, 3));

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type once");
        }
        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('SEO Audit in Dubai', $service['name']);
        $this->assertSame('SEO audit', $service['serviceType']);
        $this->assertSame(['0', '3000'], array_column($service['offers'], 'price'));
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));

        // owner rule: every price in the copy says "approx." (the quote form's budget ranges are not prices)
        $copy = preg_replace('#<(select|script|style)\b.*?</\1>#is', ' ', $html);
        preg_match_all('/(approx\.\s+)?AED\s?[\d,]+/i', strip_tags($copy), $prices);
        $this->assertNotEmpty($prices[0]);
        $this->assertSame([], preg_grep('/^approx/i', $prices[0], PREG_GREP_INVERT), 'price without approx.');
    }
}
