@extends('admin.layout')
@section('title', 'صفحه‌ها')

@section('content')
<nav class="area-tabs">
  <a href="{{ route('admin.pages.index', ['locale' => 'en']) }}" class="{{ $locale === 'en' ? 'on' : '' }}">انگلیسی</a>
  <a href="{{ route('admin.pages.index', ['locale' => 'fa']) }}" class="{{ $locale === 'fa' ? 'on' : '' }}">فارسی</a>
  <a class="btn sm primary" href="{{ route('admin.pages.create', ['locale' => $locale]) }}">+ صفحهٔ جدید</a>
</nav>

<section class="card">
  @if ($pages->isEmpty())
    <p class="muted">هنوز صفحه‌ای نیست. صفحه‌های وردپرس با ابزار انتقال محتوا (مرحلهٔ بعد) اینجا می‌آیند.</p>
  @else
    <div class="tbl-wrap"><table>
      <thead><tr><th>عنوان</th><th>نشانی</th><th>قالب</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      @foreach ($pages as $p)
        <tr>
          <td style="white-space:normal"><b>{{ $p->title }}</b></td>
          <td class="ltr small"><a href="{{ $p->url() }}" target="_blank" rel="noopener">{{ rawurldecode(parse_url($p->url(), PHP_URL_PATH)) }}</a></td>
          <td>{{ $p->template }}</td>
          <td><span class="badge {{ $p->isPublished() ? 'ok' : '' }}">{{ $p->isPublished() ? 'منتشرشده' : 'پیش‌نویس' }}</span></td>
          <td class="row" style="flex-wrap:nowrap;gap:4px">
            <a class="btn sm" href="{{ route('admin.pages.edit', $p) }}">ویرایش</a>
            <a class="btn sm" href="{{ route('admin.sections.index', ['area' => 'page:'.$p->id]) }}">صفحه‌ساز</a>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  @endif
</section>
@endsection
