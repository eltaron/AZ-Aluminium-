<?php

namespace App\Support;

/**
 * DomPDF draws Arabic as separate, left-to-right letters. This turns a string into the
 * joined "presentation forms" (isolated / final / initial / medial glyphs, lam-alef ligatures)
 * in visual order, so the PDF reads correctly. Latin words and numbers keep their direction.
 */
class ArabicShaper
{
    /** letter => [isolated, final, initial, medial]; a null initial means the letter never joins the next one */
    private const FORMS = [
        0x0621 => [0xFE80, 0xFE80, null, null], 0x0622 => [0xFE81, 0xFE82, null, null], 0x0623 => [0xFE83, 0xFE84, null, null],
        0x0624 => [0xFE85, 0xFE86, null, null], 0x0625 => [0xFE87, 0xFE88, null, null], 0x0626 => [0xFE89, 0xFE8A, 0xFE8B, 0xFE8C],
        0x0627 => [0xFE8D, 0xFE8E, null, null], 0x0628 => [0xFE8F, 0xFE90, 0xFE91, 0xFE92], 0x0629 => [0xFE93, 0xFE94, null, null],
        0x062A => [0xFE95, 0xFE96, 0xFE97, 0xFE98], 0x062B => [0xFE99, 0xFE9A, 0xFE9B, 0xFE9C], 0x062C => [0xFE9D, 0xFE9E, 0xFE9F, 0xFEA0],
        0x062D => [0xFEA1, 0xFEA2, 0xFEA3, 0xFEA4], 0x062E => [0xFEA5, 0xFEA6, 0xFEA7, 0xFEA8], 0x062F => [0xFEA9, 0xFEAA, null, null],
        0x0630 => [0xFEAB, 0xFEAC, null, null], 0x0631 => [0xFEAD, 0xFEAE, null, null], 0x0632 => [0xFEAF, 0xFEB0, null, null],
        0x0633 => [0xFEB1, 0xFEB2, 0xFEB3, 0xFEB4], 0x0634 => [0xFEB5, 0xFEB6, 0xFEB7, 0xFEB8], 0x0635 => [0xFEB9, 0xFEBA, 0xFEBB, 0xFEBC],
        0x0636 => [0xFEBD, 0xFEBE, 0xFEBF, 0xFEC0], 0x0637 => [0xFEC1, 0xFEC2, 0xFEC3, 0xFEC4], 0x0638 => [0xFEC5, 0xFEC6, 0xFEC7, 0xFEC8],
        0x0639 => [0xFEC9, 0xFECA, 0xFECB, 0xFECC], 0x063A => [0xFECD, 0xFECE, 0xFECF, 0xFED0], 0x0641 => [0xFED1, 0xFED2, 0xFED3, 0xFED4],
        0x0642 => [0xFED5, 0xFED6, 0xFED7, 0xFED8], 0x0643 => [0xFED9, 0xFEDA, 0xFEDB, 0xFEDC], 0x0644 => [0xFEDD, 0xFEDE, 0xFEDF, 0xFEE0],
        0x0645 => [0xFEE1, 0xFEE2, 0xFEE3, 0xFEE4], 0x0646 => [0xFEE5, 0xFEE6, 0xFEE7, 0xFEE8], 0x0647 => [0xFEE9, 0xFEEA, 0xFEEB, 0xFEEC],
        0x0648 => [0xFEED, 0xFEEE, null, null], 0x0649 => [0xFEEF, 0xFEF0, null, null], 0x064A => [0xFEF1, 0xFEF2, 0xFEF3, 0xFEF4],
        0x0640 => [0x0640, 0x0640, 0x0640, 0x0640], // tatweel
    ];

    /** lam + alef variants => [isolated, final] */
    private const LAM_ALEF = [0x0622 => [0xFEF5, 0xFEF6], 0x0623 => [0xFEF7, 0xFEF8], 0x0625 => [0xFEF9, 0xFEFA], 0x0627 => [0xFEFB, 0xFEFC]];

