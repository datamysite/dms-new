<?php

namespace Tests\Feature\Seo;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\CrawlsPages;
use Tests\TestCase;

/**
 * Airport Advertising SEO edit pack (2026-12-31): one subject per page, one "from AED" price set, the JETOUR case study
 * blog and the redirects of the pages that competed. Page structure itself is in TransitAirPagesTest.
 */
class AirportAdvertisingPageTest extends TestCase
{
    use CrawlsPages;

    private const MAIN = '/transit-media/airport-advertising';
    private const COST = '/how-much-does-airport-advertising-cost-in-dubai-dxb-2026';
    private const JETOUR = '/jetour-g700-car-display-dubai-airport-case-study';

    public static function pages(): array
    {
        return [
            'main' => [self::MAIN, 'Dubai Airport Advertising: Dubai & UAE Rates 2027', 20],
            'private' => [self::MAIN . '/private-airport', 'Private Airport Advertising Dubai: Private Jet Terminal Ads', 12],
            'sharjah' => [self::MAIN . '/sharjah-airport', 'Sharjah Airport Advertising: Rates & Formats 2027', 12],
            'indian' => [self::MAIN . '/indian-airport', 'Indian Airport Advertising from Dubai: Rates in AED 2027', 12],
            'cost blog' => [self::COST, 'Airport Advertising Cost Dubai: 2027 AED Rate Card', 12],
            'jetour blog' => [self::JETOUR, 'JETOUR G700 at Dubai Airport: Car Display Case Study', 12],
        ];
    }

    #[DataProvider('pages')]
    public function test_title_h1_schema_and_text(string $path, string $title, int $faqs): void
    {
        $x = $this->xpath($this->html($path));
        $this->assertSame($title, trim($x->evaluate('string(//title)')));
        $this->assertSame(1, (int) $x->evaluate('count(//h1)'), "$path: one H1");

        $types = [];
        foreach ($x->query('//script[@type="application/ld+json"]') as $s) {
            $j = json_decode($s->textContent, true);
            $this->assertNotNull($j, "$path: JSON-LD parses");
            foreach ($j['@graph'] ?? [$j] as $node) {
                $type = implode('/', (array) ($node['@type'] ?? '?'));
                $types[] = $type;
                if ($type === 'FAQPage') $this->assertCount($faqs, $node['mainEntity'], "$path: FAQ count");
            }
        }
        foreach (['FAQPage', 'BreadcrumbList'] as $t) $this->assertSame(1, count(array_keys($types, $t, true)), "$path: one $t");
        $this->assertLessThanOrEqual(1, count(array_keys($types, 'Service', true)), "$path: no second Service block");

        foreach ($x->query('//script|//style') as $node) $node->parentNode->removeChild($node);
        $text = preg_replace('/\s+/u', ' ', $x->document->textContent);
        foreach ($x->query('//@alt|//meta/@content') as $a) $text .= ' ' . $a->value;
        $this->assertDoesNotMatchRegularExpression('/\bDMS\b/', $text, "$path: brand written in full");
        $this->assertDoesNotMatchRegularExpression('/(lightbox\w*,? (from|start\w*)[^.]{0,20}AED (40|45),000|AED (185|210),000)/i', $text, "$path: old airport prices");
    }

    public static function redirects(): array
    {
        $rows = [
            '/transit-media/airport-advertising/dubai-airport' => self::MAIN,
            '/dubai-airport-advertising-high-traffic-brand-exposure' => self::MAIN,
            '/why-dubai-airport-ads-offer-unmatched-traveler-reach' => self::MAIN,
            '/private-airport-advertising-dubai-for-luxury-audiences' => self::MAIN . '/private-airport',
            '/sharjah-airport-advertising-strong-reach-at-low-cost' => self::MAIN . '/sharjah-airport',
            '/indian-airport-ads-dubai-connect-with-frequent-flyers' => self::MAIN . '/indian-airport',
        ];

        return array_map(fn ($from, $to) => [$from, $to], array_keys($rows), $rows);
    }

    #[DataProvider('redirects')]
    public function test_old_pages_redirect_once(string $from, string $to): void
    {
        $response = $this->get($from);
        $response->assertStatus(301);
        $this->assertStringEndsWith($to, $response->headers->get('Location'));
    }

    public function test_jetour_pdf_and_banner_rules(): void
    {
        $htaccess = file_get_contents(base_path('.htaccess'));
        $this->assertStringContainsString('jetour-dubai-airport-activation-2026-261218103425-ntwy\.pdf$ %{ENV:BASE}jetour-g700-car-display-dubai-airport-case-study [L,R=301]', $htaccess);
        $this->assertStringContainsString('^public/case-studies/jetour\.pdf$', $htaccess);
        $this->assertStringContainsString('public/assets/img/airport/jetour-g700-dubai-airport$1.webp [L]', $htaccess);
    }

    public function test_jetour_case_study_card_links_to_the_blog(): void
    {
        $x = $this->xpath($this->html(self::MAIN));
        $this->assertGreaterThan(0, $x->query('//main//a[contains(@href,"' . ltrim(self::JETOUR, '/') . '")]')->length);
        $this->assertSame(0, $x->query('//a[contains(@href,"airport-advertising/dubai-airport") or contains(@href,"jetour-dubai-airport-activation-2026")]')->length, 'no links to the old addresses');
    }

    public function test_private_page_third_guide_card(): void
    {
        $x = $this->xpath($this->html(self::MAIN . '/private-airport'));
        $this->assertSame(3, $x->query('//*[@id="hv2-blogs"]//a[contains(@class,"hv2-blog")]')->length);
        $this->assertSame(1, $x->query('//*[@id="hv2-blogs"]//a[contains(@class,"hv2-blog")][contains(@href,"/celebrity-marketing")]')->length);
    }
}
