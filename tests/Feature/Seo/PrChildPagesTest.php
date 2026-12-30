<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * The 7 pages under /public-relations-pr-coverage from the "PR Services SEO Edit Pack" (DB rows, sections .sv2-prc).
 */
class PrChildPagesTest extends TestCase
{
    use CrawlsPages;

    /** slug => [H1, number of FAQs, has a process book] */
    private const PAGES = [
        'press-release-distribution' => ['Press Release Distribution in Dubai', 14, true],
        'digital-pr' => ['Digital PR Agency in Dubai', 13, true],
        'abu-dhabi' => [null, 12, true],
        'real-estate-pr' => [null, 12, false],
        'healthcare-pr' => [null, 12, true],
        'finance-fintech-pr' => [null, 12, true],
        'hospitality-pr' => [null, 12, false],
    ];

    public function test_each_page_has_the_agreed_structure(): void
    {
        config(['v2.process_book' => true]);

        foreach (self::PAGES as $slug => [$h1, $faqs, $book]) {
            $html = $this->html("/public-relations-pr-coverage/$slug");
            $x = $this->xpath($html);

            $this->assertSame(1, $x->query('//h1')->length, "$slug: one H1");
            if ($h1) $this->assertSame($h1, trim($x->query('//h1')->item(0)->textContent));

            $rows = [];
            foreach ($x->query('//main/div[@data-sv2-legacy]') as $n) $rows[] = $n->getAttribute('id');
            $this->assertSame('sv2-brands-we-work-with', $rows[0], "$slug: brands row first");
            $this->assertSame("sv2-$slug-quote-cta", end($rows), "$slug: final CTA last");

            $this->assertStringContainsString('Get a Free PR Plan in 60 Minutes', $html, "$slug: hero quote line");
            $this->assertSame($faqs, $x->query('//*[contains(concat(" ",@class," ")," hv2-faq-q ")]')->length, "$slug: visible FAQs");
            $this->assertSame($book, str_contains($html, 'sv2-ill'), "$slug: process book");

            $schema = [];
            foreach ($x->query('//script[@type="application/ld+json"]') as $n) {
                $data = json_decode(trim($n->textContent), true);
                $this->assertNotNull($data, "$slug: JSON-LD parses");
                foreach ($data['@graph'] ?? [$data] as $node) $schema[$node['@type'] ?? '?'][] = $node;
            }
            $this->assertCount(1, $schema['Service'] ?? [], "$slug: one Service");
            $this->assertCount(1, $schema['FAQPage'] ?? [], "$slug: one FAQPage");
            $this->assertCount($faqs, $schema['FAQPage'][0]['mainEntity'], "$slug: FAQ schema count");
            $this->assertNotEmpty($schema['BreadcrumbList'] ?? [], "$slug: breadcrumb");

            foreach ($x->query('//main//script|//main//style') as $n) $n->parentNode->removeChild($n);
            $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $x->query('//main')->item(0)->textContent, "$slug: brand name");
        }
    }

    /** Owner rule: service pages are interactive (.claude/rules/service-page-ux.md). */
    public function test_pr_blocks_are_made_interactive_without_hiding_text_from_the_html(): void
    {
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        foreach (['.sv2-prc .sv2-prc-grid', 'ul.sv2-prc-numbers', 'ul.sv2-prc-order', 'ul.sv2-prc-cross', "setAttribute('role', 'tablist')", "removeAttribute('data-reveal')"] as $hook) {
            $this->assertStringContainsString($hook, $js);
        }
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-ux-panel { grid-area: 1 / 1;', $css);
        $this->assertStringContainsString('@media (prefers-reduced-motion: reduce) {', $css);
    }

    /** Owner rule: no flat white cards with a coloured top line; card sets are 3D liquid glass. */
    public function test_card_sets_use_the_liquid_glass_surface(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2[data-sv2-group="public-relations-pr-coverage"] .sv2-legacy .sv2-wrap-card:not(.sv2-wrap-card--media)', $css);
        $this->assertStringNotContainsString("\n.sv2 .sv2-legacy .sv2-wrap-card:not(", $css);   // other services keep their own cards
        $this->assertStringContainsString('@keyframes sv2-gl-float', $css);
        $this->assertStringContainsString('.hv2-asleep .sv2-wrap-grid::before', $css);
    }
}
