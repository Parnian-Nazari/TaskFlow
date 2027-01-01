@extends('layouts.app')
@section('title','ثبت‌نام | TaskFlow')
@section('content')
<div class="auth-card"><div class="auth-icon">✦</div><span class="eyebrow">شروع کن</span><h2>ساخت حساب کاربری</h2><p class="muted">برای ساخت و پیگیری وظایفت ثبت‌نام کن.</p>
<form method="POST" action="{{ route('register.store') }}" class="form-stack">@csrf
<label>نام و نام خانوادگی<input name="name" value="{{ old('name') }}" placeholder="نام شما" required></label>
<label>ایمیل<input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required></label>
<label>رمز عبور<div class="password-field"><input id="register-password" type="password" name="password" placeholder="حداقل ۸ کاراکتر" autocomplete="new-password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle="register-password" aria-label="نمایش رمز عبور">نمایش</button></div></label>
<label>تکرار رمز عبور<div class="password-field"><input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="رمز عبور را دوباره وارد کنید" autocomplete="new-password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle="register-password-confirmation" aria-label="نمایش رمز عبور">نمایش</button></div></label>
<button class="button button-primary button-wide">ایجاد حساب <span>←</span></button></form>
<div class="auth-switch">قبلاً ثبت‌نام کردی؟ <a href="{{ route('login') }}">وارد شو</a></div></div>
@endsection
