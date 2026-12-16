<?php

namespace Tests\Feature\Seo;

use App\Models\Blogs;
use App\Models\Redirect;
use App\Support\Redirects\RedirectMap;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * A redirected URL must not be listed in sitemap.xml, and adding or removing
 * a redirect rebuilds the file without a manual step.
 */
class SitemapRedirectsTest extends TestCase
{
    use DatabaseTransactions;

    private string $sitemap;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sitemap = tempnam(sys_get_temp_dir(), 'sitemap');
        config(['dms_admin.sitemap.path' => $this->sitemap, 'dms_admin.sitemap.auto_on_publish' => true]);
        // Runs after the rollback: the cached map must not keep a test redirect.
        $this->beforeApplicationDestroyed(function () {
            RedirectMap::forget();
            @unlink($this->sitemap);
        });
    }

    public function test_redirected_blog_leaves_the_sitemap_and_returns_when_the_redirect_goes(): void
    {
        $blog = Blogs::where('status', '1')
            ->whereNotIn('slug', Redirect::pluck('from_path')->map(fn ($p) => ltrim($p, '/'))->all())
            ->first();
        if (! $blog) {
            $this->markTestSkipped('No published blog without a redirect.');
        }
        $listed = '/'.$blog->slug.'</loc>';

        Artisan::call('app:generate-sitemap');
        $this->assertStringContainsString($listed, $this->xml());

        $redirect = Redirect::create(['from_path' => '/'.$blog->slug, 'to_url' => '/blogs', 'status_code' => 301, 'is_active' => true]);
        $this->app->terminate();
        $this->assertStringNotContainsString($listed, $this->xml(), 'new redirect');

        $redirect->update(['is_active' => false]);
        $this->app->terminate();
        $this->assertStringContainsString($listed, $this->xml(), 'switched off');

        $redirect->update(['is_active' => true]);
        $this->app->terminate();
        $redirect->delete();
        $this->app->terminate();
        $this->assertStringContainsString($listed, $this->xml(), 'deleted');
    }

    private function xml(): string
    {
        clearstatcache();

        return (string) file_get_contents($this->sitemap);
    }
}
