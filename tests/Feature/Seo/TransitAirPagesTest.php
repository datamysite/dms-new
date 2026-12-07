<?php

namespace Tests\Feature\Seo;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * Airline / Airport / Dubai Airport / Sharjah Airport (services 30, 67, 69, 70): rebuilt 2026-12-07 from the owner's
 * final copy (DB rows). Pins H1, section order, one FAQPage per page, the quote modal and the quiet logo strip.
 */
class TransitAirPagesTest extends TestCase
{
    use CrawlsPages;

    public static function pages(): array
    {
        return [
            'airline' => ['/transit-media/airline-advertising', 'Airline Advertising Dubai', 12, [
                'Trusted by brands across the UAE', 'Airline Advertising in the UAE, Explained', 'Airlines We Book for Inflight Advertising',
                'Inflight Advertising Formats We Book', 'Airline Advertising Prices in the UAE for 2026', 'Inflight Magazine or Seatback Screen: Which Should You Choose?',
                'Who Airline Advertising Works For', "What You Can and Can't Target With Airline Ads in the UAE", 'How We Run Your Airline Advertising Campaign',
                'Recent Transit and Airline Campaigns', 'Your Airline Advertising Agency in Dubai', 'Speak With Our Planning Team',
                'Airline Advertising Dubai FAQs', 'Get Your Airline Advertising Quote in 60 Minutes']],
            'airport' => ['/transit-media/airport-advertising', 'Airport Advertising Dubai', 12, [
                'Trusted by brands across the UAE', 'Airport Advertising in the UAE, Explained', 'International Airport Advertising Across the UAE and India',
                'Airport Advertising Formats We Book', 'Where Airport Ads Work Best: Arrivals, Departures, Transit and Lounges',
                'Airport Advertising Cost in Dubai and the UAE for 2026', 'DXB, Sharjah, Abu Dhabi or DWC: Which Airport Should You Choose?',
                'How We Run Your Airport Advertising Campaign', 'Recent Transit and Airport Campaigns', 'Your Airport Advertising Agency in the UAE',
                'Speak With Our Planning Team', 'Airport Advertising FAQs', 'Get Your Airport Advertising Quote in 60 Minutes']],
            'dubai-airport' => ['/transit-media/airport-advertising/dubai-airport', 'Dubai Airport Advertising', 9, [
                'Trusted by brands across the UAE', 'Dubai Airport Advertising Explained', 'DXB Terminals: Which One Fits Your Brand',
                'Advertising Formats at Dubai Airport', 'Where Your Ad Sits on the Passenger Journey', 'Airport Advertising Dubai: DXB Rates 2026',
                'How We Book Your Dubai Airport Campaign', 'Brands That Get the Most From DXB', 'Why Book Dubai Airport With DataMySite',
                'Explore More Airport Advertising', 'Dubai Airport Advertising FAQs', 'Ready to Put Your Brand in DXB?']],
            'sharjah-airport' => ['/transit-media/airport-advertising/sharjah-airport', 'Sharjah Airport Advertising', 8, [
                'Trusted by brands across the UAE', 'Sharjah Airport Advertising Explained', 'Who Flies Through Sharjah', 'What You Can Book at Sharjah Airport',
                'Zones Inside the Terminal', 'Airport Advertising Sharjah: SHJ Rates 2026', 'Sharjah or Dubai Airport: Which Should You Pick?',
                'From Brief to Live in Four Steps', 'Brands That Do Well at SHJ', 'Why Book Sharjah Airport With DataMySite',
                'More Airport and Airline Advertising', 'Sharjah Airport Advertising FAQs', 'Ready to Advertise at Sharjah Airport?']],
            'indian-airport' => ['/transit-media/airport-advertising/indian-airport', 'Indian Airport Advertising Dubai', 9, [
                'Brands that advertise with us', 'What Is Indian Airport Advertising?', 'Where UAE Brands Meet Indian Travellers', 'Indian Airports We Cover',
                'Indian Airport Advertising Formats', 'Indian Airport Advertising Rates in AED', 'How to Book Indian Airport Ads from Dubai',
                'Who Indian Airport Advertising Suits', 'Why Choose DataMySite for Indian Airport Advertising', 'Case Studies',
                'Related Airport Advertising Services', 'Indian Airport Advertising FAQs', 'Start Your Indian Airport Advertising Dubai Campaign']],
        ];
    }

