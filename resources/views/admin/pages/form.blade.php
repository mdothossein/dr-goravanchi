@extends('admin.layout')
@section('title', $page->exists ? 'ویرایش صفحه: '.$page->title : 'صفحهٔ جدید')

@section('content')
<form method="post" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="stack">
  @csrf
  @if ($page->exists) @method('put') @endif

  <section class="card stack">
    <div class="grid g2">
      <label class="f">عنوان<input name="title" value="{{ old('title', $page->title) }}" required></label>
      <label class="f">نامک (بخش آخر نشانی، بدون /)<input name="slug" class="ltr" value="{{ old('slug', $page->slug) }}" required>
        <span class="hint">نامک صفحهٔ منتشرشده را عوض نکن؛ اگر عوض شود ریدایرکت ۳۰۱ خودکار ساخته می‌شود.</span></label>
      <label class="f">زبان
        <select name="locale">@foreach (config('site.locales') as $l => $c)<option value="{{ $l }}" @selected($page->locale === $l)>{{ $c['label'] }}</option>@endforeach</select></label>
      <label class="f">قالب
        <select name="template">@foreach (\App\Models\Page::TEMPLATES as $t)<option value="{{ $t }}" @selected($page->template === $t)>{{ $t }}</option>@endforeach</select></label>
      <label class="f">وضعیت
        <select name="status"><option value="draft" @selected($page->status === 'draft')>پیش‌نویس</option><option value="published" @selected($page->status === 'published')>منتشرشده</option></select></label>
      <label class="f">گروه ترجمه (برای وصل کردن نسخهٔ فارسی و انگلیسی)<input name="translation_group" class="ltr" value="{{ old('translation_group', $page->translation_group) }}"></label>
    </div>
  </section>

  <section class="card stack">
    <h2>سئو</h2>
    <label class="f">H1 (خالی = عنوان)<input name="h1" value="{{ old('h1', $page->h1) }}"></label>
    <label class="f">عنوان سئو (خالی = «عنوان – نام سایت»)<input name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"></label>
    <label class="f">توضیحات متا<textarea name="meta_description" rows="3">{{ old('meta_description', $page->meta_description) }}</textarea></label>
  </section>

  <section class="card stack">
    <h2>محتوا</h2>
    <label class="f">زیرعنوان<textarea name="excerpt" rows="2">{{ old('excerpt', $page->excerpt) }}</textarea></label>
    <label class="f">عکس اصلی (نشانی)<input name="image_url" class="ltr" value="{{ old('image_url', $page->image_url) }}"></label>
    <label class="f">متن (HTML)
      <textarea name="body" class="code" rows="18">{{ old('body', $page->body) }}</textarea>
      <span class="hint">اگر برای این صفحه در صفحه‌ساز سکشن بسازی، سکشن‌ها جای این متن نمایش داده می‌شوند.</span></label>
  </section>

  <div class="row" style="position:sticky;bottom:0;background:var(--bg);padding:12px 0;z-index:5">
    <button class="btn primary">ذخیره</button>
    @if ($page->exists)
      <a class="btn" href="{{ route('admin.sections.index', ['area' => 'page:'.$page->id]) }}">صفحه‌ساز این صفحه</a>
      <a class="btn" href="{{ $page->url() }}" target="_blank" rel="noopener">مشاهده</a>
    @endif
    <a class="btn" href="{{ route('admin.pages.index', ['locale' => $page->locale]) }}">بازگشت</a>
  </div>
</form>

@if ($page->exists)
  <form method="post" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="صفحه حذف شود؟ اگر منتشرشده باشد، نشانی‌اش 410 می‌دهد." style="margin-top:12px">
    @csrf @method('delete')<button class="btn sm danger">حذف صفحه</button>
  </form>
@endif
@endsection
