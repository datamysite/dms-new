<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * PageSpeed work: real minified assets, critical (first-screen) CSS inlined with every stylesheet non-blocking,
 * no layout reads while the page's scripts start, third-party scripts released outside the measuring window.
 * Rebuild the assets with tools/build-assets.ps1, then the critical CSS with tools/make-critical-all.ps1.
 */
class AssetPipelineTest extends TestCase
{
    use CrawlsPages;

    private const CRITICAL = [
        '/' => 'home', '/about-us' => 'about', '/contact-us' => 'contact', '/faq' => 'faq', '/blogs' => 'blogs', '/blogs/categories' => 'blogs-categories',
        '/client-case-studies' => 'case-studies', '/privacy-policy' => 'privacy', '/terms-conditions' => 'terms', '/services' => 'services-landing', '/seo-services' => 'service',
    ];

    private function src(string $rel): string
    {
        return file_get_contents(public_path($rel));
    }

    public function test_served_min_files_are_really_minified_and_newer_than_their_source(): void
    {
        $pairs = [];
        foreach (glob(public_path('assets/{css,js}/*-v2*.min.{css,js}'), GLOB_BRACE) as $min) {
            $pairs[] = $min;
        }
        foreach (['css/custom', 'css/main', 'css/responsive', 'js/main', 'js/enquiry', 'js/newsletter', 'js/input'] as $base) {
            $ext = str_starts_with($base, 'css') ? 'css' : 'js';
            $pairs[] = public_path("assets/$base.min.$ext");
        }
        $this->assertGreaterThan(25, count($pairs));
        foreach ($pairs as $min) {
            $this->assertFileExists($min);
            $source = preg_replace('/\.min\.(css|js)$/', '.$1', $min);
            $this->assertGreaterThanOrEqual(filemtime($source), filemtime($min), basename($min) . ' is older than its source: run tools/build-assets.ps1');
            $this->assertLessThan(filesize($source), filesize($min), basename($min) . ' is not smaller than its source');
            if (str_ends_with($min, '.js') && filesize($source) > 3000) {
                $this->assertLessThan(filesize($source) * 0.8, filesize($min), basename($min) . ' is not really minified');
            }
        }
    }

    public function test_critical_css_mode_works_when_switched_on_and_the_files_are_fresh(): void
    {
        config(['v2.critical_css' => true]);
        $newest = 0;
        foreach (glob(public_path('assets/css/*.css')) as $css) {
            if (!preg_match('/\.(min|critical)\.css$/', $css)) $newest = max($newest, filemtime($css));
        }
        foreach (self::CRITICAL as $name) {
            $f = public_path("assets/css/$name.critical.css");
            if (!is_file($f) || filemtime($f) + 120 < $newest) {
                $this->markTestSkipped('critical CSS is stale (optional mode, off by default): run tools/make-critical-all.ps1 to test it');
            }
        }
        foreach (self::CRITICAL as $path => $name) {
            $file = public_path("assets/css/$name.critical.css");
            $this->assertFileExists($file, "$name critical CSS: run tools/make-critical-all.ps1");
            $this->assertLessThan(80 * 1024, filesize($file), "$name critical CSS is too large");
            $this->assertStringNotContainsString('__PUBLIC__/', $this->html($path), "$path leaves the placeholder in the page");

            $html = $this->html($path);
            $this->assertStringContainsString('<style id="v2-critical">', $html, "$path does not inline its critical CSS (stale file? re-run tools/make-critical-all.ps1)");
            $this->assertStringNotContainsString('__PUBLIC__', $html, $path);
            // every stylesheet link, outside <noscript>, loads without blocking the first paint
            $outside = preg_replace('#<noscript>.*?</noscript>#s', '', $html);
            preg_match_all('#<link\b[^>]*rel="stylesheet"[^>]*>#i', $outside, $links);
            $this->assertNotEmpty($links[0], $path);
            foreach ($links[0] as $link) {
                $this->assertStringContainsString('media="print"', $link, "$path has a render-blocking stylesheet: $link");
                $this->assertStringContainsString('onload="v2cs(this)"', $link, $path);
            }
        }
    }

    public function test_critical_css_is_off_by_default_and_the_good_blocking_css_path_is_served(): void
    {
        $this->assertFalse(config('v2.critical_css'), 'critical + async CSS scored 76-85 in PageSpeed; blocking minified CSS scored 98/98');
        foreach (array_keys(self::CRITICAL) as $path) {
            $html = $this->html($path);
            $this->assertStringNotContainsString('id="v2-critical"', $html, "$path inlines critical CSS although the mode is off");
            $outside = preg_replace('#<noscript>.*?</noscript>#s', '', $html);
            preg_match_all('#<link\b[^>]*rel="stylesheet"[^>]*>#i', $outside, $links);
            $core = array_filter($links[0], fn ($l) => preg_match('#(bootstrap\.min|home-v2-shell|/home-v2[.-])#', $l));
            $this->assertNotEmpty($core, "$path core stylesheets");
            foreach ($core as $link) {
                $this->assertStringNotContainsString('media="print"', $link, "$path: core stylesheets must stay render-blocking: $link");
            }
        }
    }

