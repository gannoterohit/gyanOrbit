<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Strict tag -> allowed attributes map.
     *
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ELEMENTS = [
        'p' => [],
        'br' => [],
        'div' => [],
        'h1' => ['id'],
        'h2' => ['id'],
        'h3' => ['id'],
        'h4' => ['id'],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        's' => [],
        'ul' => [],
        'ol' => ['start', 'type'],
        'li' => [],
        'blockquote' => ['cite'],
        'pre' => [],
        'code' => ['class'],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading', 'decoding'],
        'span' => [],
        'hr' => [],
        'figure' => [],
        'figcaption' => [],
        'table' => [],
        'thead' => [],
        'tbody' => [],
        'tfoot' => [],
        'tr' => [],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
    ];

    /**
     * Elements whose contents must be dropped entirely (not unwrapped).
     *
     * @var array<int, string>
     */
    private const DROP_CONTENT_ELEMENTS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'noscript', 'template', 'form', 'input', 'button', 'textarea', 'select',
    ];

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Legacy plain-text fallback
        if (! preg_match('/<[a-z][\s\S]*>/i', $html)) {
            return nl2br(e($html));
        }

        $prevUseErrors = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__go_root__">'.$html.'</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        $root = $dom->getElementById('__go_root__');
        if (! $root) {
            return e(strip_tags($html));
        }

        self::sanitizeChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        // Iterate backwards because we may remove/replace nodes in place.
        for ($i = $parent->childNodes->length - 1; $i >= 0; $i--) {
            $node = $parent->childNodes->item($i);
            if (! $node) {
                continue;
            }

            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if (! ($node instanceof DOMElement)) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP_CONTENT_ELEMENTS, true)) {
                $parent->removeChild($node);

                continue;
            }

            if (! array_key_exists($tag, self::ALLOWED_ELEMENTS)) {
                // First sanitize descendants, then unwrap the disallowed tag.
                self::sanitizeChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeAttributes($node, $tag, self::ALLOWED_ELEMENTS[$tag]);
            self::sanitizeChildren($node);
        }
    }

    /**
     * @param  array<int, string>  $allowedAttrs
     */
    private static function sanitizeAttributes(DOMElement $node, string $tag, array $allowedAttrs): void
    {
        $attrNames = [];
        foreach ($node->attributes as $attr) {
            $attrNames[] = $attr->name;
        }

        foreach ($attrNames as $name) {
            $lower = strtolower($name);
            if (! in_array($lower, $allowedAttrs, true)) {
                $node->removeAttribute($name);

                continue;
            }

            $value = trim($node->getAttribute($name));

            if (in_array($lower, ['href', 'src', 'cite'], true)) {
                $safe = self::sanitizeUrl($value, $lower === 'src');
                if ($safe === null) {
                    $node->removeAttribute($name);
                } else {
                    $node->setAttribute($name, $safe);
                }
            } elseif ($lower === 'target') {
                if ($value === '_blank') {
                    $node->setAttribute('target', '_blank');
                } else {
                    $node->removeAttribute($name);
                }
            } elseif ($lower === 'class' && $tag === 'code') {
                // Only allow safe highlight class tokens like "language-php"
                if (! preg_match('/^language-[a-z0-9_+-]+$/i', $value)) {
                    $node->removeAttribute($name);
                }
            } elseif (in_array($lower, ['width', 'height', 'colspan', 'rowspan', 'start'], true)) {
                if (! ctype_digit($value)) {
                    $node->removeAttribute($name);
                }
            }
        }

        if ($tag === 'a') {
            $href = $node->getAttribute('href');
            $existingRel = array_filter(preg_split('/\s+/', strtolower(trim($node->getAttribute('rel')))) ?: []);
            $relSet = array_flip($existingRel);

            if ($href !== '' && preg_match('#(?:^|/)go/[A-Za-z0-9_-]+#', (string) parse_url($href, PHP_URL_PATH))) {
                $relSet['sponsored'] = true;
                $relSet['nofollow'] = true;
            }

            if ($node->getAttribute('target') === '_blank') {
                $relSet['noopener'] = true;
                $relSet['noreferrer'] = true;
            }

            if (! empty($relSet)) {
                $node->setAttribute('rel', implode(' ', array_keys($relSet)));
            }
        }
    }

    private static function sanitizeUrl(string $url, bool $allowDataImage): ?string
    {
        if ($url === '') {
            return null;
        }

        // Remove ASCII control characters and leading/trailing whitespace that bypass naive checks.
        $normalized = preg_replace('/[\x00-\x20\x7F]+/', '', $url) ?? '';

        if ($normalized === '') {
            return null;
        }

        // Allow anchor links and relative paths (reject protocol-relative "//evil.com").
        if (str_starts_with($url, '#') || (str_starts_with($url, '/') && ! str_starts_with($normalized, '//'))) {
            return $url;
        }

        // Allow data:image/*;base64,... only on <img src>
        if ($allowDataImage && preg_match('/^data:image\/(?:png|jpeg|jpg|webp|gif);base64,[A-Za-z0-9+\/=]+$/i', $normalized)) {
            return $normalized;
        }

        // Relative paths without scheme
        if (! str_contains($normalized, ':')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($normalized, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
            if ($allowDataImage && ! in_array($scheme, ['http', 'https'], true)) {
                return null;
            }

            return $url;
        }

        return null;
    }
}
