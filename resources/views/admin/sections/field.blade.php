{{--
  One field of a section form (from Charminja).
  $inRow = true: inside a repeater row; uses data-name so the JS numbers it.
  media / video fields hold a URL: pick from the media library, or paste any address.
--}}
@php
    $attr = $inRow ? 'data-name="'.e($key).'"' : 'name="'.e($name).'"';
    $type = $field['type'];
@endphp

@if ($type === 'repeater')
  <div class="stack" data-repeater="{{ $name }}" style="gap:10px">
    <span style="font-weight:700">{{ $field['label'] }}</span>
    <div class="stack" data-rows style="gap:10px">
      @foreach ((array) $value as $row)
        <div class="rep-row block" style="border:1px solid var(--line);border-radius:12px;padding:12px;background:#FDFBF8">
          <div class="grid g2">
            @foreach ($field['fields'] as $k => $f)
              @include('admin.sections.field', ['key' => $k, 'field' => $f, 'value' => $row[$k] ?? null, 'name' => '', 'inRow' => true])
            @endforeach
          </div>
          <div class="row" style="justify-content:flex-end;gap:4px">
            <button type="button" class="btn sm" data-up aria-label="بالا">↑</button>
            <button type="button" class="btn sm" data-down aria-label="پایین">↓</button>
            <button type="button" class="btn sm danger" data-del>حذف</button>
          </div>
        </div>
      @endforeach
    </div>
    <template>
      <div class="rep-row block" style="border:1px solid var(--line);border-radius:12px;padding:12px;background:#FDFBF8">
        <div class="grid g2">
          @foreach ($field['fields'] as $k => $f)
            @include('admin.sections.field', ['key' => $k, 'field' => $f, 'value' => $f['default'] ?? null, 'name' => '', 'inRow' => true])
          @endforeach
        </div>
        <div class="row" style="justify-content:flex-end;gap:4px">
          <button type="button" class="btn sm" data-up aria-label="بالا">↑</button>
          <button type="button" class="btn sm" data-down aria-label="پایین">↓</button>
          <button type="button" class="btn sm danger" data-del>حذف</button>
        </div>
      </div>
    </template>
    <div><button type="button" class="btn sm" data-add>+ افزودن</button></div>
  </div>

@elseif ($type === 'media' || $type === 'video')
  <div class="stack" style="gap:6px">
    <span style="font-weight:600">{{ $field['label'] }}
      @if (\App\Models\Section::isPlaceholder($value))<span class="badge temp">موقت</span>@endif
    </span>
    <div class="picker-url" data-url-picker data-kind="{{ $type }}">
      <div class="prev">
        @if ($value && $type === 'video')<video src="{{ $value }}" muted preload="metadata"></video>
        @elseif ($value)<img src="{{ $value }}" alt="">
        @else بدون {{ $type === 'video' ? 'ویدیو' : 'تصویر' }} @endif
      </div>
      <div>
        <input type="text" {!! $attr !!} value="{{ $value }}" placeholder="https://… یا انتخاب از رسانه" spellcheck="false">
        <div class="row">
          <button type="button" class="btn sm" data-open>انتخاب از رسانه</button>
          <button type="button" class="btn sm" data-clear>حذف</button>
        </div>
      </div>
    </div>
  </div>

@elseif ($type === 'bool')
  <input type="hidden" {!! $attr !!} value="0">
  <label class="check"><input type="checkbox" {!! $attr !!} value="1" @checked($value)> {{ $field['label'] }}</label>

@else
  <label class="f">{{ $field['label'] }}
    @switch($type)
      @case('textarea')
        <textarea {!! $attr !!}>{{ $value }}</textarea>
        @break
      @case('html')
        <textarea {!! $attr !!} class="code" spellcheck="false">{{ $value }}</textarea>
        @break
      @case('number')
        <input type="number" {!! $attr !!} value="{{ $value }}" min="0" class="ltr">
        @break
      @case('url')
        <input type="text" {!! $attr !!} value="{{ $value }}" class="ltr" placeholder="https://… یا /path/" spellcheck="false">
        @break
      @case('select')
        <select {!! $attr !!}>
          @foreach ($field['options'] as $ov => $ol)<option value="{{ $ov }}" @selected((string) $value === (string) $ov)>{{ $ol }}</option>@endforeach
        </select>
        @break
      @default
        <input type="text" {!! $attr !!} value="{{ $value }}">
    @endswitch
    @if (! empty($field['hint']))<span class="hint">{{ $field['hint'] }}</span>@endif
  </label>
@endif
