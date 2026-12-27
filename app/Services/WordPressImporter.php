<?php

namespace App\Services;

use App\Models\Page;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Copies the published WordPress pages of one language into this site, over
 * the public REST API (WordPress is only read, never changed).
 *
 * Addresses, titles, meta descriptions, dates and translation links stay the
 * same. Pages that already exist here are left alone, so running it again
 * never overwrites an edit made in the panel. The home page is not copied:
 * it is built from sections.
 */
class WordPressImporter
{
    /** the clinic's old domain; its contact page no longer belongs to this site */
    private const OLD_CONTACT = '#^https?://(www\.)?drgoravanchi\.com/contact-us/?$#i';

    private const TEMPLATES = ['about-us' => 'about', 'faq' => 'faq', 'privacy-policy' => 'page'];

    /** @return array{created: list<string>, skipped: list<string>} */
    public function pages(string $locale): array
    {
        $source = rtrim((string) config('site.wordpress_url'), '/');
        $created = $skipped = [];

        foreach ($this->fetch($source, $locale) as $wp) {
            $path = trim((string) parse_url($wp['link'], PHP_URL_PATH), '/');
            $prefix = (string) config("site.locales.$locale.prefix");
            $slug = rawurldecode($prefix === '' ? $path : Str::after($path, $prefix.'/'));

            // the home page, and child pages this site has no address for
            if (($wp['lang'] ?? null) !== $locale || $path === $prefix || $slug === 'home' || $slug === '' || str_contains($slug, '/')) {
                continue;
            }

            if (Page::query()->where('locale', $locale)->where('slug', $slug)->exists()) {
                $skipped[] = $slug;

                continue;
            }

            $html = (string) $wp['content']['rendered'];
            $title = $this->text($wp['title']['rendered']);
            $faq = $slug === 'faq' ? $this->questions($html) : [];

            $page = new Page([
                'locale' => $locale,
                'slug' => $slug,
                'template' => self::TEMPLATES[$slug] ?? 'procedure',
                'title' => $title,
                // WordPress prints the excerpt as the meta description
                'meta_description' => Str::limit($this->text($wp['excerpt']['rendered'] ?? ''), 317) ?: null,
                'body' => $this->clean($html, $source),
                'data' => $faq === [] ? null : ['faq' => $faq],
                'status' => Page::STATUS_PUBLISHED,
                // the same for both languages, so a Persian import links up by itself
                'translation_group' => 'wp-'.min([$wp['id'], ...array_values($wp['translations'] ?? [])]),
                'wp_id' => $wp['id'],
                'published_at' => Carbon::parse($wp['date_gmt'], 'UTC'),
            ]);
            $page->created_at = Carbon::parse($wp['date_gmt'], 'UTC');
            $page->updated_at = Carbon::parse($wp['modified_gmt'], 'UTC');
            $page->timestamps = false;
            $page->save();

            $created[] = $slug;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    /** @return list<array<string, mixed>> */
    private function fetch(string $source, string $locale): array
    {
        $all = [];
        $n = 1;

        do {
            [$pages, $total] = $this->request($source.'/wp-json/wp/v2/pages?'.http_build_query([
                'lang' => $locale, 'per_page' => 50, 'page' => $n, 'orderby' => 'id', 'order' => 'asc',
            ]));
            $all = [...$all, ...$pages];
        } while ($n++ < $total);

        return $all;
    }

    /**
     * Plain cURL, not Laravel's Http client: the host has the "psr" PHP
     * extension, whose interfaces clash with Guzzle and end in a fatal error.
     *
     * @return array{0: list<array<string, mixed>>, 1: int} the pages and how many result pages there are
     */
    protected function request(string $url): array
    {
        $total = 1;
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 40,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_HEADERFUNCTION => function ($curl, string $line) use (&$total): int {
                if (stripos($line, 'X-WP-TotalPages:') === 0) {
                    $total = (int) trim(substr($line, 16));
                }

                return strlen($line);
            },
        ]);
        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $pages = is_string($body) ? json_decode($body, true) : null;

        if ($status !== 200 || ! is_array($pages)) {
            throw new RuntimeException("WordPress answered $status ".curl_error($curl));
        }

        return [$pages, $total];
    }

