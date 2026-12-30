<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class ElevatorAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising/elevator-advertising';

    public function test_the_edit_pack_copy_renders_with_matching_meta_and_schema(): void
    {
        config(['v2.process_book' => false]);
        $html = $this->html(self::PATH, self::PRODUCTION);
        $x = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));
        $all = fn (string $q) => array_map($text, iterator_to_array($x->query($q)));

        $title = 'Elevator Advertising Company Dubai | Lift Screens, Ads & Rates';
        $description = 'Elevator advertising company in Dubai from AED 800 a month. Book lift screens, posters and door branding in Marina, JLT, Downtown and Business Bay.';
        $this->assertSame($title, $text($x->query('//title')->item(0)));
        foreach (['name="description"' => $description, 'property="og:title"' => $title, 'property="og:description"' => $description,
            'name="twitter:title"' => $title, 'name="twitter:description"' => $description] as $attr => $expected) {
            [$a, $v] = explode('=', $attr);
            $this->assertSame($expected, $x->query("//meta[@$a=$v]")->item(0)->getAttribute('content'), $attr);
        }

        $this->assertSame(['Elevator Advertising in Dubai'], $all('//h1'));
        foreach ([
            'What Is Elevator Advertising?', 'Elevator Ad Formats We Book in Dubai', 'Static vs Digital Elevator Ads', 'Elevator Advertising Cost in Dubai',
            'Elevator Advertising Locations in Dubai', 'Elevator advertising in your area', 'Elevator advertising across the UAE', 'Elevator Advertising by Building Type',
            'Elevator Advertising Packages in Dubai', 'Elevator Screen Advertising Specs', 'How We Run Your Elevator Campaign',
            'How to choose an elevator advertising company in Dubai', 'Why Choose DataMySite Marketing as Your Elevator Advertising Company in Dubai',
            'Elevator Advertising Guides', 'Elevator Advertising FAQs', 'Let\'s Plan Your Elevator Advertising Campaign',
        ] as $heading) {
            $this->assertContains($heading, $all('//main//h2'), "H2: $heading");
        }
        foreach ([
            'Inside the Lift vs the Lift Lobby', 'Why elevator ads in Dubai get noticed', 'Elevator Screen Advertising', 'Static Poster Frames', 'Lift Lobby Screens',
            'Elevator Door Branding', 'Floor Graphics and Cabin Wraps', 'Inside elevator advertising: what fits where', 'Rates by Format', 'What Changes the Price',
            'Dubai Marina and JBR', 'Downtown Dubai', 'Dubai Mall area', 'Sheikh Zayed Road, DIFC and Business Bay', 'JLT and DMCC', 'Jumeirah, Umm Suqeim and Al Barsha',
            'Deira and Bur Dubai', 'Residential Towers', 'Commercial Office Buildings', 'Hotels', 'Shopping Malls', 'Elevator ads for businesses: who should use them?',
        ] as $heading) {
            $this->assertContains($heading, $all('//main//h3'), "H3: $heading");
        }

        /* the logo row follows the hero */
        $this->assertLessThan(strpos($html, 'sv2-elx-what'), strpos($html, 'id="hv2-clients"'));

        /* one table per page: the doc's other two tables are interactive pickers */
        $this->assertSame(1, $x->query('//main//table')->length, 'one table per page');
        $this->assertSame(6, $x->query('//main//table/tbody/tr')->length);
        $this->assertSame(5, $x->query('//main//div[contains(@class,"sv2-elx-goals")]/button[@aria-controls]')->length);
        $this->assertSame(6, $x->query('//main//div[contains(@class,"sv2-elx-chips")]/button[@aria-controls]')->length);
        $this->assertSame(7, $x->query('//main//div[contains(@class,"sv2-el-picker")]//button[@aria-controls]')->length);
        $this->assertSame(5, $x->query('//main//div[contains(@class,"sv2-elx-fmts")]/article//*[local-name()="svg" and @role="img" and @aria-label]')->length);
        $this->assertSame(6, $x->query('//main//ul[@class="sv2-car-track"]/li')->length);
        $this->assertSame(7, $x->query('//main//div[contains(@class,"sv2-elevator-spec-card")]')->length);
        $this->assertSame(6, $x->query('//main//ul[contains(@class,"sv2-prc-ticks")]/li')->length);
        $this->assertSame(5, $x->query('//main//div[contains(@class,"hv2-steps")]//h3')->length);

        $this->assertStringContainsString('For Oscar Luxury Cars we booked 68 digital elevator screens for 12 weeks', $html);

        foreach ([
            'digital-advertising/elevator-advertising/residential-lift', 'digital-advertising/elevator-advertising/commercial-lift',
            'digital-advertising/hotel-digital-screens-advertising', 'digital-advertising/dooh-advertising',
            'outdoor-advertising/billboards-advertising', 'experiential-marketing/mall-activations-dubai',
            'how-much-does-elevator-advertising-really-cost-in-dubai', 'elevator-advertising-jbr-hotels-engage-tourists',
            'elevator-screen-advertising-in-dmcc-modern-solutions-for-smart-branding',
        ] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//div[contains(@class,"sv2-legacy")]//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length, "link: $path");
        }

        /* old prices and the unproven campaign results stay off the page */
        foreach (['800 to 1,800', 'AED 200 to 800', '15,000 to 60,000', 'approx. AED', 'About AED 800', 'Noon', 'Louis Vuitton',
            'elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide'] as $gone) {
            $this->assertStringNotContainsString($gone, $text($x->query('//main')->item(0)), "removed: $gone");
        }

        /* owner rule: visitors read "DataMySite Marketing", never the short "DMS" (.claude/rules/brand-name.md) */
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $text($x->query('//main')->item(0)));

        $this->assertSame(3, $x->query('//section[contains(@class,"hv2-blogs")]//a[contains(@class,"hv2-blog")]')->length);

        $questions = $all('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]');
        $answers = $all('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div');
        $this->assertCount(20, $questions);
        $this->assertSame('What is elevator advertising?', $questions[0]);
        $this->assertSame('Do you book elevator advertising outside Dubai?', $questions[19]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'OfferCatalog', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $jsonLd->where('@type', $type)->count(), "$type once");
        }
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));
        $price = $jsonLd->firstWhere('@type', 'Service')['offers']['priceSpecification'];
        $this->assertSame(800, $price['minPrice']);
        $this->assertArrayNotHasKey('maxPrice', $price);
    }

    /** @dataProvider liftPages */
    public function test_the_lift_pages_render_the_edit_pack_copy(string $path, string $h1, string $title): void
    {
        config(['v2.process_book' => false]);
        $html = $this->html(self::PATH . $path, self::PRODUCTION);
        $x = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));
        $main = $text($x->query('//main')->item(0));

        $this->assertSame($title, $text($x->query('//title')->item(0)));
        $this->assertSame([$h1], array_map($text, iterator_to_array($x->query('//h1'))));
        $this->assertSame(1, $x->query('//main//table')->length, 'one table per page');
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $main);
        $this->assertStringContainsString('An example plan, not a reported result', $main);
        $this->assertStringNotContainsString('approx. AED', $main);

        $questions = array_map($text, iterator_to_array($x->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]')));
        $this->assertCount(12, $questions);
        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'OfferCatalog', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $jsonLd->where('@type', $type)->count(), "$type once");
        }
        $this->assertSame($questions, array_column($jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], 'name'));
    }

    public static function liftPages(): array
    {
        return [
            'residential' => ['/residential-lift', 'Residential Elevator Advertising in Dubai', 'Residential Elevator Advertising Dubai | Lift Ads in Towers'],
            'commercial' => ['/commercial-lift', 'Commercial Lift Advertising in Dubai', 'Commercial Lift Advertising Dubai | Office Tower Ads'],
        ];
    }

    public function test_the_seven_old_posts_redirect_to_the_page(): void
    {
        foreach ([
            'elevator-advertising-in-dubai-why-dms-helps-brands-dominate-high-traffic-locations', 'captive-audience-guaranteed-elevator-advertising-campaigns',
            'reach-commuters-daily-elevator-ads-that-deliver-results', 'elevator-advertising-in-dubai-small-space-big-impact-with-dms',
            'elevator-advertising-capturing-attention-in-high-traffic-areas-in-dubai-uae', 'elevator-advertising-dubai',
            'local-advertising-solutions-effective-elevator-ads-campaigns-now',
        ] as $slug) {
            $response = $this->get("/$slug");
            $response->assertStatus(301);
            $this->assertStringEndsWith(self::PATH, $response->headers->get('Location'), $slug);
        }
    }

    /** @dataProvider elevatorBlogs */
    public function test_the_elevator_blogs_match_the_edit_pack(string $slug, string $title, array $links): void
    {
        $html = $this->html('/' . $slug, self::PRODUCTION);
        $x = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));
        $article = $x->query('//div[contains(@class,"bdv-article")]')->item(0);

        $this->assertSame($title, $text($x->query('//title')->item(0)));
        $this->assertSame(0, $x->query('./p[1]//a', $article)->length, 'no link in the first paragraph');
        foreach ($links as $path) {
            $this->assertGreaterThan(0, $x->query('.//a[@href="' . self::PRODUCTION . '/' . $path . '"]', $article)->length, "link: $path");
        }
        foreach (['35,000', 'AED 1,500', 'AED 25,000', '2026 rates'] as $gone) {
            $this->assertStringNotContainsString($gone, $text($article), "removed: $gone");
        }
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $text($article));
        $this->assertSame(3, $x->query('//section[contains(@class,"bdv-related")]//article')->length);

        $questions = array_map($text, iterator_to_array($x->query('.//h3[substring(normalize-space(.), string-length(normalize-space(.))) = "?"]', $article)));
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $names = array_column($faq['mainEntity'], 'name');
        $this->assertCount(10, $names);
        $this->assertSame($names, array_values(array_intersect($questions, $names)));
    }

    public static function elevatorBlogs(): array
    {
        $main = 'digital-advertising/elevator-advertising';
        $cost = 'how-much-does-elevator-advertising-really-cost-in-dubai';
        $jbr = 'elevator-advertising-jbr-hotels-engage-tourists';

        return [
            'dmcc' => ['elevator-screen-advertising-in-dmcc-modern-solutions-for-smart-branding', 'Elevator Screen Advertising in DMCC and JLT: Prices & Tips',
                [$main, "$main/residential-lift", "$main/commercial-lift", $cost]],
            'jbr hotels' => [$jbr, 'Elevator Advertising in JBR & Dubai Marina Hotels | Prices',
                [$main, $cost, 'digital-advertising/hotel-digital-screens-advertising', 'transit-media/airport-advertising']],
            'cost guide' => [$cost, 'Elevator Advertising Cost Dubai: 2027 Rates & Guide',
                [$main, "$main/residential-lift", "$main/commercial-lift", $jbr]],
        ];
    }

    public function test_the_other_old_posts_redirect_too(): void
    {
        $lift = self::PATH . '/residential-lift';
        $office = self::PATH . '/commercial-lift';
        foreach ([
            'residential-lift-ads-dubai-daily-reach-in-buildings' => $lift, 'targeting-high-income-residents-elevator-ads-in-dubai-towers' => $lift,
            'how-datamysite-turns-elevators-into-high-roi-ad-spaces-in-dubai' => $office, 'elevator-advertising-dubai-residential-commercial-lifts' => $office,
            'commercial-lift-ads-dubai-impactful-indoor-branding' => $office,
            'lift-advertising-in-jbr-hotels-promote-luxury-brands-to-tourists' => '/elevator-advertising-jbr-hotels-engage-tourists',
            'elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide' => '/how-much-does-elevator-advertising-really-cost-in-dubai',
        ] as $slug => $target) {
            $response = $this->get("/$slug");
            $response->assertStatus(301);
            $this->assertStringEndsWith($target, $response->headers->get('Location'), $slug);
        }
    }

    public function test_the_page_styles_are_present(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-elx-fits', '.sv2-elx-goals', '.sv2-elx-biz', '.sv2-elx-typegrid', '.sv2-elx-packs', '.sv2-elx-sphere',
            '.sv2[data-sv2-page="elevator-advertising"] .sv2-legacy .sv2-testi'] as $rule) {
            $this->assertStringContainsString($rule, $css, "elevator rule: $rule");
        }
    }
}
