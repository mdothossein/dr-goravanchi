<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>ساخت حساب مدیر — پنل سایت دکتر گوراوانچی</title>
<link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}">
</head>
<body>
<main class="auth">
  <div class="card stack">
    <div>
      <div class="logo">گوراوانچی<span>.</span></div>
      <p class="muted small" style="text-align:center;margin:0">اولین ورود: حساب مدیر را بساز. این صفحه فقط یک بار، تا قبل از ساخته شدن اولین مدیر، باز است.</p>
    </div>
    @if ($errors->any())<div class="alert err" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.setup.store') }}" class="stack">
      @csrf
      <label class="f">نام<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
      <label class="f">ایمیل<input type="email" name="email" class="ltr" value="{{ old('email') }}" required autocomplete="username"></label>
      <label class="f">رمز (حداقل ۱۰ حرف)<input type="password" name="password" class="ltr" required autocomplete="new-password"></label>
      <label class="f">تکرار رمز<input type="password" name="password_confirmation" class="ltr" required autocomplete="new-password"></label>
      <button class="btn primary">ساخت حساب و ورود</button>
    </form>
  </div>
</main>
</body>
</html>
