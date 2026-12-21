@extends('admin.layout')
@section('title', 'رسانه')

@section('content')
<form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="card" style="margin-bottom:16px">
  @csrf
  <input type="file" name="files[]" accept="image/*,.svg,video/mp4" multiple hidden>
  <div class="drop" role="button" tabindex="0">
    <b>عکس‌ها و ویدیوها را اینجا بکش و رها کن</b> یا کلیک کن<br>
    <span class="small">jpg، png، webp، gif، svg، mp4 — هر فایل تا ۵۰ مگابایت</span>
  </div>
</form>

<section class="card">
  @if ($items->isEmpty())
    <p class="muted">هنوز فایلی آپلود نشده.</p>
  @else
    <div class="media-grid">
      @foreach ($items as $m)
        <div class="media-item" title="{{ $m->original_name }}">
          @if (str_starts_with($m->mime, 'video/'))<video src="{{ $m->url() }}" muted preload="metadata"></video>@else<img src="{{ $m->url('thumb') }}" alt="{{ $m->alt ?? '' }}" loading="lazy">@endif
          <form method="post" action="{{ route('admin.media.destroy', $m) }}" data-confirm="این فایل حذف شود؟ اگر جایی استفاده شده باشد، آنجا خالی می‌شود.">
            @csrf @method('delete')
            <button class="btn sm danger" aria-label="حذف {{ $m->original_name }}">✕</button>
          </form>
        </div>
      @endforeach
    </div>
    <div style="margin-top:16px">{{ $items->links('pagination::simple-default') }}</div>
  @endif
</section>
@endsection
