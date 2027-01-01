@extends('layouts.app')
@section('title','ورود | TaskFlow')
@section('content')
<div class="auth-card"><div class="auth-icon">↗</div><span class="eyebrow">خوش برگشتی</span><h2>وارد حساب کاربری شو</h2><p class="muted">برای مدیریت وظایفت وارد فضای کاری خودت شو.</p>
<form method="POST" action="{{ route('login.store') }}" class="form-stack">@csrf
<label>ایمیل<input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus></label>
<label>رمز عبور<div class="password-field"><input id="login-password" type="password" name="password" placeholder="رمز عبور خود را وارد کنید" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="login-password" aria-label="نمایش رمز عبور">نمایش</button></div></label>
<label class="check-row"><input type="checkbox" name="remember"> مرا به خاطر بسپار</label>
<button class="button button-primary button-wide">ورود به حساب <span>←</span></button></form>
<div class="auth-switch">حساب کاربری نداری؟ <a href="{{ route('register') }}">ثبت‌نام کن</a></div></div>
@endsection
