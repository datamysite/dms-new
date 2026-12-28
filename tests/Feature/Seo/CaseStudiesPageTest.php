<?php

namespace Tests\Feature\Seo;

use Tests\TestCase;

/* /client-case-studies: flat hero with a light photo, case studies first, structured data that matches the cards. */
class CaseStudiesPageTest extends TestCase
{
    private function page(): string
    {
        return $this->get('/client-case-studies')->assertOk()->getContent();
    }

    public function test_hero_has_no_3d_pieces_and_a_light_photo(): void
    {
        $html = $this->page();
        foreach (['csv-deco', 'csv-trophy', 'faqs.png'] as $gone) {
            $this->assertStringNotContainsString($gone, $html);
        }
        $hero = substr($html, $a = strpos($html, 'id="hv2-hero"'), strpos($html, 'id="csv-cases"') - $a);
        $this->assertStringNotContainsString('data-tilt', $hero);
        $this->assertSame(2, substr_count($html, 'data-tilt-max="4"'), 'the two cards of the last section lean on hover');
        foreach (['faqs.webp', 'faqs-w720.webp'] as $photo) {
            $this->assertStringContainsString($photo, $html);
            $this->assertLessThan(90 * 1024, filesize(public_path('assets/img/title/' . $photo)));
        }
    }

    public function test_case_studies_come_first_and_the_schema_matches_the_cards(): void
    {
        $html = $this->page();
        $this->assertLessThan(strpos($html, 'id="csv-intro"'), strpos($html, 'id="csv-cases"'));

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $lists = array_values(array_filter(array_map(fn ($j) => json_decode($j, true), $m[1]), fn ($d) => ($d['@type'] ?? '') === 'CollectionPage'));
        $this->assertCount(1, $lists);
        $this->assertSame(substr_count($html, 'class="open-case-study'), $lists[0]['mainEntity']['numberOfItems']);
    }
}
