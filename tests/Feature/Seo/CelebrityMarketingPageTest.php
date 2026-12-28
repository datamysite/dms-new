<?php

namespace Tests\Feature\Seo;

use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * /celebrity-marketing (service 4): rebuilt from the final copy in the hub design (DB rows).
 * Pins the brief's technical checklist so a later section edit cannot silently undo it. URL and canonical stay.
 */
class CelebrityMarketingPageTest extends TestCase
{
    use CrawlsPages;

    private const PATH = '/celebrity-marketing';

    private function cells(\DOMXPath $x, string $query): array
    {
        return array_map(fn ($n) => trim($n->textContent), iterator_to_array($x->query($query)));
    }

    public function test_one_h1_and_the_briefs_headings(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $h1 = $x->query('//h1');
        $this->assertSame(1, $h1->length, 'exactly one H1');
        $this->assertSame('Celebrity Marketing Agency in Dubai', trim($h1->item(0)->textContent));
        $this->assertSame(0, $x->query('//main//h4|//main//h5')->length, 'no H4/H5 headings left');
        foreach (['Brands We Work With', 'Why Celebrity Marketing Works in the UAE', 'Celebrity Endorsement and Brand Ambassador Services in Dubai',
                  'Brand Ambassador Agency in Dubai', 'Book a Celebrity in Dubai for Your Corporate or Brand Event',
                  'Celebrities We Work With in the UAE', 'How We Choose the Right Celebrity for Your Brand', 'How a Celebrity Campaign Runs, From Brief to Report',
                  'Celebrity Endorsement Contracts: What Gets Agreed', 'Celebrity Endorsement Rules in the UAE', 'Celebrity Marketing Cost in Dubai for 2026',
                  'Industries We Run Celebrity Campaigns For', 'Celebrity Campaigns We Have Delivered', 'Why Brands Work With Us on Celebrity Campaigns',
                  'Celebrity Marketing FAQs', 'Get Your Celebrity Shortlist'] as $h2) {
            $this->assertSame(1, $x->query('//main//h2[normalize-space(.)="' . $h2 . '"]')->length, "H2: $h2");
        }
        $this->assertSame(['Celebrity Endorsements', 'Social Media Collaborations', 'Event and Store Appearances',
            'Ad Films and Content Shoots', 'Celebrity Management in Dubai: Fees, Contracts and Approvals'], $this->cells($x, '//main//section[contains(@class,"sv2-cel-services")]//h3'));
        $this->assertSame(['Bollywood Celebrities', 'Sports Personalities', 'Arab and Khaleeji Personalities', 'TV, Music and Entertainment Names', 'Celebrity Influencers'],
            $this->cells($x, '//main//section[contains(@class,"sv2-cel-talent")]//h3'));
        $this->assertSame(['Brief.', 'Shortlist.', 'Negotiation and contract.', 'Permits and production.', 'Launch and reporting.'],
            $this->cells($x, '//main//p[contains(@class,"sv2-step-title")]'));
    }

    public function test_section_order_follows_the_brief_and_ends_with_the_final_cta(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $order = [];
        foreach ($x->query('//main/div[@data-sv2-legacy] | //main/section[contains(@class,"sv2-faq")]') as $n) $order[] = $n->getAttribute('id');
        $this->assertSame(['sv2-celebrity-brands', 'sv2-celebrity-stats', 'sv2-why-celebrity-marketing-works-in-the-uae', 'sv2-celebrity-endorsement-services',
            'sv2-brand-ambassador-agency-in-dubai', 'sv2-book-a-celebrity-in-dubai', 'sv2-celebrities-we-work-with', 'sv2-how-we-choose-a-celebrity', 'sv2-how-we-run-your-celebrity-campaign', 'sv2-celebrity-endorsement-contracts',
            'sv2-celebrity-endorsement-rules-uae', 'sv2-celebrity-marketing-cost-in-dubai', 'sv2-industries-for-celebrity-campaigns', 'sv2-celebrity-case-studies',
            'sv2-why-brands-work-with-us-on-celebrity-campaigns', 'sv2-what-our-clients-say', 'sv2-faq', 'sv2-celebrity-quote-cta'], $order);
        $this->assertSame(0, $x->query('//*[@id="hv2-blogs"]')->length, 'no blog block (owner, 2026-11-30)');
    }

    public function test_old_copy_old_slider_and_brief_notes_are_gone(): void
    {
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        $main = $x->query('//main')->item(0)->textContent;
        foreach (['The Impact of Celebrity Marketing', 'Key Benefits of Celebrity Marketing', 'Why Choose Celebrity Marketing Dubai',
                  'DMS to check', 'Lexology', '[Keep', '[Link', '[Six', '[Five', '[Two', '[Accordion', '[Buttons', '[Testimonials'] as $old) {
            $this->assertStringNotContainsString($old, $main, "old text or brief note: $old");
        }
        $this->assertSame(0, $x->query('//main//*[contains(concat(" ", normalize-space(@class), " "), " hv2-cs-viewport ")]')->length, 'the case-study slider is gone');
        $this->assertSame(0, $x->query('//main//iframe')->length, 'the old video is gone');
    }

