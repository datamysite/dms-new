<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** Audit items: canonical = page URL, 1200x630 share image, no fake fb:app_id, noindex on staging only. */
class HeadTagsTest extends TestCase
{
    use CrawlsPages;

    private function canonical(string $html): ?string
    {
        return preg_match('#<link rel="canonical" href="([^"]*)"#', $html, $m) ? html_entity_decode($m[1]) : null;
    }

    public function test_canonical_equals_the_page_url_on_every_template_page(): void
    {
        foreach (array_merge(self::TEMPLATE_PAGES, self::SERVICE_PAGES) as $path) {
            $expected = $path === '/' ? 'https://datamysite.com' : 'https://datamysite.com' . $path;
            $this->assertSame($expected, $this->canonical($this->html($path)), "canonical of $path");
        }
    }

    public function test_canonical_follows_the_host_so_staging_points_at_staging(): void
    {
        $this->assertSame('https://staging.datamysite.com/about-us', $this->canonical($this->html('/about-us', self::STAGING)));
    }

    public function test_canonical_uses_https_and_no_www_on_production_and_drops_the_query_string(): void
    {
        $html = $this->get('http://www.datamysite.com/about-us?utm_source=x&a=1')->assertOk()->getContent();
        $this->assertSame('https://datamysite.com/about-us', $this->canonical($html));
        $this->assertStringContainsString('<meta property="og:url" content="https://datamysite.com/about-us"', $html);
    }

    public function test_canonical_keeps_the_page_number_of_paginated_lists_only_after_page_1(): void
    {
        $this->assertSame('https://datamysite.com/blogs?page=2', $this->canonical($this->get('https://datamysite.com/blogs?page=2')->getContent()));
        // page 1 has no ?page= of its own: the app 301-redirects ?page=1 to the clean URL, which is the canonical
        $this->get('https://datamysite.com/blogs?page=1')->assertStatus(301)->assertRedirect('https://datamysite.com/blogs');
    }

    public function test_share_image_is_1200x630_and_the_tags_say_so(): void
    {
        $file = public_path('og-image-1200x630.jpg');
        $this->assertFileExists($file);
        [$w, $h, $type] = getimagesize($file);
        $this->assertSame([1200, 630, IMAGETYPE_JPEG], [$w, $h, $type]);

        $html = $this->html('/about-us');
        $this->assertStringContainsString('og:image" content="https://datamysite.com/public/og-image-1200x630.jpg"', $html);
        $this->assertStringContainsString('twitter:image" content="https://datamysite.com/public/og-image-1200x630.jpg"', $html);
        $this->assertStringContainsString('<meta property="og:image:width" content="1200"', $html);
        $this->assertStringContainsString('<meta property="og:image:height" content="630"', $html);
        $this->assertStringContainsString('<meta property="og:image:type" content="image/jpeg"', $html);
    }

    public function test_shared_enquiry_popup_and_footer_lines_have_no_em_dashes(): void
    {
        foreach (['/', '/blogs', '/client-case-studies', '/outdoor-advertising/unipoles'] as $path) {
            $html = $this->html($path);
            $this->assertStringContainsString('<p class="hv2-form-sub">Drop us your details and our experts will respond within 60 minutes.</p>', $html, $path);
            $this->assertStringContainsString('<p>Our experts respond in 60 min. No commitment, no cost.</p>', $html, $path);
            $this->assertStringContainsString('<p class="hs-foot-note">Sign up now for marketing insights, straight to your inbox.</p>', $html, $path);
        }
    }

    public function test_the_fake_facebook_app_id_is_gone(): void
    {
        foreach (['/', '/contact-us', '/seo-services'] as $path) {
            $this->assertStringNotContainsString('fb:app_id', $this->html($path), $path);
            $this->assertStringNotContainsString('1234567890', $this->html($path), $path);
        }
    }

