<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'پیشخوان') — پنل سایت دکتر گوراوانچی</title>
<link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ @filemtime(public_path('assets/admin/admin.css')) }}">
</head>
<body>
@php
    $nav = [
        ['سایت', null],
        ['پیشخوان', 'admin.dashboard', 'M3 12l9-8 9 8M5 10v10h14V10'],
        ['صفحه‌ساز', 'admin.sections.index', 'M4 4h16v6H4zM4 14h7v6H4zM15 14h5v6h-5z'],
        ['صفحه‌ها', 'admin.pages.index', 'M6 3h9l3 3v15H6zM9 9h6M9 13h6M9 17h4'],
        ['مقاله‌ها', 'admin.articles.index', 'M4 5h16M4 10h16M4 15h10M4 20h7'],
        ['رسانه', 'admin.media.index', 'M4 5h16v14H4zM4 15l5-5 4 4 3-3 4 4M15 9h.01'],
        ['سیستم', null],
        ['ابزار سیستم', 'admin.system', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 01-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 010-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 014 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 010 4h-.1a1.7 1.7 0 00-1.5 1z'],
    ];
@endphp
<div class="shell">
  <aside class="side" aria-label="منوی مدیریت">
    <div class="brand">گوراوانچی<span>.</span></div>
    @foreach ($nav as $item)
      @if (! $item[1])
        <div class="group">{{ $item[0] }}</div>
      @else
        <a href="{{ route($item[1]) }}" class="{{ request()->routeIs(str_replace('.index', '.*', $item[1])) ? 'on' : '' }}">
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item[2] }}"/></svg>
          {{ $item[0] }}
        </a>
      @endif
    @endforeach
  </aside>
  <div class="side-bg" aria-hidden="true"></div>

  <div class="main">
    <header class="top">
      <div class="row">
        <button type="button" class="btn icon menu-btn" aria-label="باز کردن منو">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <h1>@yield('title', 'پیشخوان')</h1>
      </div>
      <div class="row">
        <a class="btn sm" href="{{ site_url('', 'en') }}" target="_blank" rel="noopener">سایت انگلیسی</a>
        <a class="btn sm" href="{{ site_url('', 'fa') }}" target="_blank" rel="noopener">سایت فارسی</a>
        <span class="who">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn sm">خروج</button></form>
      </div>
    </header>

    <main class="content">
      @if (session('status'))
        <div class="alert ok" role="status">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert err" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif
      @yield('content')
    </main>
  </div>
</div>

@include('admin.partials.media-modal')
<script src="{{ asset('assets/admin/admin.js') }}?v={{ @filemtime(public_path('assets/admin/admin.js')) }}" defer></script>
</body>
</html>