    public static function hasArabic(string $text): bool
    {
        return (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
    }

    /** Shape + reorder one line of text for a left-to-right renderer. */
    public static function shape(string $text): string
    {
        if (! self::hasArabic($text)) {
            return $text;
        }

        return implode("\n", array_map([self::class, 'shapeLine'], preg_split('/\R/u', $text)));
    }

    private static function shapeLine(string $line): string
    {
        $chars = preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY);
        $codes = array_map(fn ($c) => mb_ord($c, 'UTF-8'), $chars);
        $isMark = fn (int $c) => $c >= 0x064B && $c <= 0x065F || $c === 0x0670;
        $out = [];
        $count = count($codes);

        for ($i = 0; $i < $count; $i++) {
            $c = $codes[$i];
            if ($isMark($c)) {
                continue; // diacritics are dropped (DejaVu has no positioning for them)
            }
            if (! isset(self::FORMS[$c])) {
                $out[] = $c;
                continue;
            }
            // neighbours, skipping diacritics
            $p = $i - 1;
            while ($p >= 0 && $isMark($codes[$p])) $p--;
            $n = $i + 1;
            while ($n < $count && $isMark($codes[$n])) $n++;
            $prev = $p >= 0 ? $codes[$p] : null;
            $next = $n < $count ? $codes[$n] : null;
            $joinsPrev = $prev !== null && isset(self::FORMS[$prev]) && self::FORMS[$prev][2] !== null;

            // lam-alef ligature
            if ($c === 0x0644 && $next !== null && isset(self::LAM_ALEF[$next])) {
                $out[] = self::LAM_ALEF[$next][$joinsPrev ? 1 : 0];
                $i = $n;
                continue;
            }
            $joinsNext = self::FORMS[$c][2] !== null && $next !== null && isset(self::FORMS[$next]);
            $form = match (true) {
                $joinsPrev && $joinsNext => 3,
                $joinsPrev => 1,
                $joinsNext => 2,
                default => 0,
            };
            $out[] = self::FORMS[$c][$form] ?? self::FORMS[$c][0];
        }

        // visual order: the line is right-to-left, but runs of Latin letters / digits stay left-to-right
        $runs = [];
        $current = '';
        $currentLtr = null;
        foreach ($out as $code) {
            $ch = mb_chr($code, 'UTF-8');
            $ltr = (bool) preg_match('/[A-Za-z0-9€.,:\/%@\-+]/u', $ch);
            $neutral = $ch === ' ' || (! $ltr && ! preg_match('/[\x{0600}-\x{06FF}\x{FE70}-\x{FEFF}]/u', $ch));
            if ($neutral && $currentLtr === true && $ch === ' ') {
                $current .= $ch; // keep spaces inside a Latin phrase
                continue;
            }
            $kind = $neutral ? false : $ltr;
            if ($currentLtr !== null && $kind !== $currentLtr) {
                $runs[] = [$currentLtr, $current];
                $current = '';
            }
            $currentLtr = $kind;
            $current .= $ch;
        }
        if ($current !== '') {
            $runs[] = [$currentLtr, $current];
        }
        // spaces around a Latin phrase belong to the surrounding right-to-left text
        $split = [];
        foreach ($runs as [$ltr, $text]) {
            if ($ltr && preg_match('/^(\s*)(.*?)(\s*)$/su', $text, $m)) {
                if ($m[1] !== '') $split[] = [false, $m[1]];
                $split[] = [true, $m[2]];
                if ($m[3] !== '') $split[] = [false, $m[3]];
            } else {
                $split[] = [$ltr, $text];
            }
        }
        $runs = $split;

        $mirror = ['(' => ')', ')' => '(', '[' => ']', ']' => '[', '<' => '>', '>' => '<', '«' => '»', '»' => '«'];

        return implode('', array_map(function ($run) use ($mirror) {
            [$ltr, $text] = $run;
            if ($ltr) {
                return $text;
            }
            $letters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

            return implode('', array_map(fn ($ch) => $mirror[$ch] ?? $ch, array_reverse($letters)));
        }, array_reverse($runs)));
    }
}
