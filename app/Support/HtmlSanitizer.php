<?php

namespace App\Support;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><div><h1><h2><h3><h4><strong><b><em><i><u><s><ul><ol><li><blockquote><pre><code><a><img><span><hr><figure><figcaption><table><thead><tbody><tfoot><tr><th><td>';

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // If content has no HTML tags at all (legacy plain text), preserve line breaks safely.
        if (! preg_match('/<[a-z][\s\S]*>/i', $html)) {
            return nl2br(e($html));
        }

        $clean = strip_tags($html, self::ALLOWED_TAGS);

        // Strip inline event handlers (onclick, onerror, etc.)
        $clean = (string) preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);

        // Neutralize javascript:/vbscript: URLs in href and src attributes
        $clean = (string) preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript):[^"\']*\2/i', '$1=$2#$2', $clean);

        // Block unsafe data: URLs while allowing safe raster image data URLs (png/jpeg/webp/gif)
        $clean = (string) preg_replace_callback(
            '/(href|src)\s*=\s*(["\'])\s*(data:[^"\']*)\2/i',
            function (array $matches): string {
                $attr = strtolower($matches[1]);
                $quote = $matches[2];
                $url = $matches[3];

                if ($attr === 'src' && preg_match('/^data:image\/(?:png|jpeg|jpg|webp|gif);base64,/i', $url)) {
                    return "{$attr}={$quote}{$url}{$quote}";
                }

                return "{$attr}={$quote}#{$quote}";
            },
            $clean
        );

        return $clean;
    }
}
