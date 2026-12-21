@extends('admin.layout')
@section('title', 'مقاله‌ها')

@section('content')
<nav class="area-tabs">
  <a href="{{ route('admin.articles.index', ['locale' => 'en']) }}" class="{{ $locale === 'en' ? 'on' : '' }}">انگلیسی</a>
  <a href="{{ route('admin.articles.index', ['locale' => 'fa']) }}" class="{{ $locale === 'fa' ? 'on' : '' }}">فارسی</a>
  <a class="btn sm primary" href="{{ route('admin.articles.create', ['locale' => $locale]) }}">+ مقالهٔ جدید</a>
</nav>

<section class="card">
  @if ($articles->isEmpty())
    <p class="muted">هنوز مقاله‌ای نیست. مقاله‌های وردپرس با ابزار انتقال محتوا (مرحلهٔ بعد) اینجا می‌آیند.</p>
  @else
    <div class="tbl-wrap"><table>
      <thead><tr><th>عنوان</th><th>نشانی</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      @foreach ($articles as $p)
        <tr>
          <td style="white-space:normal"><b>{{ $p->title }}</b></td>
          <td class="ltr small"><a href="{{ $p->url() }}" target="_blank" rel="noopener">{{ rawurldecode(parse_url($p->url(), PHP_URL_PATH)) }}</a></td>
          <td><span class="badge {{ $p->isPublished() ? 'ok' : '' }}">{{ $p->isPublished() ? 'منتشرشده' : 'پیش‌نویس' }}</span></td>
          <td class="row" style="flex-wrap:nowrap;gap:4px">
            <a class="btn sm" href="{{ route('admin.articles.edit', $p) }}">ویرایش</a>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  @endif
</section>
@endsection
