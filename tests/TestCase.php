<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Uri;

abstract class TestCase extends BaseTestCase
{
    /**
     * Laravel's test client trims the trailing slash from every URL, but on
     * this site "/rhinoplasty/" and "/rhinoplasty" are different requests
     * (the second one is a 301). Send the URL exactly as the test wrote it.
     */
    protected function prepareUrlForRequest($uri)
    {
        $raw = $uri instanceof Uri ? $uri->value() : (string) $uri;
        [$path, $query] = array_pad(explode('?', $raw, 2), 2, null);

        $url = parent::prepareUrlForRequest($path);

        if ($path !== '' && $path !== '/' && str_ends_with($path, '/')) {
            $url .= '/';
        }

        return $url.($query !== null ? '?'.$query : '');
    }
}