    public function test_hero_stays_visible_when_the_deferred_script_runs_late(): void
    {
        $css = file_get_contents(public_path('assets/css/home-v2.css'));
        // visible after hv2-js is added ...
        $this->assertStringContainsString('.hv2-js .hv2 .hv2-hero--fast [data-reveal]:not(.is-in) { opacity: 1; translate: none; scale: 1; }', $css);
        $this->assertStringContainsString('.hv2-js .hv2 .hv2-hero--fast [data-split]:not(.is-in) .hv2-w > span { opacity: 1; transform: none; }', $css);
        // ... and hidden only while the loader curtain is up
        $this->assertStringContainsString('html.hv2-loading.hv2-js .hv2 .hv2-hero--fast [data-reveal]:not(.is-in) { opacity: 0;', $css);
        $this->assertStringContainsString('html.hv2-loading.hv2-js .hv2 .hv2-hero--fast [data-split]:not(.is-in) .hv2-w > span { opacity: 0;', $css);
        // the overrides come after the original hero rules, so they win
        $this->assertGreaterThan(strpos($css, '.hv2-js .hv2 .hv2-hero--fast [data-split]:not(.is-in) .hv2-w > span { transform: translateY(35%)'), strpos($css, '.hv2-js .hv2 .hv2-hero--fast [data-split]:not(.is-in) .hv2-w > span { opacity: 1; transform: none; }'));
    }

    public function test_critical_css_keeps_the_hidden_state_of_the_drawer_and_the_first_paint_loader(): void
    {
        $css = $this->src('assets/css/home.critical.css');
        $this->assertMatchesRegularExpression('/\.hs-drawer\{[^}]*(transform|visibility|display)/', $css, 'the mobile drawer must be hidden at first paint');
        $this->assertStringContainsString('html.hv2-loading', $css, 'loader overlay');
        $this->assertMatchesRegularExpression('/\.hs-nav,[^{]*\{display:none\}/', $this->src('assets/css/service.critical.css'), 'the desktop nav is hidden on phones at first paint');
    }

    public function test_blogs_hero_is_compact_and_has_no_3d_pieces(): void
    {
        $view = file_get_contents(resource_path('views/web/blogs-v2.blade.php'));
        preg_match('~<section class="hv2-hero.*?</section>~s', $view, $m);
        foreach (['blv-deco--hero2', 'blv-hs'] as $bad) {
            $this->assertStringNotContainsString($bad, $m[0], "blogs hero must not contain $bad");
        }
        $css = file_get_contents(public_path('assets/css/blogs-v2.css'));
        $this->assertStringContainsString('hv2-streaks', $m[0], 'the line streaks stay');
        $this->assertStringNotContainsString('hv2-enquiry-form', $m[0], 'the form lives in the sticky sidebar, not in the hero');
        // sticky consultation sidebar: a 2-column wrapper down to the Explore section, form pulled up into the hero
        $this->assertMatchesRegularExpression('~<aside class="blv-side" id="hv2-form".*?blv-sticky.*?hv2-enquiry-form.*?</aside>~s', $view);
        $this->assertStringContainsString('.blv-side .blv-sticky { position: sticky; top: calc(var(--header-h, 148px) + 16px); align-self: start; }', $css);
        $this->assertStringNotContainsString('--blv-body', $css, 'the form does not overlap the hero');
        $this->assertStringContainsString('.blv-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));', $css, 'two cards per row');
        $this->assertStringContainsString('@media (max-width: 1023px)', $css);
        $this->assertStringContainsString('.blv-side .blv-sticky { position: static; }', $css, 'sticky is off below 1024px');
        // no ancestor of the form may clip or scroll (it would break sticky)
        $this->assertMatchesRegularExpression('~\.hv2 \.blv-layout \{ overflow: visible;~', $css);
        $this->assertDoesNotMatchRegularExpression('~\.blv-layout-grid\s*\{[^}]*overflow~', $css);
        $this->assertDoesNotMatchRegularExpression('~\.blv-main\s*\{[^}]*overflow~', $css);
    }

    public function test_blog_detail_has_compact_hero_no_3d_and_sticky_form_sidebar(): void
    {
        $view = file_get_contents(resource_path('views/web/blog-detail-v2.blade.php'));
        preg_match('~<section class="hv2-hero.*?</section>~s', $view, $m);
        foreach (['bdv-hero-photo', 'bdv-deco--hero2', 'bdv-hs', 'hv2-enquiry-form'] as $bad) {
            $this->assertStringNotContainsString($bad, $m[0], "blog detail hero must not contain $bad");
        }
        $this->assertStringNotContainsString('$bdvStage(', $view, 'no 3D stages on the blog page');
        $this->assertStringContainsString('bdv-hero-meta', $m[0], 'author and date sit in the hero, after the title');
        $this->assertStringNotContainsString('class="author"', $view);
        $this->assertMatchesRegularExpression('~<aside class="bdv-side" id="hv2-form".*?bdv-sticky.*?hv2-enquiry-form.*?</aside>~s', $view);
        $css = file_get_contents(public_path('assets/css/blog-detail-v2.css'));
        $this->assertStringNotContainsString('bdv-photo-drift', $css);
        $this->assertStringContainsString('.bdv-side .bdv-sticky { position: sticky; top: calc(var(--header-h, 148px) + 16px); align-self: start; }', $css);
        $this->assertStringContainsString('.bdv-side .bdv-sticky { position: static; }', $css, 'sticky is off below 1024px');
        $this->assertMatchesRegularExpression('~\.hv2 \.bdv-article-sec \{ overflow: visible; \}~', $css);
        $this->assertDoesNotMatchRegularExpression('~\.bdv-layout-grid\s*\{[^}]*overflow~', $css);
        $this->assertDoesNotMatchRegularExpression('~\.bdv-main\s*\{[^}]*overflow~', $css);
    }

    public function test_hub_guides_decorative_image_is_hidden_on_phones(): void
    {
        $css = file_get_contents(public_path('assets/css/service.css'));
        $this->assertStringContainsString("@media (max-width: 767px) {\n  .hub-guides::after { display: none; }", str_replace("\r", '', $css));
        $this->assertStringContainsString("'.hub-guides, .hs-header", file_get_contents(base_path('tools/make-critical.ps1')), 'the critical generator always keeps the hub-guides rules (mobile hide rule included)');
        $this->assertStringContainsString('service.css?v=', $this->get('/seo-services')->getContent(), 'the legacy service.css link is versioned so a stale browser cache cannot keep the old rules');
    }

