@extends('admin.layout')
@section('title', ($section->exists ? 'ویرایش' : 'افزودن').' سکشن: '.$schema['label'])

@section('content')
<p class="muted small" style="margin-top:0">{{ $areaLabel }}</p>
<form method="post" action="{{ $section->exists ? route('admin.sections.update', $section) : route('admin.sections.store') }}" class="stack">
  @csrf
  @if ($section->exists)
    @method('put')
  @else
    <input type="hidden" name="type" value="{{ $section->type }}">
    <input type="hidden" name="area" value="{{ $section->area }}">
  @endif

  <section class="card stack">
    @foreach ($schema['fields'] as $key => $field)
      @include('admin.sections.field', [
          'key' => $key,
          'field' => $field,
          'value' => $section->data[$key] ?? ($field['default'] ?? null),
          'name' => "data[{$key}]",
          'inRow' => false,
      ])
    @endforeach
  </section>

  <section class="card stack">
    <label class="f">یادداشت داخلی (فقط در لیست سکشن‌ها دیده می‌شود)
      <input type="text" name="admin_title" value="{{ $section->title }}">
    </label>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($section->is_active)> نمایش در سایت</label>
  </section>

  <div class="row" style="position:sticky;bottom:0;background:var(--bg);padding:12px 0;z-index:5">
    <button class="btn primary">ذخیره</button>
    <a class="btn" href="{{ route('admin.sections.index', ['area' => $section->area]) }}">بازگشت</a>
  </div>
</form>
@endsection
