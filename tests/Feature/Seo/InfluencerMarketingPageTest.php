<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

class InfluencerMarketingPageTest extends TestCase
{
    use CrawlsPages;

    public function test_influencer_marketing_owner_updates_render_with_matching_schema(): void
    {
        $html = $this->html('/influencer-marketing', self::PRODUCTION);
        $xpath = $this->xpath($html);
        $title = 'Influencer Marketing Agency in Dubai & UAE: Rates and Campaigns';
        $description = 'Influencer marketing agency in Dubai and the UAE: licensed creators from AED 500 a post, campaigns from AED 15,000. Tiers, rules and reporting explained.';

        $this->assertSame($title, trim($xpath->query('//title')->item(0)->textContent));
        $this->assertSame($description, $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content'));
        $this->assertSame($title, $xpath->query('//meta[@property="og:title"]')->item(0)->getAttribute('content'));
        $this->assertSame($title, $xpath->query('//meta[@name="twitter:title"]')->item(0)->getAttribute('content'));
        $this->assertSame(1, $xpath->query('//main//h1[normalize-space(.)="Influencer Marketing Agency in Dubai"]')->length);

        $actualHeadings = [];
        foreach ($xpath->query('//h2') as $actualHeading) {
            $actualHeadings[] = trim(preg_replace('/\s+/u', ' ', $actualHeading->textContent));
        }
        foreach ([
            'Influencer Marketing in Dubai: Costs and How It Works',
            'Influencer Tiers We Manage',
            'Brands We Work With',
            'Case Studies',
            'What a Campaign Includes',
            'How a Campaign Comes Together',
            'Influencer Marketing Rules in the UAE',
            'Why Brands Choose Our Influencer Agency in Dubai',
            'Get a Free Influencer Strategy Call',
            'Influencer Marketing Guides',
            'What Our Clients Say',
            'Influencer Marketing FAQs',
        ] as $heading) {
            $this->assertSame(
                1,
                $xpath->query('//h2[normalize-space(.)="' . $heading . '"]')->length,
                'H2: ' . $heading . '; rendered: ' . implode(' | ', $actualHeadings)
            );
        }

        $this->assertSame(
            1,
            $xpath->query('//h3[normalize-space(.)="Campaign Costs by Tier"]/following-sibling::div[contains(@class,"table-responsive")][1]//table')->length,
            'Campaign Costs by Tier immediately precedes the rates table'
        );
        $this->assertStringContainsString(
            'UAE influencer campaigns start from approx AED 500 per post with nano creators and reach AED 250,000 or more for celebrity tiers. Most brand campaigns land between approx AED 15,000 and 60,000 in total.',
            $html
        );
        $this->assertStringContainsString('what each tier costs in 2027', $html);
        $this->assertSame(1, $xpath->query('//a[contains(@href,"/celebrity-marketing") and normalize-space(.)="celebrity tiers"]')->length);
        $this->assertStringContainsString('without a usage rights clause, which is why our contracts include one.', $html);
        $this->assertStringNotContainsString('without a usage-rights clause', $html);
        $this->assertStringContainsString(
            'We have run creator campaigns for brands such as Dubai Duty Free, Lenskart, SKIN111 and Danube Properties across the UAE and Saudi Arabia',
            $html
        );
        $this->assertStringContainsString(
            'Written by the DataMySite Marketing influencer team; Rates are approximate figures published on this site, updated for 2027.',
            $html
        );
        $this->assertStringNotContainsString('reviewed by the DataMySite Marketing influencer lead', $html);
        $this->assertSame(
            1,
            $xpath->query('//a[contains(@href,"/how-much-do-influencers-charge-in-dubai-2027-rate-guide") and normalize-space(.)="influencer cost guide"]')->length
        );
        $this->assertStringContainsString('shows the 2027 rates by tier in more detail', $html);

        foreach ([
            'micro-vs-macro-influencers-dubai-roi' => 'Micro vs Macro Influencers in Dubai: Which Drives More ROI?',
            'influencer-marketing-dubai-guide-2026' => 'Why Influencer Marketing Works in Dubai in 2026',
            // the card shows the post's own heading; the brief quotes its meta title ("... 2027 Cost Guide")
            'how-much-do-influencers-charge-in-dubai-2027-rate-guide' => 'How Much Do Influencers Charge in Dubai? 2027 Rate Guide',
        ] as $slug => $heading) {
            $this->assertSame(
                1,
                $xpath->query('//a[contains(@href,"/' . $slug . '") and .//*[normalize-space(.)="' . $heading . '"]]')->length,
                "Blog card: $heading"
            );
        }
        $this->assertSame(3, $xpath->query('//section[contains(@class,"hv2-blogs")]//div[contains(@class,"hv2-blog-grid")]/a')->length);
        $this->assertSame(3, $xpath->query('//section[contains(@class,"hv2-blogs")]//div[contains(@class,"hv2-blog-grid")]/a//img')->length, 'every guide card has its image');
        $this->assertStringContainsString('2027 influencer rates in Dubai and the UAE (AED)', $html);

        /* same section sequence as the rolled-out pages: brands after the hero, guides last */
        $order = [];
        foreach ($xpath->query('//main/div[@data-sv2-legacy] | //main/section[@id="hv2-clients" or @id="hv2-cases" or @id="hv2-blogs" or contains(concat(" ", normalize-space(@class), " "), " sv2-faq ")]') as $section) {
            $order[] = $section->getAttribute('id');
        }
        $this->assertSame([
            'hv2-clients',
            'sv2-why-influencer-marketing-works-in-the-uae',
            'sv2-why-datamysite-is-the-ideal-influencer-marketing-agency-in-d',
            'hv2-cases',
            'sv2-datamysite-influencer-marketing-services',
            'sv2-how-much-does-influencer-marketing-cost-in-dubai',
            'sv2-how-to-contact-influencers-in-dubai-with-datamysite',
            'sv2-what-our-clients-say',
            'sv2-faq',
            'sv2-influencer-marketing-quote-cta',
            'hv2-blogs',
        ], $order);

        $faqQuestions = [];
        $faqTags = [];
        foreach ($xpath->query('//main//section[contains(@class,"sv2-faq")]//h3[contains(@class,"hv2-faq-h")]') as $question) {
            $questionText = $xpath->query('.//span[contains(@class,"hv2-faq-text")]', $question)->item(0);
            $faqQuestions[] = trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", '', $questionText->textContent)));
            $faqTags[] = strtolower($question->tagName);
        }
        $faqAnswers = [];
        foreach ($xpath->query('//main//section[contains(@class,"sv2-faq")]//div[contains(@class,"hv2-faq-a")]/div') as $answer) {
            $faqAnswers[] = trim(preg_replace('/\s+/u', ' ', $answer->textContent));
        }

        $this->assertCount(6, $faqQuestions);
        $this->assertSame('How do I choose an influencer marketing agency in Dubai?', $faqQuestions[5]);
        $this->assertSame('h3', $faqTags[5]);

        $jsonLd = collect($this->jsonLd($html));
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertCount(1, $jsonLd->where('@type', $type), "$type schema is unique: " . json_encode($jsonLd->where('@type', $type)->pluck('name')->all()));
        }

        $headTypes = [];
        foreach ($xpath->query('//head/script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true);
            if (isset($data['@type'])) {
                $headTypes[] = $data['@type'];
            }
        }
        foreach (['Service', 'FAQPage', 'BreadcrumbList'] as $type) {
            $this->assertContains($type, $headTypes, "$type schema is in the page head");
        }

        $service = $jsonLd->firstWhere('@type', 'Service');
        $this->assertSame('Influencer Marketing Agency in Dubai', $service['name']);
        $this->assertSame('Influencer marketing', $service['serviceType']);
        $this->assertSame('DataMySite Marketing', $service['provider']['name']);
        $this->assertSame('AED', $service['offers']['priceCurrency']);
        $this->assertSame(500, $service['offers']['lowPrice']);
        $this->assertSame(['Dubai', 'United Arab Emirates'], array_column($service['areaServed'], 'name'));

        $faq = $jsonLd->firstWhere('@type', 'FAQPage');
        $this->assertSame($faqQuestions, array_column($faq['mainEntity'], 'name'));
        $this->assertSame($faqAnswers, array_column(array_column($faq['mainEntity'], 'acceptedAnswer'), 'text'));
        $this->assertSame(
            ['Home', 'Influencer Marketing'],
            array_column($jsonLd->firstWhere('@type', 'BreadcrumbList')['itemListElement'], 'name')
        );

        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertStringContainsString(
            '#sv2-how-much-does-influencer-marketing-cost-in-dubai .sv2-wrap-head',
            $css,
            'Influencer Marketing rules heading and description use the full container width'
        );
        $this->assertStringContainsString(
            '#sv2-how-much-does-influencer-marketing-cost-in-dubai .sv2-wrap-head p',
            $css
        );
    }
}
