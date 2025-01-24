<?php

namespace Cedro\TwigExtension\Classes;

class StringHandler
{
    public static function pluralize(int $num, array $words, bool $returnOnlyWord = false): string
    {
        if (empty($words)) {
            return $num;
        }

        $nominativeSingle = $words[0] ?? '';
        $genitiveSingle = $words[1] ?? $nominativeSingle;
        $genitivePlural = $words[2] ?? $genitiveSingle;

        $calcNum = $num % 100;

        if ($calcNum > 19) {
            $calcNum = $calcNum % 10;
        }

        $result = $returnOnlyWord ? '' : $num . ' ';

        $result .= match ($calcNum) {
            1 => $nominativeSingle,
            2, 3, 4 => $genitiveSingle,
            default => $genitivePlural,
        };

        return trim($result);
    }
}