    private function texts(\DOMXPath $x, string $q): array
    {
        return array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), iterator_to_array($x->query($q)));
    }

    #[DataProvider('pages')]
    public function test_page_structure(string $path, string $h1, int $faqs, array $h2s): void
    {
        $html = $this->html($path);
        $x = $this->xpath($html);
        $this->assertSame([$h1], $this->texts($x, '//h1'), "$path H1");

        $all = $this->texts($x, '//main//h2');
        $last = -1;
        foreach ($h2s as $h) {
            $found = array_keys($all, $h, true);
            $this->assertCount(1, $found, "$path: one H2 \"$h\"");
            $this->assertGreaterThan($last, $found[0], "$path: \"$h\" in copy order");
            $last = $found[0];
        }

        $types = [];
        foreach ($x->query('//script[@type="application/ld+json"]') as $s) {
            $j = json_decode($s->textContent, true);
            foreach (isset($j['@graph']) ? $j['@graph'] : (array_is_list((array) $j) ? $j : [$j]) as $node) $types[] = $node['@type'] ?? '?';
            if (($j['@type'] ?? '') === 'FAQPage') $this->assertCount($faqs, $j['mainEntity'], "$path FAQ count");
        }
        foreach (['FAQPage', 'Service', 'BreadcrumbList'] as $t) $this->assertSame(1, count(array_keys($types, $t, true)), "$path: one $t");

        $this->assertSame(1, $x->query('//*[@id="sv2-quote-modal"]')->length, "$path: one quote modal");
        $this->assertStringContainsString('sv2-quiet-mq', $html, "$path: quiet logo marquee (config v2.quiet_marquee)");
        $this->assertDoesNotMatchRegularExpression('#\[(Button|H[23]|Case study|Client logo)#', $html, "$path: no copy placeholders");
    }

    /* owner UX changes, 2026-12-07: rate buttons (airline sub pages redirect back on production), cards not a table,
       two-column why-us block, no blogs, FAQ links */
    public function test_airline_page_owner_changes(): void
    {
        $path = '/transit-media/airline-advertising';
        $x = $this->xpath($this->html($path));

        $this->assertSame(['Get Emirates Rates', 'Get Etihad Rates', 'Get flydubai Rates', 'Get Air Arabia Rates', 'Get SpiceJet Rates'],
            $this->texts($x, '//*[@id="sv2-airline-carriers"]//button[@data-sv2-open="sv2-quote-modal"]'));
        $this->assertSame(0, $x->query('//a[contains(@href,"-airline")]')->length, 'no links to the airline sub pages');

        $this->assertSame(0, $x->query('//*[@id="sv2-airline-magazine-vs-screen"]//table')->length, 'comparison without a table');
        $this->assertSame(['Inflight magazine', 'Seatback screen'], $this->texts($x, '//*[@id="sv2-airline-magazine-vs-screen"]//h3'));

        $this->assertSame(4, $x->query('//section[contains(@class,"sv2-planner--split")]//ul[contains(@class,"sv2-split-tiles")]/li')->length, 'why-us: two columns, four tiles');
        $this->assertNotContains('Blogs', $this->texts($x, '//main//h2'), 'blogs section removed');

        $faq = '//div[contains(@class,"hv2-faq-a")]//a';   // the template rebuilds the FAQ row as an accordion
        $links = array_map(fn ($a) => [trim($a->textContent), parse_url($a->getAttribute('href'), PHP_URL_PATH)], iterator_to_array($x->query($faq)));
        $this->assertSame([['airport advertising', '/transit-media/airport-advertising'], ['creative team', '/creative-and-cgi-advertising'], ['transit media', '/transit-media']], $links);
    }

    /* owner UX changes on the airport page, 2026-12-07: explore buttons fit their cards, comparison as cards,
       two-column why-us block, no blogs, FAQ links (same as the airline page) */
    public function test_airport_page_owner_changes(): void
    {
        $x = $this->xpath($this->html('/transit-media/airport-advertising'));

        $hrefs = array_map(fn ($a) => parse_url($a->getAttribute('href'), PHP_URL_PATH), iterator_to_array($x->query('//*[@id="sv2-airport-airports"]//a[contains(@class,"hv2-btn")]')));
        $this->assertSame(['/transit-media/airport-advertising/dubai-airport', '/transit-media/airport-advertising/sharjah-airport', '/transit-media/airport-advertising/indian-airport'],
            array_map(fn ($p) => preg_replace('#^/datamysite#', '', $p), $hrefs));

        $this->assertSame(0, $x->query('//*[@id="sv2-airport-choose"]//table')->length, 'comparison without a table');
        $this->assertSame(['DXB', 'Sharjah', 'Abu Dhabi', 'DWC'], $this->texts($x, '//*[@id="sv2-airport-choose"]//article[contains(@class,"sv2-cmp-card")]/h3'));

        $this->assertSame(4, $x->query('//section[contains(@class,"sv2-planner--split")]//ul[contains(@class,"sv2-split-tiles")]/li')->length, 'why-us: two columns, four tiles');
        $this->assertNotContains('Blogs', $this->texts($x, '//main//h2'), 'blogs section removed');

        $links = array_map(fn ($a) => [trim($a->textContent), preg_replace('#^/datamysite#', '', parse_url($a->getAttribute('href'), PHP_URL_PATH))], iterator_to_array($x->query('//div[contains(@class,"hv2-faq-a")]//a')));
        $this->assertSame([['creative team', '/creative-and-cgi-advertising'], ['airline advertising', '/transit-media/airline-advertising'], ['transit media', '/transit-media']], $links);
    }

    /* owner UX changes on the Dubai and Sharjah Airport pages, 2026-12-07: why-us in two columns (quote right),
       related links as photo cards with a description, Sharjah comparison as cards, no blogs */
    public function test_dubai_and_sharjah_owner_changes(): void
    {
        $air = '/transit-media/airport-advertising';
        foreach ([
            'dubai-airport' => ['dxb-related', [$air, "$air/sharjah-airport", '/transit-media/airline-advertising']],
            'sharjah-airport' => ['shj-related', [$air, "$air/dubai-airport", '/transit-media/airline-advertising']],
        ] as $slug => [$related, $paths]) {
            $x = $this->xpath($this->html("$air/$slug"));
            $this->assertSame(1, $x->query('//section[contains(@class,"sv2-planner--split")]//div[contains(@class,"sv2-split-r")]/figure[contains(@class,"sv2-planner-quote")]')->length, "$slug: quote in the right column");
            $this->assertSame(1, $x->query('//div[contains(@class,"sv2-split-r")]//button[@data-sv2-open="sv2-quote-modal"]')->length, "$slug: why-us button opens the quote modal");
            $this->assertNotContains('Blogs', $this->texts($x, '//main//h2'), "$slug: blogs section removed");

            $cards = $x->query("//*[@id=\"sv2-$related\"]//article[contains(@class,\"sv2-format-card\")]");
            $this->assertSame(3, $cards->length, "$slug: three related cards");
            foreach ($cards as $c) {
                $this->assertSame(1, $x->query('.//img', $c)->length, "$slug: card photo");
                $this->assertNotSame('', trim($x->query('.//p', $c)->item(0)?->textContent ?? ''), "$slug: card description");
            }
            $hrefs = array_map(fn ($a) => preg_replace('#^/datamysite#', '', parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($x->query("//*[@id=\"sv2-$related\"]//a[contains(@class,\"hv2-btn\")]")));
            $this->assertSame($paths, $hrefs, "$slug: related links");
        }

        $x = $this->xpath($this->html("$air/sharjah-airport"));
        $this->assertSame(0, $x->query('//*[@id="sv2-shj-vs-dxb"]//table')->length, 'Sharjah comparison without a table');
        $this->assertSame(['Sharjah (SHJ)', 'Dubai (DXB)'], $this->texts($x, '//*[@id="sv2-shj-vs-dxb"]//article/h3'));
    }

    /* Indian Airport (service 71, 2026-12-07): one table per page (the rates), airports as cards, five-step process,
       why-us in two columns without a button, related links as photo cards, no blogs */
    public function test_indian_airport_owner_changes(): void
    {
        $air = '/transit-media/airport-advertising';
        $x = $this->xpath($this->html("$air/indian-airport"));

        $this->assertSame(1, $x->query('//main//table')->length, 'one table per page');
        $this->assertSame(1, $x->query('//*[@id="sv2-ind-rates"]//table')->length, 'the table is the rates');
        $this->assertSame(1, $x->query('//*[@id="sv2-ind-rates"]//button[@data-sv2-open="sv2-quote-modal"]')->length, 'rates button opens the quote modal');
        $this->assertSame(8, $x->query('//*[@id="sv2-ind-airports"]//article[contains(@class,"sv2-cmp-card")]')->length, 'eight airport cards');
        $this->assertSame(1, $x->query('//section[contains(@class,"sv2-process--five")]')->length, 'five-step layout');
        $this->assertSame(5, $x->query('//section[contains(@class,"sv2-process--five")]//div[contains(concat(" ",@class," ")," hv2-step ")]')->length, 'five steps');

        $this->assertSame(1, $x->query('//section[contains(@class,"sv2-planner--split")]//div[contains(@class,"sv2-split-r")]/figure[contains(@class,"sv2-planner-quote")]')->length, 'quote in the right column');
        $this->assertNotContains('Blogs', $this->texts($x, '//main//h2'), 'blogs section removed');

        $cards = $x->query('//*[@id="sv2-ind-related"]//article[contains(@class,"sv2-format-card")]');
        $this->assertSame(3, $cards->length, 'three related photo cards');
        foreach ($cards as $c) $this->assertSame(1, $x->query('.//img', $c)->length, 'related card photo');
        $hrefs = array_map(fn ($a) => preg_replace('#^/datamysite#', '', parse_url($a->getAttribute('href'), PHP_URL_PATH)), iterator_to_array($x->query('//*[@id="sv2-ind-related"]//a[contains(@class,"hv2-btn")]')));
        $this->assertSame([$air, "$air/dubai-airport", "$air/sharjah-airport"], $hrefs, 'related links');
    }

    /* long carousel button labels wrap inside the card (the card clips overflow), see service-v2.css */
    public function test_format_card_buttons_wrap(): void
    {
        $css = file_get_contents(public_path('assets/css/service-v2.css'));
        $this->assertMatchesRegularExpression('/\.sv2-format-body \.hv2-btn \{[^}]*max-width: 100%;[^}]*white-space: normal;/', $css);
    }
}
