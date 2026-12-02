<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class HtmlSanitizer
{
    /**
     * Tags permitted inside user/editor-authored rich text.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'blockquote',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'hr', 'span', 'div',
    ];

    /**
     * Attributes permitted per tag.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title'],
    ];

    /**
     * Strip dangerous elements, event handlers, and unsafe URI schemes from HTML.
     */
    public static function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        if (! class_exists(DOMDocument::class)) {
            return nl2br(e(strip_tags($html)));
        }

        $previousState = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="__sanitizer_root__">' . $html . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('__sanitizer_root__');
        if (! $root) {
            return e(strip_tags($html));
        }

        self::cleanNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Validate and normalize an external profile URL (e.g. Facebook link).
     */
    public static function sanitizeUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $trimmed)) {
            if (preg_match('#^(?:www\.)?[a-z0-9.-]+\.[a-z]{2,}(?:/.*)?$#i', $trimmed)) {
                $trimmed = 'https://' . $trimmed;
            } else {
                return null;
            }
        }

        $parts = parse_url($trimmed);
        if ($parts === false || empty($parts['scheme']) || ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return null;
        }

        return filter_var($trimmed, FILTER_VALIDATE_URL) ?: null;
    }

    private static function cleanNode(DOMNode $node): void
    {
        // Iterate backwards because childNodes is live when removing/unwrapping elements.
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math'], true)) {
                $node->removeChild($child);
                continue;
            }

            self::cleanNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $allowedAttrs = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
            $toRemove = [];
            foreach ($child->attributes as $attr) {
                $attrName = strtolower($attr->nodeName);
                if (! in_array($attrName, $allowedAttrs, true)) {
                    $toRemove[] = $attr->nodeName;
                    continue;
                }

                if (in_array($attrName, ['href', 'src'], true) && ! self::isSafeUri($attr->nodeValue, $attrName === 'src')) {
                    $toRemove[] = $attr->nodeName;
                }
            }

            foreach ($toRemove as $attrName) {
                $child->removeAttribute($attrName);
            }

            if ($tag === 'a' && $child->hasAttribute('href')) {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    private static function isSafeUri(string $uri, bool $allowRelative): bool
    {
        $trimmed = trim($uri);
        if ($trimmed === '') {
            return false;
        }

        if ($allowRelative && str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return true;
        }

        $scheme = parse_url($trimmed, PHP_URL_SCHEME);
        if ($scheme === null || $scheme === false) {
            return $allowRelative && ! preg_match('/^\s*(javascript|vbscript|data):/i', $trimmed);
        }

        return in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true);
    }
}