    public function test_logo_order_stats_cost_table_and_case_cards(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $logos = array_map(fn ($n) => $n->getAttribute('alt'), iterator_to_array($x->query('(//main//div[@id="sv2-celebrity-brands"]//div[contains(concat(" ", normalize-space(@class), " "), " hv2-marquee-track ")])[1]//img')));
        $this->assertSame(['Lenskart logo – DataMySite Marketing client', 'Dubai Duty Free logo – DataMySite Marketing client'], array_slice($logos, 0, 2));
        $this->assertSame(['1,200+', '80+', '60', '5.0'], $this->cells($x, '//main//div[@id="sv2-celebrity-stats"]//div[contains(@class,"hv2-stat-num")]'));
        $this->assertSame(['from AED 50,000', 'from AED 100,000', 'from AED 350,000', 'from AED 1,000,000'],
            $this->cells($x, '//main//section[contains(@class,"sv2-cel-cost")]//tbody//td[2]'));
        $this->assertSame(['Lenskart UAE: TV Personality Launch', 'Dubai Duty Free: Celebrity and Influencer Retainer'],
            $this->cells($x, '//main//article[contains(@class,"sv2-cel-case")]//h3'));
        $pdfs = array_map(fn ($n) => rawurldecode($n->getAttribute('href')), iterator_to_array($x->query('//main//article[contains(@class,"sv2-cel-case")]//a[contains(@class,"sv2-wrap-more")]')));
        $this->assertStringEndsWith('LENSKART- UAE FINAL CASE STUDY.pdf', $pdfs[0]);
        $this->assertStringEndsWith('DDF FINAL CASE STUDY.pdf', $pdfs[1]);
    }

    public function test_structured_data_and_eighteen_faqs(): void
    {
        $html = $this->html(self::PATH);
        $types = array_count_values($this->jsonLdTypes($html));
        $this->assertSame(1, $types['FAQPage'] ?? 0, 'one FAQPage block');
        $this->assertSame(1, $types['Service'] ?? 0, 'one Service block');
        $this->assertSame(1, $types['BreadcrumbList'] ?? 0, 'one BreadcrumbList block');
        $faq = collect($this->jsonLd($html))->firstWhere('@type', 'FAQPage');
        $this->assertCount(18, $faq['mainEntity'], 'the 18 FAQs of the 2026-12-25 brief');
        $this->assertSame('What does a celebrity marketing agency do?', $faq['mainEntity'][0]['name']);
        $this->assertSame('What happens if the celebrity is involved in a controversy?', $faq['mainEntity'][17]['name']);
    }

