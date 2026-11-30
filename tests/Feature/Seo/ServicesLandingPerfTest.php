<?php

namespace Tests\Feature\Seo;

use Tests\TestCase;

/** /services PageSpeed rules (mobile run of 2026-11-30: LCP 4.5 s from a 298 KB CSS-background hero). */
class ServicesLandingPerfTest extends TestCase
{
    private function html(): string
    {
        return $this->get('https://datamysite.com/services')->assertOk()->getContent();
    }

    public function test_hero_photo_is_a_discoverable_responsive_image(): void
    {
        $html = $this->html();
        $this->assertMatchesRegularExpression('#<span class="svl-hero-photo"><img src="[^"]+services\.webp\?v=\d+"[^>]*>#', $html, 'the LCP photo is an <img>, not a CSS background');
        preg_match('#<span class="svl-hero-photo"><img[^>]*>#', $html, $m);
        foreach (['fetchpriority="high"', 'services-w720.webp?v=', 'sizes="(max-width: 991px) 99vw, 100vw"', 'width="2400" height="1600"'] as $part) {
            $this->assertStringContainsString($part, $m[0]);
        }
        $this->assertStringNotContainsString('loading="lazy"', $m[0]);
        $this->assertLessThan(45 * 1024, filesize(public_path('assets/img/title/services-w720.webp')), 'phone hero photo');
        $this->assertLessThan(60 * 1024, filesize(public_path('assets/img/title/services-w960.webp')));
    }

    public function test_decorative_hero_pieces_do_not_compete_with_the_photo(): void
    {
        preg_match('#<div class="svl-deco svl-deco--dark svl-deco--hero".*?</div>#s', $this->html(), $m);
        $this->assertStringNotContainsString('fetchpriority="high"', $m[0]);
        $this->assertStringContainsString('sizes="(max-width: 991px) 136px, 240px"', $m[0], 'phones take the 240 px file');
        $this->assertMatchesRegularExpression('#megaphone-240\.webp\?v=\d+ 240w#', $m[0], 'images are cached for a year: a re-encoded file needs a new address');
        $this->assertLessThan(10 * 1024, filesize(public_path('assets/img/3d/services/megaphone-240.webp')));
    }

    public function test_cards_offer_a_720_image_with_a_cache_version(): void
    {
        $html = $this->html();
        preg_match_all('#<span class="svl-card-media hv2-media">\s*<img [^>]*>#', $html, $cards);
        $this->assertGreaterThan(10, count($cards[0]));
        foreach ($cards[0] as $card) {
            if (str_contains($card, 'website-development')) continue; // a 1440x400 banner cropped to 16:10: a 720 file would be blurry
            $this->assertMatchesRegularExpression('#-w720\.webp\?v=\d+ 720w#', $card);
        }
        foreach (glob(public_path('assets/img/service-new/{sponsorships,experiential-marketing}-w960.webp'), GLOB_BRACE) as $f) {
            $this->assertLessThan(90 * 1024, filesize($f), basename($f));
        }
    }

    public function test_icon_subset_and_non_blocking_extra_css(): void
    {
        $html = $this->html();
        $this->assertStringContainsString('id="v2-icons"', $html);
        $this->assertStringNotContainsString('bootstrap-icons/bootstrap-icons.css', $html);
        $this->assertMatchesRegularExpression('#custom\.min\.css[^>]*media="print" onload="v2cs\(this\)"#', $html);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page (service icons come from the database) must be in bi-v2.css');
    }
}
