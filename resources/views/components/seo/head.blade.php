@php($seo = seo())
<title>{{ $seo->getTitle() }}</title>
<meta name="description" content="{{ $seo->getDescription() }}">
<meta name="robots" content="{{ $seo->getRobots() }}">
<link rel="canonical" href="{{ $seo->getCanonical() }}">
@foreach ($seo->getAlternates() as $hreflang => $href)
<link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
@endforeach

<meta property="og:locale" content="{{ $seo->getOgLocale() }}">
<meta property="og:site_name" content="{{ config('site.locales.'.app()->getLocale().'.site_name') }}">
<meta property="og:type" content="{{ $seo->getType() }}">
<meta property="og:title" content="{{ $seo->getTitle() }}">
<meta property="og:description" content="{{ $seo->getDescription() }}">
<meta property="og:url" content="{{ $seo->getCanonical() }}">
<meta property="og:image" content="{{ $seo->getImage() }}">
<meta name="twitter:card" content="summary_large_image">
@foreach ($seo->getExtraMeta() as $name => $content)
@if (preg_match('/^(og|article|profile):/', $name))
<meta property="{{ $name }}" content="{{ $content }}">
@else
<meta name="{{ $name }}" content="{{ $content }}">
@endif
@endforeach
@foreach ($seo->getSchemas() as $schema)
<script type="application/ld+json" nonce="{{ csp_nonce() }}">{!! \App\Support\Seo\Schema::toJson($schema) !!}</script>
@endforeach
