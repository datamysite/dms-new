<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class ThreeServicePagesUpdateTest extends TestCase
{
    use CrawlsPages;

    public function test_three_local_service_pages_have_updated_metadata_headings_and_schema(): void
    {
        $pages = [
            '/experiential-marketing/mall-activations-dubai' => [
                'title' => 'Mall Activation Services in Dubai | Costs & Malls 2027',
                'description' => 'Plan mall activations in Dubai with one agency: concept, mall booking, permits, booths, staffing and reporting, from approx AED 15,000.',
                'h1' => 'Mall Activation Services in Dubai', 'price' => '15000',
            ],
            '/digital-advertising/ott-advertising' => [
                'title' => 'OTT Advertising Dubai & UAE: StarzPlay, Netflix & Shahid',
                'description' => 'OTT advertising in Dubai starts from AED 15,000 per month on StarzPlay and Shahid, with CPMs of AED 40 to 120 across the UAE\'s most watched streaming platforms.',
                'h1' => 'OTT Advertising in Dubai & UAE', 'price' => '15000',
            ],
            '/digital-advertising/dooh-advertising' => [
                'title' => 'DOOH Advertising Dubai & UAE: Screens, Rates & Reach',
                'description' => 'DOOH advertising in Dubai and across the UAE from AED 10,000 a month: mall, roadside, metro and tower screens, with rates by network and audience data.',
                'h1' => 'DOOH & Digital Screen Advertising in Dubai', 'price' => '10000',
            ],
        ];

        foreach ($pages as $path => $expected) {
            $html = $this->html($path, self::PRODUCTION);
            $xpath = $this->xpath($html);
            $this->assertSame($expected['title'], trim($xpath->query('//title')->item(0)->textContent), "$path title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'), "$path description");
            $this->assertSame($expected['title'], $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'), "$path OG title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@property="og:description"]')->item(0)->getAttribute('content'), "$path OG description");
            $this->assertSame($expected['title'], $xpath->query('//meta[@name="twitter:title"]')->item(0)->getAttribute('content'), "$path Twitter title");
            $this->assertSame($expected['description'], $xpath->query('//meta[@name="twitter:description"]')->item(0)->getAttribute('content'), "$path Twitter description");
            $this->assertSame(0, $xpath->query('//meta[@name="keywords"]')->length, "$path omits keywords");
            $this->assertSame(1, $xpath->query('//h1')->length, "$path has one H1");
            $this->assertSame($expected['h1'], trim($xpath->query('//h1')->item(0)->textContent), "$path H1");
            $this->assertSame(1, $xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," sv2-testi ")]')->length, "$path has one Reviews section");
            $this->assertSame(1, $xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," sv2-cta ")]')->length, "$path has one final CTA");

            $jsonLd = collect($this->jsonLd($html));
            $this->assertCount(1, $jsonLd->where('@type', 'Service'), "$path Service schema");
            $this->assertCount(1, $jsonLd->where('@type', 'FAQPage'), "$path FAQ schema");
            $this->assertCount(1, $jsonLd->where('@type', 'BreadcrumbList'), "$path breadcrumb schema");
            $serviceSchema = $jsonLd->firstWhere('@type', 'Service');
            $this->assertSame($expected['price'], $serviceSchema['offers']['lowPrice'], "$path starting price");
            $this->assertCount(8, $jsonLd->firstWhere('@type', 'FAQPage')['mainEntity'], "$path FAQ count");

            if ($path === '/digital-advertising/ott-advertising') {
                foreach ([
                    'Run OTT Ads in Dubai Where Your Viewers Stream',
                    'Make Every View Count',
                    'OTT Ads Platforms in Dubai We Advertise On',
                    'Brands We Work With',
                    'What Our OTT Advertising Service Includes',
                    'The Impact of OTT Advertising',
                    'OTT Advertising Cost in the UAE',
                    'Why Choose DataMySite as Your OTT Advertising Agency in Dubai',
                    'OTT Advertising Guides',
                    'OTT Advertising FAQs',
                ] as $heading) {
                    $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "$path H2: $heading");
                }
                $layoutOrder = [];
                foreach ($xpath->query('//main/div[@data-sv2-legacy] | //main/section[@id="hv2-clients" or @id="hv2-cases" or @id="hv2-blogs" or contains(concat(" ", normalize-space(@class), " "), " sv2-faq ")]') as $section) {
                    $layoutOrder[] = $section->getAttribute('id');
                }
                $this->assertSame([
                    'hv2-clients',
                    'sv2-make-every-view-count-with-us',
                    'sv2-ott-advertising-platforms',
                    'sv2-beyond-basic-advertising-what-we-do-to-grow-your-brand',
                    'sv2-the-impact-of-ott-advertisement',
                    'sv2-ott-advertising-costs-uae',
                    'sv2-why-choose-datamysite-for-ott-advertising',
                    'hv2-cases',
                    'sv2-what-our-clients-say',
                    'sv2-faq',
                    'sv2-ott-advertising-quote-cta',
                    'hv2-blogs',
                ], $layoutOrder, "$path follows the service-page section order");
                foreach ([
                    'Real-Time Performance Tracking',
                    'Premium Ad Placements',
                    'Advanced Audience Targeting',
                    'Brand Safety Assurance',
                    'Regular Optimisation',
                    'Transparent Reporting',
                    'Maximum Impact through Smart Targeting',
                    'What Sets Our Approach Apart?',
                    'Your Brand Deserves Premium Placement',
                    'Clear Results You Can Track',
                    'Making Your Investment Count',
                ] as $subheading) {
                    $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $subheading . '"]')->length, "$path H3: $subheading");
                }
                $this->assertSame(8, $xpath->query('//main//section[contains(@class,"sv2-faq")]//h3')->length, "$path FAQ has eight H3 questions");
                $this->assertSame(1, $xpath->query('//main//a[contains(@href,"/digital-advertising/ott-advertising/starzplay-advertising") and normalize-space(.)="StarzPlay"]')->length, "$path StarzPlay link");
                $this->assertSame(1, $xpath->query('//main//a[contains(@href,"/digital-advertising/ott-advertising/netflix-advertising") and normalize-space(.)="Netflix"]')->length, "$path Netflix link");
                $this->assertSame(1, $xpath->query('//main//a[contains(@href,"/digital-advertising/ott-advertising/abudhabitv-advertising") and normalize-space(.)="Abu Dhabi TV (ADtv)"]')->length, "$path ADtv link");
                $this->assertSame(1, $xpath->query('//main//a[contains(@href,"/ott-advertising-costs-in-uae-2026-starzplay-netflix-and-more") and normalize-space(.)="OTT advertising costs in the UAE"]')->length, "$path cost guide link");
                $includes = $xpath->query('//main//div[@id="sv2-beyond-basic-advertising-what-we-do-to-grow-your-brand"]');
                $this->assertSame(4, $xpath->query('.//div[contains(concat(" ",normalize-space(@class)," ")," sv2-ott-includes-grid ") and not(contains(concat(" ",normalize-space(@class)," ")," sv2-ott-includes-extra "))]/article', $includes->item(0))->length, "$path shows four service cards initially");
                $this->assertSame(3, $xpath->query('.//details[contains(concat(" ",normalize-space(@class)," ")," sv2-ott-includes-more ")]/div[contains(concat(" ",normalize-space(@class)," ")," sv2-ott-includes-extra ")]/article', $includes->item(0))->length, "$path has three additional service cards in a native disclosure");
                $this->assertSame(0, $xpath->query('.//*[contains(concat(" ",normalize-space(@class)," ")," uni-strip-see-more ") or contains(concat(" ",normalize-space(@class)," ")," outdoor-service-col-section ")]', $includes->item(0))->length, "$path removes the clipped legacy service-card disclosure");
                $impact = $xpath->query('//main//div[@id="sv2-the-impact-of-ott-advertisement"]');
                $this->assertSame(4, $xpath->query('.//article[contains(concat(" ",normalize-space(@class)," ")," sv2-ott-impact-card ")]', $impact->item(0))->length, "$path uses four distinct impact cards");
                $this->assertSame(0, $xpath->query('.//img[contains(concat(" ",normalize-space(@class)," ")," mob-not-visible ")]', $impact->item(0))->length, "$path removes the unrelated hidden impact image");
                $this->assertSame(1, $xpath->query('//main//div[@id="sv2-ott-advertising-costs-uae"]//section[contains(concat(" ",normalize-space(@class)," ")," sv2-ott-cost ")]')->length, "$path scopes cost-section spacing");
                $css = file_get_contents(public_path('assets/css/service-v2.css'));
                $this->assertStringContainsString('.sv2-ott-includes-more[open] { display: flex; flex-direction: column; }', $css);
                $this->assertStringContainsString('.sv2-ott-includes-more[open] .sv2-ott-includes-extra { display: grid; order: 1; }', $css);
                $this->assertStringContainsString('.sv2 .sv2-legacy .sv2-ott-cost { padding: clamp(58px, 6vw, 82px) 0 !important; }', $css);
                $this->assertStringContainsString('.sv2 .sv2-legacy .sv2-ott-cost p { width: 100%; max-width: none; margin: 0 !important; }', $css);
                $this->assertStringNotContainsString('.sv2 .sv2-legacy .sv2-ott-cost .container { max-width: 1100px; }', $css);
                $this->assertStringNotContainsString('&quot;Over-The-Top&quot;', $html, "$path removes Over-The-Top quote marks");
                $this->assertStringNotContainsString('&quot;Non-Skippable,&quot;', $html, "$path removes Non-Skippable quote marks");
                $this->assertStringNotContainsString('&quot;Clickable&quot;', $html, "$path removes Clickable quote marks");
                $this->assertStringNotContainsString('&quot;snackable&quot;', $html, "$path removes snackable quote marks");
                $this->assertStringNotContainsString('OTT platform advertising UAE', $html, "$path removes forced OTT keyword repetition");
                $this->assertStringNotContainsString('* For streaming-side budgets', $html, "$path removes the first italic note");
                $this->assertStringNotContainsString('* YouTube sits inside', $html, "$path removes the second italic note");
            }

            if ($path === '/digital-advertising/dooh-advertising') {
                foreach ([
                    'DOOH Ads in Dubai and the UAE That Get Seen',
                    'Why Choose Digital Out-of-Home Advertising?',
                    'Our DOOH Screen Network in Dubai',
                    'Our DOOH Advertising Services',
                    'How to Choose Between Digital Out-of-Home Advertising Companies',
                    'How Much Does DOOH Advertising Cost in Dubai?',
                    'Brands We Work With',
                    'Case Studies',
                    'DOOH Advertising FAQs',
                ] as $heading) {
                    $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "$path H2: $heading");
                }
                $this->assertSame(8, $xpath->query('//main//section[contains(@class,"sv2-faq")]//h3')->length, "$path FAQ has eight H3 questions");
                $this->assertSame(1, $xpath->query('//main//a[contains(@href,"/dooh-advertising-dubai-complete-guide-2026") and normalize-space(.)="full DOOH rates by network"]')->length, "$path cost guide link");
                $this->assertStringNotContainsString('Improve Your Brand\'s Visibility', $html, "$path removes old H2");
                $this->assertStringNotContainsString('Why Choose Digital Out-of-Home Ads UAE?', $html, "$path removes old H2");
                $this->assertStringNotContainsString('Our DOOH Network', $html, "$path removes old network H2");
                $this->assertStringNotContainsString('Our Digital out of home ads Services', $html, "$path removes old services H2");
                $this->assertStringNotContainsString('&quot;Cold Drink&quot;', $html, "$path removes Cold Drink quote marks");
                $this->assertStringNotContainsString('&quot;Impression&quot;', $html, "$path removes Impression quote marks");
                $this->assertStringNotContainsString('&quot;viewing cone&quot;', $html, "$path removes viewing cone quote marks");
                $this->assertStringNotContainsString('Yes!', $html, "$path uses Yes. instead of Yes!");
            }

            if ($path === '/experiential-marketing/mall-activations-dubai') {
                foreach ([
                    'Mall Activations in Dubai That Engage, Inspire and Convert',
                    'What Our Mall Activations Include',
                    'Our Mall Activation Process',
                    'Why Mall Activations Work in Dubai',
                    'Types of Mall Activations We Offer',
                    'Benefits of a Mall Activation for Your Brand',
                    'Why Choose DataMySite as Your Mall Activation Agency',
                    'How Much Does a Mall Activation Cost in Dubai?',
                    'Mall Activation Guides and Ideas',
                    'Mall Activation FAQs',
                ] as $heading) {
                    $this->assertSame(1, $xpath->query('//main//h2[normalize-space(.)="' . $heading . '"]')->length, "$path H2: $heading");
                }
                foreach ([
                    'Concept Development & Strategy',
                    'Mall Selection & Permissions',
                    'Design & Production',
                    'Execution & Engagement',
                    'Data Capture & Lead Management',
                    'Reporting & Analytics',
                ] as $step) {
                    $this->assertSame(1, $xpath->query('//main//h3[normalize-space(.)="' . $step . '"]')->length, "$path process step: $step");
                }
                $this->assertSame(1, $xpath->query('//main//details[contains(concat(" ",normalize-space(@class)," ")," sv2-mall-process-more ")]')->length, "$path process uses native disclosure");
                $this->assertSame(3, $xpath->query('//main//div[contains(@class,"sv2-mall-process-grid")][not(contains(@class,"sv2-mall-process-extra"))]/div[contains(@class,"sv2-wrap-card")]')->length, "$path process shows three cards initially");
                $this->assertSame(3, $xpath->query('//main//details[contains(@class,"sv2-mall-process-more")]//div[contains(@class,"sv2-mall-process-extra")]/div[contains(@class,"sv2-wrap-card")]')->length, "$path process reveals three extra cards");
                $this->assertSame(8, $xpath->query('//main//section[contains(@class,"sv2-faq")]//h3')->length, "$path FAQ has eight H3 questions");
                $this->assertStringContainsString('Mall activation booth in a Dubai mall', $html, "$path has the first adjusted image alt");
                $this->assertStringContainsString('Shoppers at a brand activation in Dubai', $html, "$path has the second adjusted image alt");
                $this->assertStringContainsString('DataMySite mall activation team', $html, "$path has the team image alt");
                $this->assertStringNotContainsString('Why choose us', $html, "$path removes generic image alt text");
                $this->assertStringContainsString('/dubai-mall-activations-experiential-marketing-guide', $html, "$path links the Mall guide");
                $this->assertStringContainsString('Send us your mall shortlist, dates and goal', $html, "$path includes the cost closing line");
            }
        }
    }

    public function test_mall_and_dooh_blog_cards_use_the_requested_published_posts(): void
    {
        $mall = $this->html('/experiential-marketing/mall-activations-dubai', self::PRODUCTION);
        foreach (['dubai-mall-activations-experiential-marketing-guide', 'hot-air-balloon-advertising-dubai-experiential-marketing', 'entertainment-events-dubai-dynamic-brand-activations'] as $slug) {
            $this->assertStringContainsString('/' . $slug, $mall);
        }
        $dooh = $this->html('/digital-advertising/dooh-advertising', self::PRODUCTION);
        foreach (['dooh-advertising-dubai-complete-guide-2026', 'the-secret-to-crafting-high-converting-dooh-ads-in-dubai', 'why-dooh-advertising-is-a-must-for-product-launches-in-dubai'] as $slug) {
            $this->assertStringContainsString('/' . $slug, $dooh);
        }
    }

    public function test_dooh_network_is_separate_and_services_expand_in_a_responsive_grid(): void
    {
        $html = $this->html('/digital-advertising/dooh-advertising', self::PRODUCTION);
        $xpath = $this->xpath($html);

        $why = $xpath->query('//main//div[@id="sv2-why-choose-digital-out-of-home-ads-uae"]');
        $network = $xpath->query('//main//div[@id="sv2-dooh-screen-network"]');
        $services = $xpath->query('//main//div[@id="sv2-our-digital-out-of-home-ads-services"]');
        $this->assertSame(1, $why->length);
        $this->assertSame(1, $network->length);
        $this->assertSame(1, $services->length);
        $sectionIds = [];
        foreach ($xpath->query('//main/div[@data-sv2-legacy]') as $section) $sectionIds[] = $section->getAttribute('id');
        $this->assertLessThan(array_search('sv2-dooh-screen-network', $sectionIds, true), array_search('sv2-why-choose-digital-out-of-home-ads-uae', $sectionIds, true));
        $this->assertLessThan(array_search('sv2-our-digital-out-of-home-ads-services', $sectionIds, true), array_search('sv2-dooh-screen-network', $sectionIds, true));
        $this->assertSame(0, $xpath->query('.//h2[normalize-space(.)="Our DOOH Screen Network in Dubai"]', $why->item(0))->length);
        $this->assertSame(1, $xpath->query('.//h2[normalize-space(.)="Our DOOH Screen Network in Dubai"]', $network->item(0))->length);
        $this->assertSame(4, $xpath->query('.//section[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-network ")]//div[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-network-grid ")]/article', $network->item(0))->length);

        $details = $xpath->query('.//details[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-more ")]', $services->item(0));
        $this->assertSame(1, $details->length, 'native details disclosure keeps the expanded grid accessible');
        $this->assertSame(1, $xpath->query('.//summary/span[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-more-open ") and normalize-space(.)="See More"]', $details->item(0))->length);
        $this->assertSame(1, $xpath->query('.//summary/span[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-more-close ") and normalize-space(.)="See Less"]', $details->item(0))->length);
        $this->assertSame(4, $xpath->query('.//section[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-services ")]/div[contains(concat(" ",normalize-space(@class)," ")," container ")]/div[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-service-grid ")]/article', $services->item(0))->length);
        $this->assertSame(4, $xpath->query('.//details//div[contains(concat(" ",normalize-space(@class)," ")," sv2-dooh-service-grid ")]/article', $services->item(0))->length);
        $this->assertSame(0, $xpath->query('.//div[contains(concat(" ",normalize-space(@class)," ")," outdoor-service-col-section ") or contains(concat(" ",normalize-space(@class)," ")," uni-strip-see-more ")]', $services->item(0))->length);

        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString('.sv2-dooh-service-grid { align-items: stretch; }', $css);
        $this->assertStringContainsString('.sv2-dooh-more[open] { display: flex; flex-direction: column; }', $css);
        $this->assertStringContainsString('.sv2-dooh-more[open] > .sv2-dooh-service-grid { order: 1; margin-top: 0; }', $css);
        $this->assertStringContainsString('.sv2-dooh-more[open] > summary { order: 2; margin-top: 24px; }', $css);
    }
}
