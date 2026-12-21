@extends('admin.layout')
@section('title', 'پیشخوان')

@section('content')
<div class="stats">
  <a class="card" href="{{ route('admin.sections.index') }}"><span class="muted small">عکس و ویدیوی موقت در صفحه‌ساز</span><b>{{ $placeholders }}</b><span class="small">باید با عکس‌های کلینیک عوض شوند</span></a>
  <a class="card" href="{{ route('admin.pages.index') }}"><span class="muted small">صفحه‌ها</span><b>{{ $pages }}</b><span class="small">{{ $publishedPages }} منتشرشده</span></a>
  <a class="card" href="{{ route('admin.articles.index') }}"><span class="muted small">مقاله‌ها</span><b>{{ $articles }}</b><span class="small">{{ $drafts }} پیش‌نویس</span></a>
</div>

<section class="card stack" style="margin-top:16px">
  <h2>از کجا شروع کنم؟</h2>
  <ol class="stack" style="margin:0;padding-inline-start:20px;gap:6px">
    <li><a href="{{ route('admin.sections.index', ['area' => 'home:en']) }}">صفحه‌ساز صفحهٔ اصلی انگلیسی</a>: «ساخت چیدمان پیش‌فرض» را بزن، بعد هر سکشن را ویرایش کن و عکس‌های موقت را عوض کن.</li>
    <li>همین کار برای <a href="{{ route('admin.sections.index', ['area' => 'home:fa']) }}">صفحهٔ اصلی فارسی</a>، <a href="{{ route('admin.sections.index', ['area' => 'banner:en']) }}">بنر صفحه‌های داخلی</a> و <a href="{{ route('admin.sections.index', ['area' => 'after:en']) }}">بخش بعد از محتوا</a>.</li>
    <li>عکس‌ها و ویدیوهای کلینیک را در <a href="{{ route('admin.media.index') }}">رسانه</a> آپلود کن و در فرم هر سکشن با «انتخاب از رسانه» بگذار.</li>
  </ol>
</section>
@endsection