    /** Text and pictures only: no scripts, styles, editor classes, empty paragraphs or page builder wrappers. */
    private function clean(string $html, string $source): string
    {
        [$doc, $xpath] = $this->parse($html);
        $host = (string) parse_url($source, PHP_URL_HOST);

        // the template prints its own <h1>
        foreach ($this->all($xpath, '//script|//style|//comment()|//h1|//*[@aria-hidden="true"]') as $node) {
            $node->parentNode->removeChild($node);
        }

        foreach ($this->all($xpath, '//body//div|//body//section|//body//span|//h2//strong|//h3//strong|//h4//strong') as $el) {
            while ($el->firstChild) {
                $el->parentNode->insertBefore($el->firstChild, $el);
            }
            $el->parentNode->removeChild($el);
        }

        foreach ($this->all($xpath, '//body//*') as $el) {
            $keep = match ($el->nodeName) {
                'img' => ['src', 'alt', 'width', 'height'],
                'a' => ['href'],
                default => [],
            };
            foreach (iterator_to_array($el->attributes) as $attr) {
                if (! in_array($attr->nodeName, $keep, true)) {
                    $el->removeAttribute($attr->nodeName);
                }
            }

            if ($el->nodeName === 'img') {
                $el->setAttribute('loading', 'lazy');
                $el->setAttribute('alt', trim((string) preg_replace('/\s+/u', ' ', $el->getAttribute('alt'))));
            } elseif ($el->nodeName === 'details') {
                $el->setAttribute('class', 'faq__item');
            } elseif ($el->nodeName === 'a') {
                $href = $el->getAttribute('href');
                if (preg_match(self::OLD_CONTACT, $href)) {
                    $el->setAttribute('href', '#book');
                } elseif (parse_url($href, PHP_URL_HOST) === $host && ! str_contains($href, '/wp-content/')) {
                    $el->setAttribute('href', (string) preg_replace('#^https?://[^/]+#', '', $href) ?: '/');
                }
            }
        }

        foreach ($this->all($xpath, '//p|//h2|//h3|//h4|//li|//figure') as $el) {
            if (preg_replace('/[\s\x{00A0}]+/u', '', $el->textContent) === '' && $xpath->query('.//img', $el)->length === 0) {
                $el->parentNode->removeChild($el);
            }
        }

        $out = '';
        foreach ($doc->getElementsByTagName('body')->item(0)?->childNodes ?? [] as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim((string) preg_replace('/\n\s*\n+/', "\n", $out));
    }

    /** @return list<array{q: string, a: string}> the FAQ page's questions, for structured data */
    private function questions(string $html): array
    {
        [, $xpath] = $this->parse($html);
        $out = [];

        foreach ($this->all($xpath, '//details') as $item) {
            $q = $xpath->query('./summary', $item)->item(0);
            if (! $q) {
                continue;
            }
            $question = $this->text($q->textContent);
            $item->removeChild($q);
            $out[] = ['q' => $question, 'a' => $this->text($item->textContent)];
        }

        return $out;
    }

    /** @return array{0: DOMDocument, 1: DOMXPath} */
    private function parse(string $html): array
    {
        $doc = new DOMDocument;
        $prev = libxml_use_internal_errors(true);
        // plain ASCII in, UTF-8 out: no charset tag, which cPanel's file API rewrites when it saves this file
        $ascii = mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8');
        $doc->loadHTML('<!DOCTYPE html><html><body>'.$ascii.'</body></html>', LIBXML_NONET);
        $doc->encoding = 'UTF-8';
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        return [$doc, new DOMXPath($doc)];
    }

    /** @return list<DOMElement> a fixed list, safe to change the document while looping */
    private function all(DOMXPath $xpath, string $query): array
    {
        return iterator_to_array($xpath->query($query), false);
    }

    private function text(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    }
}