    public function test_every_page_off_the_live_site_is_noindex_nofollow(): void
    {
        // permanent rule: there is no switch, so no config or .env can open staging to search engines
        $this->assertNull(config('seo.block_non_production'), 'the on/off switch is gone');
        $paths = array_merge(self::TEMPLATE_PAGES, self::SERVICE_PAGES);
        foreach ([self::STAGING, 'http://localhost'] as $host) {
            foreach ($paths as $path) {
                $response = $this->page($path, $host)->assertOk();
                $this->assertSame(1, substr_count($response->getContent(), 'name="robots"'), "$host$path has one robots tag");
                $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $response->getContent(), "$host$path");
                $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'), "$host$path");
            }
        }
        $this->assertSame('noindex, nofollow', $this->page('/no-such-page-xyz', self::STAGING)->headers->get('X-Robots-Tag'), 'error pages too');
    }

    public function test_live_canonicals_stay_live_even_with_a_staging_app_url(): void
    {
        config(['app.url' => self::STAGING]); // a staging .env copied to the live server
        foreach (['/', '/about-us', '/outdoor-advertising/unipoles'] as $path) {
            $response = $this->page($path)->assertOk();
            $expected = $path === '/' ? 'https://datamysite.com' : 'https://datamysite.com' . $path;
            $this->assertSame($expected, $this->canonical($response->getContent()), $path);
            $this->assertStringNotContainsString('staging.datamysite.com', $response->getContent(), $path);
            $this->assertStringNotContainsString('name="robots"', $response->getContent(), $path);
            $this->assertNull($response->headers->get('X-Robots-Tag'), $path);
        }
    }

    public function test_production_is_never_noindex(): void
    {
        foreach (['https://datamysite.com', 'https://www.datamysite.com'] as $host) {
            foreach (['/', '/about-us', '/seo-services'] as $path) {
                $response = $this->get($host . $path)->assertOk();
                $this->assertStringNotContainsString('name="robots"', $response->getContent(), "$host$path");
                $this->assertNull($response->headers->get('X-Robots-Tag'), "$host$path");
            }
        }
    }

    public function test_htaccess_adds_the_noindex_header_for_the_staging_host_only(): void
    {
        $htaccess = file_get_contents(base_path('.htaccess'));
        $this->assertMatchesRegularExpression('/^\s*SetEnvIfNoCase Host "\^staging\\\\\.datamysite\\\\\.com\(:\\\\d\+\)\?\$" DMS_NOINDEX/m', $htaccess);
        preg_match_all('/^\s*Header [^\n]*X-Robots-Tag[^\n]*$/m', $htaccess, $m);
        $this->assertCount(1, $m[0]);
        $this->assertStringEndsWith('env=DMS_NOINDEX', trim($m[0][0]), 'never unconditional: the same file is deployed to the live site');
    }

    public function test_robots_txt_stays_open_so_search_engines_can_read_the_noindex(): void
    {
        // the catch-all group ("User-agent: *") of the production file must not be a blanket "Disallow: /" (specific scraper bots may be)
        $prod = str_replace("\r", '', file_get_contents(base_path('robots.txt')));
        $this->assertSame(1, preg_match('/^User-agent: \*[ \t]*\n((?:(?!User-agent).*\n?)*)/mi', $prod, $m), 'production robots.txt has a "User-agent: *" group');
        $this->assertDoesNotMatchRegularExpression('/^Disallow:\s*\/\s*$/mi', $m[1], 'the production catch-all group must not block the whole site');
        // staging serves the normal robots.txt: a "Disallow: /" would stop crawlers seeing the noindex
        $htaccess = file_get_contents(base_path('.htaccess'));
        $this->assertMatchesRegularExpression('/^\s*# RewriteRule \^robots\\\\\.txt\$ robots-staging\.txt/m', $htaccess, 'the staging robots.txt rewrite is present but disabled');
        $this->assertDoesNotMatchRegularExpression('/^\s*RewriteRule \^robots\\\\\.txt\$ robots-staging\.txt/m', $htaccess, 'no active rewrite');
        // a CDN must not keep an old copy of robots.txt (a cached "Disallow: /" kept PageSpeed reporting "blocked from indexing")
        $this->assertMatchesRegularExpression('/<Files "robots\.txt">\s*Header set Cache-Control "no-cache, must-revalidate"/', $htaccess);
    }
}