    public function test_legacy_service_bullets_keep_their_left_padding(): void
    {
        // custom.css forces `.post-container li { padding-inline-start: 0 !important }`; without a matching !important the coral bullet overlaps the text
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        // the card lists of the SEO audit page (.sv2-au-*) draw their own padding, so only they are left out, at the same specificity (:where)
        $this->assertStringContainsString('.sv2 .sv2-legacy ul:not(.nav):where(:not([class*="sv2-au-"])) > li { position: relative; padding-left: 26px !important; padding-inline-start: 26px !important;', $css);
    }

    public function test_blog_detail_title_is_full_width_and_article_gap_matches_the_form_gap(): void
    {
        $css = file_get_contents(public_path('assets/css/blog-detail-v2.css'));
        $this->assertStringContainsString('.bdv-hero-body, .bdv-hero-body h1 { max-width: none; }', $css);
        $this->assertStringContainsString('.hv2 .bdv-article-sec { padding-top: clamp(28px, 3.5vw, 56px); }', $css);
        $this->assertStringContainsString('column-gap: clamp(28px, 3.5vw, 56px)', $css, 'same gap between the article and the form');
    }

    public function test_blog_detail_hero_shows_the_read_time_from_the_database(): void
    {
        $view = file_get_contents(resource_path('views/web/blog-detail-v2.blade.php'));
        preg_match('~<div class="bdv-hero-meta">.*?</div>~s', $view, $m);
        $this->assertStringContainsString('$data->read_time', $m[0], 'read time (minutes, key read_time) sits next to author and date');
        $this->assertStringContainsString('min read', $m[0]);
    }

    public function test_services_landing_has_no_clientele_section(): void
    {
        $view = file_get_contents(resource_path('views/web/services-landing-v2.blade.php'));
        $this->assertStringNotContainsString('svl-clientele', $view);
        $this->assertStringContainsString('svl-clients', $view, 'the brands section stays');
    }

    public function test_global_marketing_side_images_are_hidden_on_phones(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2[data-sv2-group="global-marketing"] .sv2-legacy img[src*="/section-images/"] { display: none; }', $css);
        foreach (['/global-marketing', '/global-marketing/china-marketing'] as $path) {
            $this->assertStringContainsString('data-sv2-group="global-marketing"', $this->html($path), "$path carries the group hook the rule needs");
        }
    }

    public function test_service_hero_lower_3d_piece_sits_in_the_far_left_corner(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2h-hs--n2 { left: clamp(-50px, -1.5vw, -10px); bottom: -3%; transform: scale(.62); }', $css, 'the lower 3D piece stays out of the hero copy');
    }

    public function test_outdoor_advertising_pages_have_no_3d_pieces_in_the_hero(): void
    {
        $paths = [];
        foreach (app('router')->getRoutes()->getRoutes() as $route) {
            $uri = $route->uri();
            /* bridge-panels is left out: it answers 500 on live too (no service row), a separate problem */
            /* the services-slug URLs (outdoor-abu-dhabi, outdoor-sharjah) are 301s to the real page */
            if (!in_array($uri, ['outdoor-advertising/outdoor-abu-dhabi', 'outdoor-advertising/outdoor-sharjah', 'outdoor-advertising/outdoor-ajman'], true) && $uri !== 'outdoor-advertising/billboards-advertising/bridge-panels' && in_array('GET', $route->methods(), true) && !str_contains($uri, '{') && ($uri === 'outdoor-advertising' || str_starts_with($uri, 'outdoor-advertising/'))) {
                $paths[] = '/' . $uri;
            }
        }
        $this->assertGreaterThanOrEqual(10, count($paths));
        foreach ($paths as $path) {
            $html = $this->html($path);
            $this->assertStringContainsString('data-sv2-group="outdoor-advertising"', $html, $path);
            $this->assertStringNotContainsString('sv2h-deco', $html, "$path hero must have no 3D pieces");
            /* the same quote line as the main outdoor page, and no hero buttons or badges */
            $this->assertSame(1, substr_count($html, 'Get a Quote in 60 Minutes →</a> · <a href="https://api.whatsapp.com/'), "$path hero quote line");
            $this->assertStringNotContainsString('class="sv2-hero-ctas"', $html, $path);
            $this->assertStringNotContainsString('class="sv2-hero-chips"', $html, $path);
        }
        $this->assertStringContainsString('sv2h-deco', $this->html('/digital-marketing'), 'other service groups keep their hero pieces');
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("var textOnly = root.classList.contains('sv2-clean');", $js, 'clean pages keep only the large page-name text');
        $this->assertStringContainsString("if (!textOnly) layer.innerHTML = '<span class=\"sv2-amb-glow", $js, 'no glow or dot grid');
        $this->assertStringContainsString('if (!textOnly && wide && total < DECO.PAGE_CAP) {', $js, 'no 3D objects beside the sections');
        $this->assertStringContainsString("m.className = 'sv2-amb-mark", $js, 'the page-name text stays');
        $css = str_replace("", '', file_get_contents(public_path('assets/css/service-v2.css')));
        $this->assertStringContainsString(".sv2.sv2-clean .hv2-globe,
.sv2.sv2-clean .hv2-process-fx,\n.sv2.sv2-clean .sv2-legacy::after { display: none; }", $css, 'no globe or process rings on outdoor pages');
    }

    public function test_service_hero_title_first_variant_is_driven_by_a_database_class(): void
    {
        $view = file_get_contents(resource_path('views/web/services-v2/page.blade.php'));
        $this->assertStringContainsString("sv2-hero-title-first", $view, 'marker class on the hero text column (database content)');
        $this->assertStringContainsString("sv2-hero-body--title", $view);
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2 .sv2-hero .sv2-hero-body--title h1 {', $css, 'h1 = large headline');
        $this->assertStringContainsString('.sv2 .sv2-hero .sv2-hero-body--title h2 {', $css, 'h2 = sub line in the classic h4 size');
    }

    public function test_database_section_blocks_for_the_outdoor_page_are_styled(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-explain-grid', '.sv2-explain-media', '.sv2-projects', '.hv2-clients h2::before'] as $sel) {
            $this->assertStringContainsString($sel, $css, "$sel styles the database section markup");
        }
    }

    public function test_agency_section_styles_exist_for_the_database_block(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-agency-grid', '.sv2-agency-media', '.sv2-agency-quote'] as $sel) {
            $this->assertStringContainsString($sel, $css, "$sel styles the agency database section");
        }
    }

