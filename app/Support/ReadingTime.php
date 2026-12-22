<?php

namespace App\Support;

final class ReadingTime
{
    /**
     * Unicode-safe reading time estimate (supports English, Hindi Devanagari, and Hinglish).
     */
    public static function minutes(?string $html, int $wordsPerMinute = 200): int
    {
        $plain = trim(html_entity_decode(strip_tags($html ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plain === '') {
            return 1;
        }

        $words = preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY);
        $count = is_array($words) ? count($words) : 0;

        return max(1, (int) ceil($count / max(1, $wordsPerMinute)));
    }
}
