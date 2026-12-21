@extends('admin.layout')
@section('title', $article->exists ? 'ویرایش مقاله: '.$article->title : 'مقالهٔ جدید')

@section('content')
<form method="post" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="stack">
  @csrf
  @if ($article->exists) @method('put') @endif

  <section class="card stack">
    <div class="grid g2">
      <label class="f">عنوان<input name="title" value="{{ old('title', $article->title) }}" required></label>
      <label class="f">نامک (بخش آخر نشانی، بدون /)<input name="slug" class="ltr" value="{{ old('slug', $article->slug) }}" required>
        <span class="hint">نامک مقالهٔ منتشرشده را عوض نکن؛ اگر عوض شود ریدایرکت ۳۰۱ خودکار ساخته می‌شود.</span></label>
      <label class="f">زبان
        <select name="locale">@foreach (config('site.locales') as $l => $c)<option value="{{ $l }}" @selected($article->locale === $l)>{{ $c['label'] }}</option>@endforeach</select></label>
      <label class="f">صفحهٔ خدمت مرتبط
        <select name="page_id"><option value="">—</option>@foreach (\App\Models\Page::query()->locale($article->locale ?? 'fa')->orderBy('title')->get(['id', 'title']) as $p)<option value="{{ $p->id }}" @selected($article->page_id === $p->id)>{{ $p->title }}</option>@endforeach</select></label>
      <label class="f">وضعیت
        <select name="status"><option value="draft" @selected($article->status === 'draft')>پیش‌نویس</option><option value="published" @selected($article->status === 'published')>منتشرشده</option></select></label>
      <label class="f">گروه ترجمه (برای وصل کردن نسخهٔ فارسی و انگلیسی)<input name="translation_group" class="ltr" value="{{ old('translation_group', $article->translation_group) }}"></label>
    </div>
  </section>

  <section class="card stack">
    <h2>سئو</h2>
    <label class="f">عنوان سئو (خالی = «عنوان – نام سایت»)<input name="meta_title" value="{{ old('meta_title', $article->meta_title) }}"></label>
    <label class="f">توضیحات متا<textarea name="meta_description" rows="3">{{ old('meta_description', $article->meta_description) }}</textarea></label>
  </section>

  <section class="card stack">
    <h2>محتوا</h2>
    <label class="f">زیرعنوان<textarea name="excerpt" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea></label>
    <label class="f">عکس اصلی (نشانی)<input name="image_url" class="ltr" value="{{ old('image_url', $article->image_url) }}"></label>
    <label class="f">متن (HTML)
      <textarea name="body" class="code" rows="18">{{ old('body', $article->body) }}</textarea>
</label>
  </section>

  <div class="row" style="position:sticky;bottom:0;background:var(--bg);padding:12px 0;z-index:5">
    <button class="btn primary">ذخیره</button>
    @if ($article->exists)
      <a class="btn" href="{{ $article->url() }}" target="_blank" rel="noopener">مشاهده</a>
    @endif
    <a class="btn" href="{{ route('admin.articles.index', ['locale' => $article->locale]) }}">بازگشت</a>
  </div>
</form>

@if ($article->exists)
  <form method="post" action="{{ route('admin.articles.destroy', $article) }}" data-confirm="مقاله حذف شود؟ اگر منتشرشده باشد، نشانی‌اش 410 می‌دهد." style="margin-top:12px">
    @csrf @method('delete')<button class="btn sm danger">حذف مقاله</button>
  </form>
@endif
@endsection
