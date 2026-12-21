{{-- Renders the sections of a builder area. $area: e.g. "home:en". --}}
@php
    $arrow = app()->getLocale() === 'en' ? '→' : '←';
    $sections = \App\Models\Section::forArea($area);
@endphp
@foreach ($sections as $s)
    @if (view()->exists('sections.'.$s->type))
        @include('sections.'.$s->type, ['s' => $s, 'arrow' => $arrow, 'first' => $loop->first && ($h1 ?? false)])
    @endif
@endforeach
