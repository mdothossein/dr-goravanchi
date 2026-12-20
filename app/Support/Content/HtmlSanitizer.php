<?php

namespace App\Support\Content;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as Sanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Cleans page and article bodies when they are saved, so views can print
 * them with {!! !!}. Keeps headings, lists, tables, links, images and figures;
 * drops scripts, styles, event handlers and inline style attributes.
 */
final class HtmlSanitizer
{
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->allowElement('figure')
            ->allowElement('figcaption')
            ->allowElement('details')
            ->allowElement('summary')
            ->allowAttribute('class', '*')
            ->allowAttribute('id', ['h2', 'h3', 'h4'])
            ->allowAttribute('loading', 'img')
            ->allowAttribute('width', 'img')
            ->allowAttribute('height', 'img')
            ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
            ->allowMediaSchemes(['https', 'http'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->withMaxInputLength(2_000_000);

        return (new Sanitizer($config))->sanitize($html);
    }
}
