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
}
