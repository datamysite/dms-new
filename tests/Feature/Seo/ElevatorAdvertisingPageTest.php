<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class ElevatorAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising/elevator-advertising';

    public function test_the_final_copy_renders_with_matching_meta_and_schema(): void
    {
        config(['v2.process_book' => false]);
        $html = $this->html(self::PATH, self::PRODUCTION);
        $x = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));
        $all = fn (string $q) => array_map($text, iterator_to_array($x->query($q)));

        $title = 'Elevator Advertising Dubai: Lift Screen Rates & Networks';
        $description = 'Elevator and lift advertising in Dubai from about AED 800 a month. Lift screens, posters and lobby media in Marina, JLT, DIFC and Business Bay.';
        $this->assertSame($title, $text($x->query('//title')->item(0)));
        foreach (['name="description"' => $description, 'property="og:title"' => $title, 'property="og:description"' => $description,
            'name="twitter:title"' => $title, 'name="twitter:description"' => $description] as $attr => $expected) {
            [$a, $v] = explode('=', $attr);
            $this->assertSame($expected, $x->query("//meta[@$a=$v]")->item(0)->getAttribute('content'), $attr);
        }

        $this->assertSame(['Elevator Advertising in Dubai'], $all('//h1'));
        foreach ([
            'What Is Elevator Advertising?', 'Elevator Ad Formats We Book in Dubai', 'Static vs Digital Elevator Ads', 'Elevator Advertising Cost in Dubai',
            'Elevator Advertising Locations in Dubai', 'Elevator Advertising by Building Type', 'Elevator Advertising Packages in Dubai',
            'Elevator Screen Advertising Specs', 'How We Run Your Elevator Campaign', 'Why Choose DataMySite Marketing as Your Elevator Advertising Company in Dubai',
            'Elevator Advertising Guides', 'Elevator Advertising FAQs', 'Let\'s Plan Your Elevator Advertising Campaign',
        ] as $heading) {
            $this->assertContains($heading, $all('//main//h2'), "H2: $heading");
        }
        foreach ([
            'Inside the Lift vs the Lift Lobby', 'Digital Elevator Screens', 'Static Poster Frames', 'Lift Lobby Screens', 'Elevator Door Branding',
            'Floor Graphics and Cabin Wraps', 'Rates by Format', 'What Changes the Price', 'Residential Towers', 'Commercial Office Buildings', 'Hotels', 'Shopping Malls',
        ] as $heading) {
            $this->assertContains($heading, $all('//main//h3'), "H3: $heading");
        }

        /* the logo row follows the hero */
        $this->assertLessThan(strpos($html, 'id="sv2-el-what"'), strpos($html, 'id="hv2-clients"'));

        $this->assertSame(1, $x->query('//main//table')->length, 'one table per page');
        $this->assertSame(6, $x->query('//main//table/tbody/tr')->length);
        $this->assertSame(5, $x->query('//main//article[contains(@class,"sv2-el-format")]//svg[@role="img" and @aria-label]')->length);
        $this->assertSame(5, $x->query('//main//*[@data-sv2-reveal]//button[@aria-controls]')->length);
        $this->assertSame(6, $x->query('//main//ul[contains(@class,"sv2-el-packs")]/li')->length);
        $this->assertSame(7, $x->query('//main//div[contains(@class,"sv2-elevator-spec-card")]')->length);
        $this->assertSame(5, $x->query('//main//div[contains(@class,"hv2-steps")]//h3')->length);

        foreach ([
            'digital-advertising/elevator-advertising/residential-lift', 'digital-advertising/elevator-advertising/commercial-lift',
            'digital-advertising/hotel-digital-screens-advertising', 'digital-advertising/dooh-advertising',
            'outdoor-advertising/billboards-advertising', 'experiential-marketing/mall-activations-dubai',
            'elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide', 'elevator-advertising-jbr-hotels-engage-tourists',
            'elevator-screen-advertising-in-dmcc-modern-solutions-for-smart-branding',
        ] as $path) {
            $this->assertGreaterThan(0, $x->query('//main//div[contains(@class,"sv2-legacy")]//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '"]')->length, "link: $path");
        }

        foreach (['How Advertising in Elevators Works', 'Benefits of Elevator Advertising', 'Who Benefits Most', 'Residential Network Package',
            'Full City Coverage', '500+ buildings', 'AED 5,000 a month for residential', 'How many buildings does DataMySite'] as $gone) {
            $this->assertStringNotContainsString($gone, $html, "removed: $gone");
        }

        /* owner rule: visitors read "DataMySite Marketing", never the short "DMS" (.claude/rules/brand-name.md) */
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $text($x->query('//main')->item(0)));

        $cards = $x->query('//section[contains(@class,"hv2-blogs")]//a[contains(@class,"hv2-blog")]');
        $this->assertSame(3, $cards->length);

        $questions = $all('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]');
        $answers = $all('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div');
        $this->assertCount(11, $questions);
        $this->assertSame('How much does elevator advertising cost in Dubai?', $questions[0]);
        $this->assertSame('Which Dubai buildings can DataMySite Marketing book elevator advertising in?', $questions[10]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'OfferCatalog', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $jsonLd->where('@type', $type)->count(), "$type once");
        }
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));
        $this->assertSame(800, $jsonLd->firstWhere('@type', 'Service')['offers']['priceSpecification']['minPrice']);
    }

    public function test_the_page_styles_are_present(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach (['.sv2-el-format-grid', '.sv2-el-vs', '.sv2-el-picker', '.sv2-el-types', '.sv2-el-packs', '.sv2-elevator-spec-grid',
            '.sv2[data-sv2-page="elevator-advertising"] .sv2-legacy .sv2-testi'] as $rule) {
            $this->assertStringContainsString($rule, $css, "elevator rule: $rule");
        }
    }
}
