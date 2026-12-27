@extends('admin.layout')
@section('title', 'ابزار سیستم')

@section('content')
<section class="card stack">
  <p class="muted" style="margin:0">هاست SSH ندارد؛ دستورهایی که معمولاً در ترمینال اجرا می‌شوند از اینجا اجرا می‌شوند.</p>
  <div class="row" style="gap:8px">
    @foreach ($commands as $key => [$cmd, $args, $label])
      <form method="post" action="{{ route('admin.system.run') }}">@csrf<input type="hidden" name="command" value="{{ $key }}"><button class="btn">{{ $label }}</button></form>
    @endforeach
    <form method="post" action="{{ route('admin.system.run') }}">@csrf<input type="hidden" name="command" value="pages"><button class="btn">خالی کردن کش صفحه‌ها</button></form>
    <form method="post" action="{{ route('admin.system.run') }}">@csrf<input type="hidden" name="command" value="import-en"><button class="btn">انتقال صفحه‌های انگلیسی از وردپرس</button></form>
  </div>
  @if ($output)<pre class="out">{{ $output }}</pre>@endif
</section>
@endsection
