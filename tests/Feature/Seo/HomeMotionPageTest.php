<?php

namespace Tests\Feature\Seo;

use Tests\TestCase;

/** /home-motion: preview of the home page with scroll effects. The live home must stay unchanged and the preview unindexed. */
class HomeMotionPageTest extends TestCase
{
    public function test_preview_page_loads_the_motion_css_on_top_of_the_home_page(): void
    {
        $html = $this->get('/home-motion')->assertOk()->getContent();

        $this->assertStringContainsString('home-v2.', $html);
        $this->assertStringContainsString('home-motion-v2.', $html);
        $this->assertStringContainsString('id="hv2-hero"', $html);
    }

    public function test_live_home_does_not_load_the_motion_css(): void
    {
        $this->assertStringNotContainsString('home-motion-v2', $this->get('/')->assertOk()->getContent());
    }

    public function test_preview_page_is_noindex_on_the_live_host_and_the_home_is_not(): void
    {
        $robots = '<meta name="robots" content="noindex, nofollow">';

        $this->assertSame(1, substr_count($this->get('https://datamysite.com/home-motion')->getContent(), $robots));
        $this->assertStringNotContainsString($robots, $this->get('https://datamysite.com/')->getContent());
    }

    public function test_motion_script_runs_before_the_home_script(): void
    {
        $html = $this->get('/home-motion')->getContent();
        $motion = strpos($html, 'assets/js/home-motion-v2.');
        $home = strpos($html, 'assets/js/home-v2.');

        $this->assertNotFalse($motion);
        $this->assertGreaterThan($motion, $home, 'home-v2.js must see data-hscroll, so the motion script comes first');
        $this->assertStringNotContainsString('home-motion-v2', $this->get('/')->getContent());
    }

    public function test_home_script_leaves_sideways_sections_alone_and_reduced_motion_is_respected(): void
    {
        $home = file_get_contents(public_path('assets/js/home-v2.js'));
        $motion = file_get_contents(public_path('assets/js/home-motion-v2.js'));

        $this->assertStringContainsString("!cs.hasAttribute('data-hscroll')", $home);
        $this->assertStringContainsString(':not([data-hscroll] .hv2-stack-card)', $home);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $motion);
    }
}
