<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TaskFlow | مدیریت وظایف')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@if(auth()->check())
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">✓</span><span>TaskFlow<small>مدیریت هوشمند کارها</small></span></a>
        <div class="side-label">فضای کاری</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>▦</span> داشبورد</a>
        <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}" href="{{ route('tasks.create') }}"><span>＋</span> وظیفه جدید</a>
        <div class="sidebar-bottom"><div class="profile"><div class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</div><div class="profile-info"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small></div></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" type="submit">خروج از حساب <span>↪</span></button></form></div>
    </aside>
    <main class="main-area"><header class="topbar"><div><span class="eyebrow">WORKSPACE / TASKS</span><h1>@yield('page-title','داشبورد')</h1></div><a class="button button-primary" href="{{ route('tasks.create') }}"><span>＋</span> وظیفه جدید</a></header>
        @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        @yield('content')
        <footer class="footer">TaskFlow <span>•</span> سامانه مدیریت وظایف</footer>
    </main>
</div>
@else
<div class="auth-page"><a class="brand auth-brand" href="{{ route('login') }}"><span class="brand-mark">✓</span><span>TaskFlow<small>مدیریت هوشمند کارها</small></span></a>@if(session('success'))<div class="alert alert-success auth-alert">{{ session('success') }}</div>@endif @yield('content')</div>
@endif
<script>
document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const field = document.getElementById(button.dataset.passwordToggle);
        const showing = field.type === 'password';
        field.type = showing ? 'text' : 'password';
        button.textContent = showing ? 'پنهان' : 'نمایش';
        button.setAttribute('aria-label', showing ? 'پنهان کردن رمز عبور' : 'نمایش رمز عبور');
    });
});
</script>
</body></html>
