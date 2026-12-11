<?php

namespace App\Support;

/**
 * Turns a stored "process" section (.hv2-steps cards) into the open-book block when the page is rendered, so no database row
 * has to be rewritten. Switched by config('v2.process_book'); styled and driven by assets/{css,js}/book-v2.*.
 *
 * Step titles and text are copied byte for byte, with their own tags. Anything unexpected returns the row unchanged.
 */
class ProcessBook
{
    private static ?array $art = null;

    private static function art(string $key): ?array
    {
        self::$art ??= require __DIR__ . '/process-art.php';

        return self::$art[$key] ?? null;
    }

    /** Does any of these rows get the book (so the page must load its CSS and JS)? */
    public static function used(iterable $sections): bool
    {
        foreach ($sections as $s) {
            $content = (string) $s->content;
            if (str_contains($content, 'data-sv2-book')) {
                return true;
            }
            if (config('v2.process_book') && self::art((string) $s->section_key) && str_contains($content, 'hv2-steps')) {
                return true;
            }
        }

        return false;
    }

    public static function apply(string $html, string $key, string $label): string
    {
        $art = config('v2.process_book') ? self::art($key) : null;
        if (! $art || ! ($block = self::div($html, '<div class="hv2-steps'))) {
            return $html;
        }
        [$from, $to] = $block;
        $steps = substr($html, $from, $to - $from);

        preg_match_all('#<span class="hv2-step-no[^"]*"[^>]*>(\d+)</span>\s*<div class="hv2-step-badge">\s*<span>\d+</span>\s*<i class="bi (bi-[a-z0-9-]+)"[^>]*></i>\s*</div>\s*(<h3[^>]*>.*?</h3>|<p class="sv2-step-title">.*?</p>)\s*(<p>.*?</p>)#s', $steps, $found, PREG_SET_ORDER);
        if (count($found) < 2 || count($found) !== count($art) || count($found) !== substr_count($steps, 'hv2-step hv2-step--')) {
            return $html;
        }

        $total = sprintf('%02d', count($found));
        $spreads = '';
        foreach ($found as $i => [, $no, $icon, $title, $text]) {
            $folio = $no . ' / ' . $total;
            $spreads .= '<article class="sv2-bk-spread">'
                . '<div class="sv2-bk-page sv2-bk-text" data-no="' . $no . '" data-folio="' . $folio . '">'
                . '<div class="sv2-bk-badge" aria-hidden="true"><i class="bi ' . $icon . '"></i></div>' . $title . $text . '</div>'
                . '<div class="sv2-bk-page sv2-bk-art" data-folio="' . $folio . '" aria-hidden="true"><div class="sv2-ill sv2-ill--' . $art[$i][0] . '">' . self::draw($icon, ...$art[$i]) . '</div></div>'
                . '</article>';
        }

        $book = '<div class="sv2-book" data-sv2-book data-reveal="up"><div class="sv2-bk-cover">'
            . '<em class="sv2-bk-margin sv2-bk-margin--l" data-label="' . e($label) . '" aria-hidden="true"></em>'
            . '<em class="sv2-bk-margin sv2-bk-margin--r" data-label="01 / ' . $total . '" aria-hidden="true"></em>'
            . '<div class="sv2-bk-stage">' . $spreads . '</div></div></div>';

        return self::trail(substr($html, 0, $from) . $book . substr($html, $to));
    }

    /** between the book's wrapper and the text that was under the steps (page.blade.php gives each its own wrapper) */
    public const TAIL = '<!--sv2-bk-tail-->';

    /** Text stored under the steps moves to its own block after the wrapper: inside it, the held book stayed pinned and the
        text scrolled over it. */
    private static function trail(string $html): string
    {
        if (! preg_match('#<p class="[^"]*sv2-process-foot[^"]*"[^>]*>.*?</p>#s', $html, $foot) || ! preg_match('#<section class="([^"]*hv2-process[^"]*)"#', $html, $section)) {
            return $html;
        }

        return str_replace($foot[0], '', $html)
            . self::TAIL . '<section class="' . $section[1] . ' sv2-bk-tail"><div class="hv2-container">' . $foot[0] . '</div></section>';
    }

    /** Start and end offsets of the div that begins with $open, nested divs included. */
    private static function div(string $html, string $open): ?array
    {
        $from = strpos($html, $open);
        if ($from === false) {
            return null;
        }
        $depth = 0;
        preg_match_all('#<div\b|</div>#', $html, $tags, PREG_OFFSET_CAPTURE, $from);
        foreach ($tags[0] as [$tag, $at]) {
            $depth += $tag === '</div>' ? -1 : 1;
            if ($depth === 0) {
                return [$from, $at + 6];
            }
        }

        return null;
    }

