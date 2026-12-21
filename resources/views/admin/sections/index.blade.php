@extends('admin.layout')
@section('title', 'صفحه‌ساز: '.$areaLabel)

@section('content')
<nav class="area-tabs" aria-label="بخش‌ها">
  @foreach (\App\Models\Section::AREAS as $key => $label)
    <a href="{{ route('admin.sections.index', ['area' => $key]) }}" class="{{ $area === $key ? 'on' : '' }}">{{ $label }}</a>
  @endforeach
  @if (str_starts_with($area, 'page:'))<a class="on" href="#">{{ $areaLabel }}</a>@endif
</nav>

<div class="card row" style="margin-bottom:16px;justify-content:space-between">
  <p class="muted" style="margin:0">سکشن‌ها به همین ترتیب در صفحه نمایش داده می‌شوند. با ↑↓ جابه‌جا کن. <span class="badge temp">موقت</span> یعنی عکس یا ویدیوی نمونه دارد که باید عوض شود.</p>
  <a class="btn" href="{{ $previewUrl }}" target="_blank" rel="noopener">مشاهده</a>
</div>

@if ($sections->isEmpty())
  <section class="card stack" style="align-items:center;text-align:center;padding:32px">
    <h2>این بخش هنوز ساخته نشده</h2>
    @if ($hasDefaults)
      <p class="muted" style="margin:0">سایت فعلاً چیدمان پیش‌فرض را نشان می‌دهد. با یک کلیک همان چیدمان اینجا ذخیره می‌شود و هر متن و عکسش قابل ویرایش می‌شود.</p>
      <form method="post" action="{{ route('admin.sections.seed') }}">@csrf<input type="hidden" name="area" value="{{ $area }}"><button class="btn primary">ساخت چیدمان پیش‌فرض</button></form>
    @else
      <p class="muted" style="margin:0">از پایین صفحه سکشن اضافه کن. تا وقتی سکشنی نباشد، صفحه متن معمولی خودش را نشان می‌دهد.</p>
    @endif
  </section>
@else
  <section class="card">
    <div class="tbl-wrap"><table>
      <thead><tr><th>#</th><th>سکشن</th><th>وضعیت</th><th></th></tr></thead>
      <tbody>
      @foreach ($sections as $i => $s)
        <tr style="{{ $s->is_active ? '' : 'opacity:.55' }}">
          <td>{{ $i + 1 }}</td>
          <td style="white-space:normal">
            <b>{{ $s->label() }}</b>
            @if ($n = $s->placeholderCount())<span class="badge temp">{{ $n }} موقت</span>@endif
            @php($sub = $s->title ?: ($s->data['title'] ?? $s->data['title_1'] ?? $s->data['name'] ?? null))
            @if ($sub)<div class="small muted">{{ $sub }}</div>@endif
          </td>
          <td>
            <form method="post" action="{{ route('admin.sections.toggle', $s) }}">@csrf
              <button class="badge {{ $s->is_active ? 'ok' : '' }}" style="border:0;cursor:pointer;font:inherit">{{ $s->is_active ? 'نمایش' : 'مخفی' }}</button>
            </form>
          </td>
          <td class="row" style="flex-wrap:nowrap;gap:4px">
            <form method="post" action="{{ route('admin.sections.move', $s) }}">@csrf<input type="hidden" name="dir" value="up"><button class="btn sm" aria-label="بالا" @disabled($loop->first)>↑</button></form>
            <form method="post" action="{{ route('admin.sections.move', $s) }}">@csrf<input type="hidden" name="dir" value="down"><button class="btn sm" aria-label="پایین" @disabled($loop->last)>↓</button></form>
            <a class="btn sm" href="{{ route('admin.sections.edit', $s) }}">ویرایش</a>
            <form method="post" action="{{ route('admin.sections.destroy', $s) }}" data-confirm="سکشن «{{ $s->label() }}» حذف شود؟">@csrf @method('delete')<button class="btn sm danger" aria-label="حذف">✕</button></form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </section>
@endif

<section class="card" style="margin-top:16px">
  <h2 style="margin-bottom:12px">افزودن سکشن</h2>
  <div class="row" style="gap:8px">
    @foreach ($schema as $type => $def)
      <a class="btn sm" href="{{ route('admin.sections.create', ['type' => $type, 'area' => $area]) }}">+ {{ $def['label'] }}</a>
    @endforeach
  </div>
</section>
@endsection
