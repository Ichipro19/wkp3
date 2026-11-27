<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HolidayRichText
{
    public static function render(?string $comment): string
    {
        if ($comment === null || $comment === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8"><html><body>'.$comment.'</body></html>', LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        $body = $document->getElementsByTagName('body')->item(0);

        return $body ? self::children($body) : '';
    }

    private static function children(DOMNode $node): string
    {
        $output = '';
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = htmlspecialchars($child->nodeValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $output .= preg_replace('/\r\n|\r|\n/', '<br>', $text);
            } elseif ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style'], true)) {
                    continue;
                }
                $content = self::children($child);
                if ($tag === 'span') {
                    $style = self::spanStyle($child);
                    $output .= $style === '' ? $content : '<span style="'.$style.'">'.$content.'</span>';
                } elseif (in_array($tag, ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'div'], true)) {
                    $output .= $tag === 'br' ? '<br>' : '<'.$tag.'>'.$content.'</'.$tag.'>';
                } else {
                    $output .= $content;
                }
            }
        }

        return $output;
    }

    private static function spanStyle(DOMElement $element): string
    {
        $colors = [];
        foreach (explode(';', $element->getAttribute('style')) as $declaration) {
            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $property = strtolower(trim($parts[0]));
            $value = trim($parts[1]);
            if (in_array($property, ['color', 'background-color'], true) && self::isColor($value)) {
                $colors[$property] = $property.': '.$value;
            }
        }

        return implode('; ', $colors);
    }

    private static function isColor(string $value): bool
    {
        $component = '(?:25[0-5]|2[0-4][0-9]|1[0-9]{2}|[1-9]?[0-9])';

        return (bool) preg_match('/\A(?:#[0-9a-f]{3}|#[0-9a-f]{6}|rgb\(\s*'.$component.'\s*,\s*'.$component.'\s*,\s*'.$component.'\s*\))\z/iD', $value);
    }
}