    public function test_meta_canonical_links_and_quote_form(): void
    {
        $html = $this->html(self::PATH);
        $this->assertStringContainsString('<link rel="canonical" href="https://datamysite.com' . self::PATH . '"', $html);
        $this->assertStringContainsString('<title>Celebrity Marketing Agency in Dubai | Endorsement &amp; Booking</title>', $html);
        $this->assertStringContainsString('Celebrity marketing agency in Dubai. Endorsements from AED 50,000 and event appearances from AED 20,000, with contracts and UAE permits handled.', $html);
        $x = $this->xpath($html);
        $hrefs = array_map(fn ($n) => (string) parse_url($n->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//main//div[@data-sv2-legacy]//a[@href]')));
        foreach (['/celebrity-marketing/bollywood-celebrities', '/celebrity-marketing/sport-personalities', '/how-much-does-celebrity-marketing-cost-in-dubai-in-2026',
                  '/how-to-hire-a-celebrity-for-your-event-in-dubai-2026-guide', '/influencer-vs-celebrity-marketing', '/creative-and-cgi-advertising', '/client-case-studies'] as $path) {
            $this->assertContains($path, $hrefs, "internal link: $path");
        }
        foreach (['https://www.mea.gov.in/population-of-overseas-indians', 'https://datareportal.com/reports/digital-2025-united-arab-emirates'] as $source) {
            $a = $x->query('//main//a[@href="' . $source . '"]');
            $this->assertSame(1, $a->length, "source link: $source");
            $this->assertSame('_blank', $a->item(0)->getAttribute('target'), "external links open in a new tab: $source");
        }
        $this->assertSame(1, $x->query('//main//div[@id="sv2-celebrity-quote-cta"]//button[@data-sv2-open="sv2-quote-modal" and normalize-space(.)="Get a Shortlist"]')->length, 'final button opens the quote form');
        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length);
        $this->assertSame(1, $x->query('//input[@name="service" and @value="Celebrity Marketing" and ancestor::form[@data-sv2-lead]]')->length);
    }

    public function test_services_slider_industry_tiles_and_full_width_footnote(): void
    {
        $x = $this->xpath($this->html(self::PATH));
        $slider = '//main//section[contains(@class,"sv2-cel-services")]//*[@data-sv2-carousel]';
        $this->assertSame(1, $x->query($slider . '//button[contains(@class,"sv2-car-prev") and @aria-label]')->length);
        $this->assertSame(1, $x->query($slider . '//button[contains(@class,"sv2-car-next") and @aria-label]')->length);
        $this->assertSame(5, $x->query($slider . '//div[@class="sv2-car-track"]/article')->length);

        $this->assertSame(5, $x->query('//main//div[@data-sv2-xa]/article[contains(@class,"sv2-xa-panel")]')->length, 'talent groups are accordion panels');
        $this->assertSame(['Bollywood celebrity endorsement in the UAE →', 'Athlete endorsement in the UAE →'], $this->cells($x, '//main//div[@data-sv2-xa]//a[contains(@class,"sv2-xa-cta")]'), 'only the two roster pages get a button');
        $this->assertSame(1, $x->query('//main//div[@data-sv2-xa]/article[1][contains(@class,"is-open")]')->length, 'panel 01 starts open');
        $this->assertSame(6, $x->query('//main//div[@class="sv2-vet-panel"]/article')->length, 'the six checks sit in the checklist panel');

        $cards = $x->query('//main//div[@class="sv2-ind2-grid"]/article[contains(@class,"sv2-ind2")]');
        $this->assertSame(8, $cards->length, 'eight industry cards');
        foreach ($cards as $card) {
            $this->assertSame(1, $x->query('.//h3', $card)->length);
            $this->assertSame(1, $x->query('.//p', $card)->length, 'every card has its text in the HTML');
        }
        $this->assertSame(6, $x->query('//main//ul[@class="sv2-cel-terms"]/li')->length, 'six contract terms, no table');
        $this->assertSame(0, $x->query('//main//section[contains(@class,"sv2-cel-contracts")]//table')->length);
        $this->assertSame(2, $x->query('//main//div[@class="sv2-cel-pass"]/article')->length, 'two permit passes');

        $this->assertSame(1, $x->query('//main//section[contains(@class,"sv2-process--wide-foot")]//p[contains(@class,"sv2-process-foot")]')->length);
    }

    public function test_service_card_alt_text_and_subset_icons(): void
    {
        $this->assertContains('celebrity-marketing', config('v2.fast_pages'));
        $html = $this->html(self::PATH);
        $x = $this->xpath($html);
        $alts = array_map(fn ($n) => $n->getAttribute('alt'), iterator_to_array($x->query('//main//section[contains(@class,"sv2-cel-services")]//img')));
        $this->assertSame(['Celebrity Endorsements Dubai', 'Social Media Collaborations Dubai', 'Event and Store Appearances Dubai',
            'Ad Films and Content Shoots Dubai', 'Celebrity management in Dubai: fees, contracts and approvals'], $alts);
        $this->assertStringContainsString('id="v2-icons"', $html);
        preg_match_all('/\bbi-[a-z0-9-]+/', $html, $m);
        preg_match_all('/\.(bi-[a-z0-9-]+)/', file_get_contents(public_path('assets/vendor/bootstrap-icons/bi-v2.css')), $mm);
        $missing = array_values(array_diff(array_unique($m[0]), array_unique($mm[1]), ['bi-v2', 'bi-subset', 'bi-v2-icons']));
        $this->assertSame([], $missing, 'every icon on this page must be in bi-v2.css');
    }

    /** Same hero and clean layout as the /outdoor-advertising pages (config v2.clean_groups). */
    public function test_hero_quote_line_and_no_3d_pieces(): void
    {
        $this->assertContains('celebrity-marketing', config('v2.clean_groups'));
        $html = $this->html(self::PATH);
        $this->assertSame(1, substr_count($html, 'Get a Quote in 60 Minutes →</a> · <a href="https://api.whatsapp.com/'), 'hero quote line');
        $this->assertStringNotContainsString('class="sv2-hero-ctas"', $html, 'no hero buttons');
        $this->assertStringNotContainsString('class="sv2-hero-chips"', $html, 'no hero badges');
        foreach ([self::PATH, self::PATH . '/bollywood-celebrities', self::PATH . '/sport-personalities'] as $path) {
            $page = $this->html($path);
            $this->assertStringNotContainsString('sv2h-deco', $page, "$path hero must have no 3D pieces");
            $this->assertSame(1, $this->xpath($page)->query('//main[contains(concat(" ", normalize-space(@class), " "), " sv2-clean ")]')->length, "$path is a clean page");
        }
    }
}
