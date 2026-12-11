<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class ElevatorAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/digital-advertising/elevator-advertising';

    public function test_elevator_advertising_brief_renders_with_matching_schema(): void
    {
        $html = $this->html(self::PATH, self::PRODUCTION);
        $xpath = $this->xpath($html);
        $text = fn ($node) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $node->textContent)));

        $title = 'Elevator Advertising Dubai: Rates & Building Networks';
        $description = 'Elevator advertising in Dubai from approx AED 5,000 a month: digital elevator screens and posters in Downtown, Marina, JLT, DIFC and Business Bay.';

        $this->assertSame($title, $text($xpath->query('//title')->item(0)));
        $this->assertSame($description, $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame($title, $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'));
        $this->assertSame($description, $xpath->query('//meta[@property="og:description"]')->item(0)->getAttribute('content'));
        $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame('Elevator Advertising in Dubai', $text($xpath->query('//h1')->item(0)));
        $this->assertSame('Elevator Advertising in Dubai', $text($xpath->query('//main//*[@aria-current="page"]')->item(0)));
        $this->assertStringContainsString('Get a Quote in 60 Minutes', $html);
        $this->assertLessThan(
            strpos($html, 'id="sv2-how-elevator-advertising-works-in-dubai"'),
            strpos($html, 'id="hv2-clients"'),
            'clients section follows immediately after the hero'
        );

        foreach ([
            'Elevator Ads That Reach a Captive Audience',
            'How Advertising in Elevators Works',
            'Elevator Advertising Rates in Dubai',
            'Brands We Work With',
            'Our Elevator Advertising Services',
            'Elevator Screen Advertising Specs and Formats',
            'Benefits of Elevator Advertising in Dubai',
            'Elevator Advertising Packages We Offer',
            'Elevator Advertising by Building Type',
            'Who Benefits Most from Elevator Advertising in Dubai?',
            'Elevator Advertising Guides',
            'Elevator Advertising FAQs',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "H2: $heading");
        }

        foreach ([
            'Digital Elevator Advertising',
            'Static Poster Frames',
            'Lift Lobby & Waiting Area Displays',
            'Floor Graphics & Door Wraps',
            'Residential Tower Advertising',
            'Commercial Office Building Advertising',
            'Hotel Elevator Advertising',
            'Mall Elevator Advertising',
        ] as $heading) {
            $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $heading . '"]')->length, "H3: $heading");
        }

        $this->assertSame(1, $xpath->query('//main//table')->length, 'one table per page');
        $this->assertSame(6, $xpath->query('//main//table/tbody/tr')->length);
        $this->assertSame(4, $xpath->query('//main//*[contains(@class,"sv2-elevator-service-card")]')->length);
        $this->assertSame(6, $xpath->query('//main//div[contains(@class,"sv2-elevator-spec-card")]')->length);
        $this->assertSame(1, $xpath->query('//main//figure[contains(@class,"sv2-elevator-services-media")]/img[@alt="Digital advertising screen inside a Dubai elevator"]')->length);
        $this->assertSame(0, $xpath->query('//main//article[contains(@class,"sv2-elevator-service-card")]//img')->length, 'service photo remains separate from the cards');
        $this->assertStringContainsString('AED 25,000 to 40,000', $html);
        $this->assertStringContainsString('From approx AED 5,000 a month', $html);
        $this->assertStringContainsString('tel:+971525287259', $html);
        $this->assertStringNotContainsString('tel:971525287259', $html);
        $this->assertStringNotContainsString('2026 rate card', $html);

        foreach ([
            'digital-advertising/elevator-advertising/residential-lift' => 'See our residential lift advertising options.',
            'digital-advertising/elevator-advertising/commercial-lift' => 'See our commercial lift advertising options.',
            'digital-advertising/hotel-digital-screens-advertising' => 'Pair it with hotel digital screens.',
            'elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide' => 'elevator advertising cost guide',
        ] as $path => $anchor) {
            $this->assertSame(1, $xpath->query('//main//a[substring(@href, string-length(@href) - ' . (strlen($path) - 1) . ') = "' . $path . '" and normalize-space(.)="' . $anchor . '"]')->length, "link: $anchor");
        }

        $this->assertSame(1, $xpath->query('//main//img[@alt="Digital advertising screen inside a Dubai elevator"]')->length);
        $this->assertSame(1, $xpath->query('//main//img[@alt="Elevator poster frame in a Dubai building"]')->length);
        $this->assertSame(1, $xpath->query('//main//img[@alt="DataMySite Marketing elevator advertising team"]')->length);
        $this->assertSame(0, $xpath->query('//main//a[contains(@class,"hv2-case")]//h3')->length, 'carousel titles are not headings');

        $cards = $xpath->query('//section[contains(@class,"hv2-blogs")]//a[contains(@class,"hv2-blog")]');
        $this->assertSame(3, $cards->length);
        foreach ([
            'elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide',
            'how-datamysite-turns-elevators-into-high-roi-ad-spaces-in-dubai',
            'elevator-advertising-jbr-hotels-engage-tourists',
        ] as $i => $slug) {
            $this->assertStringEndsWith('/' . $slug, $cards->item($i)->getAttribute('href'));
        }

        $questions = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//span[contains(@class,"hv2-faq-text")]') as $question) {
            $questions[] = $text($question);
        }
        $answers = [];
        foreach ($xpath->query('//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $answer) {
            $answers[] = $text($answer);
        }
        $this->assertCount(7, $questions);
        $this->assertSame('How much does elevator advertising cost in Dubai?', $questions[0]);
        $this->assertSame('What formats are available for inside elevator advertising?', $questions[6]);
        $this->assertStringContainsString('Residents and office workers typically see your ad 4 to 6 times a day', $answers[5]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'OfferCatalog', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertSame(1, $jsonLd->where('@type', $type)->count(), "$type once");
        }
        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($questions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($answers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));

        $review = $xpath->query('//main//section[contains(concat(" ", normalize-space(@class), " "), " sv2-testi ")]');
        $this->assertSame(1, $review->length);
        $this->assertStringContainsString('hv2-dark', $review->item(0)->getAttribute('class'));
        $this->assertSame(1, $xpath->query('//main//section[contains(@class,"sv2-testi")]//div[contains(@class,"hv2-q-stage")]')->length);
    }

    public function test_elevator_cards_and_background_spacing_styles_are_present(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        foreach ([
            '.sv2-elevator-services-grid',
            '.sv2-elevator-services-media',
            '.sv2-elevator-spec-grid',
            'background: linear-gradient(180deg, #f8faf9 0%, #f3f7f5 48%, #f8faf9 100%);',
            'padding-block: clamp(36px, 4.5vw, 64px) !important;',
            '.sv2-legacy > section.hv2-section:not(.hv2-dark)',
            '.sv2[data-sv2-page="elevator-advertising"] .sv2-legacy .sv2-testi',
        ] as $rule) {
            $this->assertStringContainsString($rule, $css, "elevator UX rule: $rule");
        }
    }
}