    /** One drawing. div / em / i only: the legacy dark-section rules repaint p, span, li and b white. */
    private static function draw(string $icon, string $kind, string $title, array $labels, string $note = ''): string
    {
        $head = '<div class="sv2-ill-head"><i class="bi ' . $icon . '"></i><div>' . e($title) . '</div>'
            . ($kind === 'calendar' ? '<div class="sv2-ill-chip">AED</div>' : '') . '</div>';
        $chips = $labels === [] ? '' : '<div class="sv2-ill-chips">' . implode('', array_map(
            fn ($l) => '<div class="sv2-ill-chip"><i class="bi bi-check2"></i> ' . e($l) . '</div>', $labels)) . '</div>';
        $done = $note === '' ? '' : '<div class="sv2-ill-done"><i class="bi bi-check-circle-fill"></i> ' . e($note) . '</div>';
        $bar = fn (int $w) => '<em class="sv2-ill-bar" style="width: ' . $w . '%"></em>';
        $pin = '<i class="bi bi-geo-alt"></i>';

        switch ($kind) {
            case 'form':
                $widths = [82, 54, 66, 90];
                $rows = '';
                foreach ($labels as $i => $l) {
                    $rows .= '<div class="sv2-ill-field"><div>' . e($l) . '</div>' . $bar($widths[$i % 4])
                        . ($l === 'Budget' ? '<div class="sv2-ill-chip">AED</div>' : '<div></div>') . '</div>';
                }

                return $head . $rows . $done;

            case 'calendar':
                $cells = fn (string $p) => implode('', array_map(
                    fn ($c) => ['.' => '<em></em>', 'x' => '<em class="on"></em>', 'h' => '<em class="hold"></em>'][$c], str_split($p)));
                $rows = '';
                foreach (['xx.....', '..hhh..', '....xxx', '.xxxx..'] as $pattern) {
                    $rows .= '<div class="sv2-ill-row">' . $pin . $cells($pattern) . '</div>';
                }

                return $head . $rows . '<div class="sv2-ill-legend"><div><em class="hold"></em> ' . e($labels[0]) . '</div><div><em></em> ' . e($labels[1]) . '</div></div>';

            case 'artwork':
                return $head . '<div class="sv2-ill-art"><div class="sv2-ill-board"><em></em><em></em></div></div>'
                    . '<div class="sv2-ill-chips">' . implode('', array_map(
                        fn ($l) => '<div class="sv2-ill-chip"><i class="bi bi-patch-check"></i> ' . e($l) . '</div>', $labels)) . '</div>';

            case 'proof':
                $shot = '<div class="sv2-ill-shot"><i class="bi bi-calendar2-week"></i></div>';
                $line = fn (int $w) => '<div><i class="bi bi-check2"></i>' . $bar($w) . '<em class="sv2-ill-bar"></em></div>';

                return $head . '<div class="sv2-ill-shots">' . $shot . $shot . $shot . '</div>'
                    . ($chips ?: '<div class="sv2-ill-report">' . $line(80) . $line(62) . $line(72) . '</div>');

            case 'list':
                $rows = implode('', array_map(
                    fn ($l) => '<div class="sv2-ill-item"><em></em><div>' . e($l) . '</div>' . $pin . '</div>', $labels));

                return $head . $rows . $done;

            case 'survey':
                return $head . '<div class="sv2-ill-art"><div class="sv2-ill-wall">' . str_repeat('<em></em>', 8) . '</div></div>' . $chips;

            case 'permit':
                return $head . '<div class="sv2-ill-doc">' . $bar(70) . $bar(92) . $bar(84) . $bar(58)
                    . '<div class="sv2-ill-stamp">' . e($note) . '</div></div>' . $chips;

            case 'print':
                return $head . '<div class="sv2-ill-press"><em class="roll"></em><div class="sheet"><em></em><em></em></div><em class="roll"></em></div>' . $chips;

            case 'install':
                return $head . '<div class="sv2-ill-site"><em class="post"></em><em class="post"></em><div class="sheet"><em></em><em></em></div></div>' . $chips;

            case 'route':
                return $head . '<div class="sv2-ill-map"><em class="road"></em><em class="road"></em><em class="road"></em>' . str_repeat($pin, 4) . '</div>' . $chips;

            case 'items':
                $rows = implode('', array_map(
                    fn ($l) => '<div class="sv2-ill-item"><em class="sv2-ill-tile"><i class="bi ' . $icon . '"></i></em><div>' . e($l) . '</div><i class="bi bi-check2"></i></div>', $labels));

                return $head . $rows . $done;

            case 'people':
                $rows = implode('', array_map(
                    fn ($l) => '<div class="sv2-ill-item"><em class="sv2-ill-person"></em><div>' . e($l) . '</div><i class="bi bi-star-fill"></i></div>', $labels));

                return $head . $rows . $done;

            case 'pitch':
                return $head . '<div class="sv2-ill-chat"><div>' . $bar(90) . $bar(60) . '</div><div class="me">' . $bar(80) . $bar(45) . '</div><div>' . $bar(55) . '</div></div>' . $chips;

            case 'shoot':
                return $head . '<div class="sv2-ill-frame"><em></em><em></em><em></em><em></em><i class="bi bi-play-fill"></i></div>' . $chips;

            case 'article':
                return $head . '<div class="sv2-ill-news"><em class="headline"></em><em class="photo"></em><div>' . $bar(100) . $bar(88) . $bar(96) . $bar(70) . '</div></div>' . $chips;

            case 'chart':
                $bars = implode('', array_map(fn ($h) => '<em style="height: ' . $h . '%"></em>', [34, 52, 44, 68, 60, 82, 94]));

                return $head . '<div class="sv2-ill-chart">' . $bars . '</div>' . $chips;

            case 'screen':
                return $head . '<div class="sv2-ill-screens"><div class="tv"><i class="bi bi-play-fill"></i></div><div class="mobile"><em></em><em></em></div></div>' . $chips;

            case 'heat':
                return $head . '<div class="sv2-ill-map sv2-ill-map--heat"><em class="road"></em><em class="road"></em><em class="road"></em>'
                    . '<em class="spot"></em><em class="spot"></em><em class="spot"></em></div>' . $chips;
        }

        return $head . $chips . $done;
    }
}
