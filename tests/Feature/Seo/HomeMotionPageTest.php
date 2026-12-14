<?php

namespace Tests\Feature\Seo;

use Tests\TestCase;

/** The home page scroll flow (home-motion-v2.*): card deck and sideways Services / Case studies. */
class HomeMotionPageTest extends TestCase
{
    public function test_home_loads_the_motion_script_before_the_home_script(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $motion = strpos($html, 'assets/js/home-motion-v2.');

        $this->assertStringContainsString('assets/css/home-motion-v2.', $html);
        $this->assertNotFalse($motion);
        $this->assertGreaterThan($motion, strpos($html, 'assets/js/home-v2.'), 'home-v2.js must see data-hscroll, so the motion script comes first');
    }

    public function test_home_is_indexable_on_the_live_host(): void
    {
        $this->assertStringNotContainsString('content="noindex', $this->get('https://datamysite.com/')->getContent());
    }

    public function test_service_pages_do_not_load_the_home_scroll_flow(): void
    {
        $this->assertStringNotContainsString('home-motion-v2', $this->get('/seo-services')->assertOk()->getContent());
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