    public function test_formats_carousel_styles_and_script_exist(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-car-viewport', '.sv2-car-track', '.sv2-format-card', '.sv2-car-nav button'] as $sel) {
            $this->assertStringContainsString($sel, $css, "$sel styles the formats carousel");
        }
        $this->assertStringContainsString('grid-auto-columns: calc((100% - 2 * var(--gap)) / 3)', $css, '3 cards per view on desktop');
        $this->assertStringContainsString('scroll-padding-inline: var(--peek)', $css, 'a sliver of the next and previous card shows on desktop too');
        $this->assertStringContainsString('scroll-padding-inline: 44px 20px', $css, 'phones keep a sliver of the previous card on the left too');
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('[data-sv2-carousel]', $js);
        $this->assertStringContainsString("getComputedStyle(track).columnGap", $js, 'step uses the resolved gap, not the unresolved custom property');
    }

    public function test_celebrity_layout_styles_and_reveal_script_exist(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-cel-services .sv2-car-track > * { scroll-snap-align: start; }', '.sv2-process--wide-foot p.sv2-process-foot { max-width: none; }',
                  '.sv2-roster-row', '.sv2-vet-panel', 'grid-template-columns: repeat(8, minmax(0, 1fr))', '.sv2-ind.is-ready .sv2-ind-panel'] as $part) {
            $this->assertStringContainsString($part, $css);
        }
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('[data-sv2-reveal]', $js);
        $this->assertStringContainsString("e.pointerType === 'mouse'", $js, 'hover opens a panel for a mouse only');
        $this->assertStringContainsString("box.classList.add('is-ready')", $js, 'without the script every text stays visible');
    }

    public function test_locations_map_styles_and_script_exist(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-loc-grid', '.sv2-loc-map', '.sv2-loc-mk', '.sv2-loc-card[hidden]', '.sv2-loc-map .leaflet-container'] as $sel) {
            $this->assertStringContainsString($sel, $css, "$sel styles the locations map section");
        }
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('[data-sv2-locations]', $js);
        $this->assertStringContainsString("c.hidden = c.getAttribute('data-loc') !== id", $js, 'one card follows the selected marker');
        $this->assertStringContainsString("new IntersectionObserver", $js);
        $this->assertStringContainsString("rootMargin: '400px 0px'", $js, 'Leaflet and the map tiles load only when the map box nears the viewport');
        foreach (['leaflet.js', 'leaflet.css'] as $v) {
            $this->assertFileExists(public_path("assets/vendor/leaflet/$v"), "vendored $v");
        }
        $this->assertSame('puJW3E/qXDqYp9IfhAI54BJEaWIfloJ7JWs7OeD5i6ruC9JZL1gERT1wjtwXFlh7CjE7ZJ+/vcRZRkIYIb6p4g==', base64_encode(hash_file('sha512', public_path('assets/vendor/leaflet/leaflet.js'), true)), 'leaflet.js is the unmodified cdnjs 1.9.4 build');
    }

    public function test_prices_table_styles_exist_for_the_database_section(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-price-table', $css);
        $this->assertStringContainsString('@media (max-width: 575px) {' . "\n" . '  .sv2 .sv2-legacy .sv2-price-table th', str_replace("\r", '', $css), 'price table is tightened on phones');
    }

    public function test_process_timeline_block_keeps_its_home_look_inside_service_pages(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2 .sv2-legacy .sv2-on-dark .hv2-step-badge span:not(.badge) { color: var(--green) !important; }', $css, 'step number stays readable on its white badge');
        $this->assertStringContainsString('.sv2 .sv2-legacy .hv2-process h2::before { display: none; }', $css);
        $this->assertStringContainsString('.sv2 .sv2-legacy .hv2-step p { font-size: 15px !important;', $css, 'step text keeps the home page size');
    }

    public function test_lead_form_block_is_kept_by_the_service_template_and_not_yet_connected(): void
    {
        $view = file_get_contents(resource_path('views/web/services-v2/page.blade.php'));
        $this->assertStringContainsString('//form[not(contains(concat(" ", normalize-space(@class), " "), " sv2-lead-form "))]', $view, 'the marked lead form is the one extra form the template keeps');
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("form[data-sv2-lead]", $js);
        $this->assertStringContainsString("var endpoint = form.getAttribute('data-endpoint');", $js, 'submission target comes from the database content; empty = not connected yet');
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-lead-form', '.sv2-planner--cta', '.sv2-field-err'] as $sel) { $this->assertStringContainsString($sel, $css); }
    }

    public function test_reviews_come_from_one_helper_and_the_outdoor_faqs_are_on_the_home_page_too(): void
    {
        require_once resource_path('views/web/home-v2/helpers.php');
        $reviews = v2_reviews();
        $this->assertCount(9, $reviews);
        $this->assertCount(4, $reviews[0], 'name, time, colour, text');
        $score = v2_google_score();
        $this->assertSame(['rating', 'total', 'url', 'stars'], array_keys($score));
        $this->assertStringContainsString('<svg', $score['stars']);
        $home = file_get_contents(resource_path('views/web/home-v2.blade.php'));
        $this->assertStringContainsString('$hv2Reviews = v2_reviews();', $home, 'the home page and the service sections share the review data');
        $this->assertStringContainsString("'How much does outdoor advertising cost in Dubai?'", $home, 'outdoor FAQs are stored in the home FAQ topic "outdoor" too');
        $this->assertStringContainsString("'How do you measure results?'", $home);
    }

    public function test_service_faq_rows_have_unique_ids_one_schema_and_every_list_works(): void
    {
        $view = file_get_contents(resource_path('views/web/services-v2/page.blade.php'));
        $this->assertStringContainsString('id="sv2-faq{{ $sec->id }}-q{{ $k }}"', $view, 'question ids carry the row id: two FAQ rows must not share ids');
        $this->assertStringContainsString('empty($sv2FaqSchemaDone)', $view, 'one FAQPage block per page');
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("\$\$('[data-sv2-faq]').forEach(function (faq) {", $js, 'every FAQ list on the page is interactive');
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-testi h2.hv2-h2', '.sv2-testi p.sv2-testi-intro', '.sv2-cta h2.hv2-cta-title'] as $sel) { $this->assertStringContainsString($sel, $css, 'reused home blocks keep the home look inside the legacy wrapper'); }
    }

    public function test_outdoor_advertising_page_speed_fixes(): void
    {
        $view = file_get_contents(resource_path('views/web/services-v2/page.blade.php'));
        $this->assertStringContainsString("(jpe?g|png|webp)$#i", $view, 'a hero stored as .webp still finds its -w960 sibling for phones');
        $this->assertStringContainsString("'?v=' . filemtime(public_path(\$m[1]))", $view, 'the hero URL changes when the file is re-encoded (images are cached for a year)');
        $hero = 'assets/img/outdoor-advertisement-banner-unipole-Sheikh-Zayed-Road-SZR';
        $this->assertFileExists(public_path($hero . '-w960.webp'));
        $this->assertLessThan(120 * 1024, filesize(public_path($hero . '-w960.webp')), 'phones download under 120 KB for the LCP photo');
        $this->assertLessThan(185 * 1024, filesize(public_path($hero . '.webp')), 'desktop hero photo');
        $this->assertContains('outdoor-advertising', config('v2.fast_pages'));

        $html = $this->get('https://datamysite.com/outdoor-advertising')->assertOk()->getContent();
        $this->assertStringContainsString('id="v2-icons"', $html, 'icon subset inlined instead of the 128 KB icon font');
        $this->assertStringNotContainsString('bootstrap-icons/bootstrap-icons.css', $html);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        $have = [];
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $have = array_unique($mm[1]);
        $used = array_diff(array_unique($m[0]), ['bi-v2', 'bi-subset', 'bi-v2-icons']);
        $this->assertSame([], array_values(array_diff($used, $have, ['bi-v2', 'bi-subset'])), 'every icon on a fast page must be in the subset (bi-v2.css); pick another icon or rebuild the subset');
        $this->assertMatchesRegularExpression('#custom\.min\.css[^>]*media="print" onload="v2cs\(this\)"#', $html, 'custom/responsive CSS do not block the first paint');
        $this->assertMatchesRegularExpression('#hv2-cta-bg"[^>]*><img[^>]*width="1536" height="1024"#', $html, 'CTA background has explicit size (CLS)');

        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('var build = function () { if (armed) buildNow(); };', $js, 'the layout-measuring decoration pass waits for the first interaction or 8 s');
        $this->assertStringContainsString('setTimeout(arm, 8000)', $js);
    }

    public function test_image_hover_zoom_is_transform_only_and_respects_reduced_motion(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('@media (hover: hover) and (prefers-reduced-motion: no-preference) {', $css, 'mouse devices only, off for reduced motion');
        $this->assertStringContainsString('.sv2-format-card:hover .sv2-format-media img', $css);
        $this->assertStringContainsString('transform: scale(1.07); }', $css, 'the zoom is a transform (no layout work)');
        $block = substr($css, strpos($css, '/* image hover:'));
        $this->assertStringNotContainsString('filter:', $block, 'no blur/filter layers on hover');
    }

    public function test_quote_modal_and_thank_you_state(): void
    {
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("[data-sv2-open]", $js, 'any button with data-sv2-open="<id>" opens the modal with that id');
        $this->assertStringContainsString("root.appendChild(m)", $js, 'the modal leaves the legacy wrapper (its styles and reveal transforms) but stays inside .hv2 (design tokens)');
        $this->assertStringContainsString("e.key === 'Escape'", $js);
        $this->assertStringContainsString("sib.inert = true", $js, 'header, footer and the page are inert while the modal is open');
        $this->assertStringContainsString("modal.classList.add('is-sent')", $js, 'a sent request switches the modal to the thank-you state');
        $this->assertStringContainsString("data.reference", $js, 'the thank-you state shows the reference number of the saved enquiry');
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-modal[hidden]', 'z-index: 10090', '.sv2-modal.is-sent .sv2-modal-form', '.sv2-modal .hv2-field input[type="text"]', 'html.sv2-modal-open'] as $sel) { $this->assertStringContainsString($sel, $css); }
    }

    public function test_third_party_tags_wait_for_an_interaction_or_8_seconds(): void
    {
        $master = file_get_contents(resource_path('views/web/home-v2/master.blade.php'));
        $this->assertStringContainsString("whenCalm(start, true); }, 8000);", $master);
        $this->assertStringContainsString("window.dataLayer = window.dataLayer || [];", $master);
        $this->assertStringNotContainsString('}, 3000); });', $master);
    }

    public function test_no_layout_reads_while_the_scripts_start(): void
    {
        $shell = file_get_contents(public_path('assets/js/home-v2-shell.js'));
        $this->assertStringContainsString('new IntersectionObserver(function (en) { header.classList.toggle(\'is-scrolled\'', $shell, 'scrolled state without scroll events or scrollY reads');
        $this->assertDoesNotMatchRegularExpression('/var onScroll = function \(\) \{ header\.classList\.toggle\(\'is-scrolled\', window\.scrollY/', $shell, 'scrollY must not be read synchronously at start-up');

        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString('var scrollState = { y: 0, velocity: 0 };', $js);
        $this->assertStringContainsString('var lastY = 0, ticking = false;', $js);
        $this->assertStringNotContainsString('f.v = read(); write(f.v);', $js, 'addFx must not read and write while registering');
        $this->assertStringContainsString('afterIntro(function () { requestAnimationFrame(runFx); });', $js, 'effects run for the first time in a frame after the loader curtain is gone');
        $this->assertStringContainsString('requestAnimationFrame(function tick()', $js, 'the loader starts painting in a frame');
        $this->assertStringContainsString('var probe = new IntersectionObserver', $js, 'headings are classified without rect reads');
        $this->assertStringContainsString('requestIdleCallback(initPhone, { timeout: 2000 })', $js, 'the phone widget is built late, when idle');
        $this->assertStringContainsString("form.addEventListener('focusin', function () {", $js, 'and at once when the visitor touches the form');
        $this->assertStringContainsString("document.querySelector('script[src*=\"intlTelInputWithUtils\"]')", $js, 'a tap fetches the phone library immediately, not through the delayed-script queue');
        $this->assertStringContainsString('if (!qBar.__started) qBar.__started = true;', $js);
    }

    public function test_marquee_logos_load_near_the_viewport_not_all_at_idle(): void
    {
        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString("rootMargin: '150% 0px 150% 0px'", $js);
        $this->assertStringNotContainsString("requestIdleCallback(start, { timeout: 3000 })", $js);
    }

    public function test_swiper_is_a_delayed_script_and_page_height_is_read_inside_a_resize_observer(): void
    {
        foreach (['/', '/seo-services'] as $path) {
            $html = $this->html($path);
            $this->assertMatchesRegularExpression('#<script type="text/v2-delayed"[^>]*swiper-bundle#', $html, "$path loads Swiper before the first interaction");
        }
        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString('lastDocH = boxH(en)', $js, 'page height comes from the ResizeObserver entry');
        $this->assertStringContainsString('var vpMark = document.createElement', $js, 'viewport height comes from an observed marker');
        $this->assertStringNotContainsString('docEl.scrollHeight - ', $js);
        $this->assertStringNotContainsString('requestAnimationFrame(syncHeader)', $js, 'header size comes from a ResizeObserver');
        $this->assertStringContainsString('heroH = boxH(en)', $js);
        $this->assertStringNotContainsString('window.innerHeight * 0.92', $js);
        $this->assertStringContainsString('f.el.__fxOn === true', $js, 'off-screen effects wait for the observer');
        $this->assertStringNotContainsString('Math.max(1, hero.offsetHeight)', $js);
        $shell = file_get_contents(public_path('assets/js/home-v2-shell.js'));
        $this->assertStringContainsString('keep trying for up to 15 s', $shell, 'the reviews panel waits for the late Swiper');
    }

    public function test_phone_input_css_is_not_render_blocking_and_is_added_when_the_widget_is_built(): void
    {
        foreach (['/', '/about-us', '/contact-us', '/seo-services'] as $path) {
            $html = $this->html($path);
            $outside = preg_replace('#<noscript>.*?</noscript>#s', '', $html);
            $this->assertDoesNotMatchRegularExpression('#<link\b[^>]*intlTelInput#i', $outside, "$path still has a stylesheet link for the phone input in the head");
            $this->assertStringContainsString('<meta name="v2_intl_css" content=', $html, $path);
            $this->assertMatchesRegularExpression('#<noscript><link rel="stylesheet" href="[^"]*intlTelInput\.min\.css"></noscript>#', $html, "$path keeps a no-JS fallback");
            $this->assertStringContainsString('function v2IntlCss(cb)', $html, $path);
            $this->assertStringContainsString('v2IntlCss();', $html, "$path: the delayed-script release adds the CSS for the popup forms");
        }
        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString('window.v2IntlCss(build)', $js, 'the widget is built once its stylesheet is in');
    }

    public function test_minified_files_are_chosen_by_content_not_by_timestamp(): void
    {
        require_once resource_path('views/web/home-v2/helpers.php');
        $manifestFile = public_path('assets/min-manifest.json');
        $this->assertFileExists($manifestFile, 'run tools/build-assets.ps1');
        $manifest = json_decode(file_get_contents($manifestFile), true);
        $this->assertArrayHasKey('assets/css/home-v2.css', $manifest);
        foreach (['assets/css/home-v2.css', 'assets/js/home-v2.js', 'assets/css/home-v2-shell.css'] as $src) {
            $this->assertSame($manifest[$src], md5(str_replace("\r", '', file_get_contents(public_path($src)))), "$src changed after the last build: run tools/build-assets.ps1");
        }
        // a deploy that leaves the sources newer than the .min files must not switch minification off
        $src = public_path('assets/css/home-v2.css');
        $old = filemtime($src);
        touch($src, time() + 3600);
        clearstatcache();
        try {
            $this->assertStringContainsString('home-v2.min.css', $this->html('/'), 'minified CSS must still be served when the source file is newer than the .min');
        } finally {
            touch($src, $old);
            clearstatcache();
        }
    }

    public function test_shared_scripts_are_served_minified_on_v2_pages(): void
    {
        $html = $this->html('/about-us');
        foreach (['main', 'enquiry', 'newsletter', 'input'] as $n) {
            $this->assertMatchesRegularExpression("#assets/js/$n\\.min\\.js\\?v=\\d+#", $html, "$n.js is not served minified");
        }
        $this->assertMatchesRegularExpression('#assets/css/custom\.min\.css\?v=\d+#', $html);
        $this->assertMatchesRegularExpression('#assets/input-master/css/intlTelInput\.min\.css#', $html);
    }

    /** phones: the room for the floating back-to-top / WhatsApp buttons is inside the copyright bar (its background reaches the bottom edge), not an empty strip under it */
    public function test_mobile_footer_reserves_button_room_inside_the_copyright_bar(): void
    {
        $css = file_get_contents(public_path('assets/css/home-v2-shell.css'));
        $this->assertStringContainsString('.hs-foot-bar { padding-bottom: calc(18px + 78px + env(safe-area-inset-bottom)); }', $css);
        $this->assertStringNotContainsString('.hs-footer { padding-bottom: 78px; }', $css, 'the old empty strip under the bar is gone');
    }

    /** PageSpeed "forced reflow" in service-v2.js: all background reads happen before the first class is added */
    public function test_service_background_pass_reads_everything_before_writing(): void
    {
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("reset.forEach(function (el) { el.classList.add('sv2-bg-reset'); });", $js);
        $this->assertStringNotContainsString("sec.classList.add('sv2-bg-reset')", $js, 'no class write inside the read loop');
        $this->assertStringNotContainsString("el.classList.add('sv2-on-dark'); });\n  });", $js);
    }

    /** PageSpeed "properly size images": logos with a clearly smaller 200 px file offer it; dense screens still get the 300 px one */
    public function test_client_logos_offer_a_200px_version(): void
    {
        require_once resource_path('views/web/home-v2/helpers.php');
        $small = glob(public_path('assets/img/clients-final/*-w200.webp'));
        $this->assertNotEmpty($small);
        foreach ($small as $f) {
            $no = (int) basename($f);
            $this->assertLessThanOrEqual(filesize(public_path("assets/img/clients-final/$no.webp")) * 0.85, filesize($f), "logo $no: keep the 200 px file only when clearly smaller (re-make it when the logo changes)");
            $this->assertMatchesRegularExpression("#/$no-w200\.webp\?v=\d+ 200w, .*/$no\.webp\?v=\d+ 300w$#", v2_clients()[$no]['srcset']);
        }
        $this->assertStringContainsString('sizes="(max-width: 767px) 108px', $this->html('/about-us'));
    }

    /** PageSpeed Speed Index: endless animations in off-screen sections kept the page restyling every frame (layout/draw work 5.4 s -> 2.5 s) */
    public function test_off_screen_sections_do_not_animate(): void
    {
        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString("e.target.classList.toggle('hv2-asleep', !e.isIntersecting);", $js);
        $this->assertStringContainsString("document.querySelectorAll('.hv2 section, .hs-footer')", $js);
        $this->assertStringContainsString('.hv2-asleep *::after { animation-play-state: paused !important; }', file_get_contents(public_path('assets/css/home-v2.css')));
    }

    /** a service page can have only 4 case studies: the looping carousel repeats them, and the counter keeps the real number */
    public function test_short_case_study_carousels_are_repeated_for_the_loop(): void
    {
        $js = file_get_contents(public_path('assets/js/home-v2.js'));
        $this->assertStringContainsString('for (var n = set.length; n < 8; n += set.length)', $js);
        $this->assertStringContainsString("copy.setAttribute('aria-hidden', 'true')", $js);
        $this->assertStringContainsString('i = i % slidesN;', $js);
        $this->assertStringContainsString("$$('h3', copy).forEach", $js, 'repeated cards do not repeat the H3 titles');
        $this->assertMatchesRegularExpression("#cs\.classList\.add\('is-swiper'\);\s+csFill\(\);#", $js, 'copies are made only when Swiper is used');
    }

    /** phone layout of the shared service blocks: dark hero tint, row-style process cards, plain CTA, two-column footer menus */
    public function test_service_phone_layout_rules(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('rgba(8, 46, 35, .86) 0%, rgba(8, 46, 35, .9) 50%, rgba(8, 46, 35, .95) 100%', $css, 'phone hero keeps the dark green tint behind the copy');
        $home = file_get_contents(public_path('assets/css/home-v2.css'));   // shared by the home page and the service pages
        $this->assertStringContainsString('.hv2-process .hv2-step { display: grid; grid-template-columns: 60px minmax(0, 1fr)', $home);
        $this->assertStringContainsString('.hv2-cta .hv2-cta-bg, .hv2-cta .hv2-globe { display: none; }', $home);
        $this->assertStringContainsString('.hs-foot-grid { grid-template-columns: repeat(2, minmax(0, 1fr))', file_get_contents(public_path('assets/css/home-v2-shell.css')));
    }

    /* /transit-media PageSpeed round (2026-12-07, staging UI report: mobile SI 4.1 s, forced reflow service-v2.min.js:1:510 126 ms) */
    public function test_section_tone_is_read_per_row_near_view_not_at_start_up(): void
    {
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString('var toneRows = function (list)', $js, 'tone of DB rows is read per row (reads, then writes)');
        $this->assertStringContainsString("rows.forEach(function (b) { tio.observe(b); });", $js, 'rows are toned when they come near the screen (IntersectionObserver)');
        $this->assertStringContainsString('var notDark = function (b) { toneRow(b);', $js, 'decorations tone a row on demand before skipping dark rows');
        $this->assertStringNotContainsString("\$\$('[data-sv2-legacy]').forEach(function (block) {\n    \$\$(':scope > section", $js, 'no start-up getComputedStyle loop over every row');
        $this->assertStringNotContainsString('var lastW = window.innerWidth;', $js, 'no window.innerWidth read at start-up (forced layout)');
    }

    public function test_quiet_logo_marquee_waits_for_the_page_to_go_live(): void
    {
        $this->assertContains('transit-media', config('v2.quiet_marquee'));
        $this->assertStringContainsString('class="main hv2 sv2 sv2-clean sv2-quiet-mq"', $this->html('/transit-media'));
        $this->assertStringNotContainsString('sv2-quiet-mq', $this->html('/outdoor-advertising'), 'other pages keep the moving marquee (owner: transit only)');
        $js = file_get_contents(public_path('assets/js/service-v2.js'));
        $this->assertStringContainsString("root.classList.add('sv2-live');", $js);
        $this->assertStringContainsString("['scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown'].forEach(function (t) { window.addEventListener(t, go, { passive: true, once: true }); });", $js);
        $this->assertStringContainsString('setTimeout(go, 8000)', $js, 'same 8 s fallback as the third-party tags (never earlier)');
        $this->assertStringContainsString('whenLive(function () { eager(w); })', file_get_contents(public_path('assets/js/home-v2.js')), 'logos stay lazy until the page is live');
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2 .sv2-legacy .sv2-on-dark a:not(.btn):not([class*="btn"]):not(.see-all-btn):hover,', $css, 'hovered links on dark sections turn white, not green');
        $this->assertStringContainsString('.sv2-quiet-mq:not(.sv2-live) .hv2-marquee-track, .sv2-quiet-mq:not(.sv2-live) .hv2-brand-logo { animation-play-state: paused !important; }', $css);
        $this->assertStringContainsString('.sv2-quiet-mq:not(.sv2-live) .hv2-marquee-wrap .hv2-brand { animation: none !important; }', $css, 'no flip-in before live; tiles stay visible');
    }

    public function test_youtube_facade_uses_the_self_hosted_thumbnail(): void
    {
        $this->assertFileExists(public_path('assets/img/video/Slt71QddNGc.webp'));
        $this->assertLessThan(25 * 1024, filesize(public_path('assets/img/video/Slt71QddNGc.webp')));
        $html = $this->html('/transit-media');
        $this->assertStringContainsString('assets/img/video/Slt71QddNGc.webp?v=', html_entity_decode($html), 'facade thumbnail is the local WebP (cached a year)');
        $this->assertStringNotContainsString('i.ytimg.com/vi/Slt71QddNGc', html_entity_decode($html));
    }

    /* Form responses: a successful enquiry swaps the form for a thank-you panel in place; the old toast + page reload is gone. */
    public function test_enquiry_forms_answer_with_an_inline_thank_you_panel_not_a_reload(): void
    {
        $home = file_get_contents(public_path('assets/js/home-v2.js'));
        $enq = file_get_contents(public_path('assets/js/enquiry.js'));
        $css = file_get_contents(public_path('assets/css/home-v2.css'));

        $this->assertStringContainsString('hv2-sent', $home);
        $this->assertStringContainsString("event: 'formSubmitEvent'", $home, 'the conversion event is still pushed');
        $this->assertStringContainsString('hv2-form-err', $home, 'errors are shown inline');
        $this->assertStringNotContainsString('window.location.reload', $home);

        $this->assertStringContainsString('function showSentPanel', $enq);
        $this->assertStringContainsString('showSentPanel(el, data);', $enq, 'the one handler for all popup forms uses the panel');
        $this->assertStringContainsString('formSubmitEvent', $enq);
        $this->assertStringNotContainsString('location.reload', $enq);

        foreach (['.hv2-sent ', '.hv2-sent-ico', '.hv2-sent--light', '.hv2-form-err'] as $sel) {
            $this->assertStringContainsString($sel, $css, "$sel is styled");
        }
        $this->assertStringContainsString('prefers-reduced-motion', $css);
    }

    public function test_home_hero_form_opens_as_a_modal_without_copying_the_form(): void
    {
        $view = file_get_contents(resource_path('views/web/home-v2.blade.php'));
        $js = $this->src('assets/js/home-form-modal-v2.js');

        $this->assertStringContainsString("assets/js/home-form-modal-v2.js') }}\" defer", $view);
        $this->assertStringContainsString('assets/css/home-form-modal-v2.css', $view);
        $this->assertSame(1, substr_count($view, 'id="hv2-enquiry-form"'));
        $this->assertStringContainsString('body.appendChild(card)', $js, 'the same card is moved, not copied');
        $this->assertStringContainsString('var TRIGGER_AT = 0.10;', $js, 'opens by itself after a tenth of the page');
        $this->assertStringContainsString('* TRIGGER_AT', $js);
        $this->assertStringContainsString('var OPEN_MS = 1200;', $js);
        $this->assertStringContainsString("var SMALL = 'scale(.2)';", $js, 'zooms from the centre of the screen');
        $this->assertStringContainsString('hv2-form-modal-closed', $js);
    }
}
