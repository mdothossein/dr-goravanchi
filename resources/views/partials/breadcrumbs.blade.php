@php($crumbs = seo()->getBreadcrumbs())
@if (count($crumbs) > 1)
<nav class="breadcrumbs wrap" aria-label="breadcrumb">
    <ol>
        @foreach ($crumbs as [$label, $url])
            <li>@if ($url && ! $loop->last)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
        @endforeach
    </ol>
</nav>
@endif
