<?php

namespace Tests\Feature\Seo;

use App\Models\Blogs;
use App\Models\Categories;
use Tests\Support\CrawlsPages;
use Tests\TestCase;

/** The "Blog Categories" counts must match what the category page lists: published posts only, never drafts. */
class BlogCategoryCountTest extends TestCase
{
    use CrawlsPages;

    public function test_the_sidebar_counts_published_posts_only(): void
    {
        $category = Categories::where('slug', 'flyer-and-print-media-distribution')->firstOrFail();
        $published = Blogs::where('category_id', $category->id)->where('status', 1)->count();

        $xpath = $this->xpath($this->html('/blogs/' . $category->slug, self::PRODUCTION));
        $link = $xpath->query('//div[contains(@class,"blv-chips")]/a[contains(@href,"/blogs/' . $category->slug . '")]/small');

        $this->assertSame(1, $link->length);
        $this->assertSame('(' . $published . ')', trim($link->item(0)->textContent));
    }
}
