<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>ورود — پنل سایت دکتر گوراوانچی</title>
<link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}">
</head>
<body>
<main class="auth">
  <div class="card stack">
    <div>
      <div class="logo">گوراوانچی<span>.</span></div>
      <p class="muted small" style="text-align:center;margin:0">ورود به پنل مدیریت</p>
    </div>
    @if ($errors->any())<div class="alert err" role="alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('admin.login.attempt') }}" class="stack">
      @csrf
      <label class="f">ایمیل
        <input type="email" name="email" class="ltr" autocomplete="username" value="{{ old('email') }}" required autofocus>
      </label>
      <label class="f">رمز
        <input type="password" name="password" class="ltr" autocomplete="current-password" required>
      </label>
      <label class="check"><input type="checkbox" name="remember" value="1" checked> مرا به خاطر بسپار</label>
      <button class="btn primary">ورود</button>
    </form>
  </div>
</main>
</body>
</html>
