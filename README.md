# TaskFlow — سامانه مدیریت وظایف

## امکانات
- ثبت‌نام، ورود و خروج کاربران
- ایجاد، مشاهده، ویرایش و حذف وظایف
- واگذاری وظیفه به کاربر دیگر
- تغییر وضعیت وظیفه بین «در انتظار» و «انجام‌شده»
- فیلتر وظایف بر اساس وضعیت و کاربر مسئول
- جست‌وجو در عنوان و توضیحات وظایف
- محدودیت دسترسی: مشاهده توسط سازنده یا مسئول؛ ویرایش و حذف فقط توسط سازنده؛ تغییر وضعیت توسط سازنده یا مسئول
- نمایش یا پنهان‌کردن رمز عبور در فرم‌های ورود و ثبت‌نام
- اعتبارسنجی اطلاعات و نمایش پیام خطای فارسی

## اجرای سریع در ویندوز
1. پوشه پروژه را از فایل ZIP خارج کنید.
2. PHP نسخه 8.3 یا بالاتر را نصب کنید و مطمئن شوید دستور `php` در PATH ویندوز قابل اجراست.
3. افزونه‌های `pdo_sqlite`، `mbstring`، `openssl` و `fileinfo` را در PHP فعال کنید.
4. روی `Run_TaskFlow.bat` دوبار کلیک کنید.
5. برنامه پس از آماده‌سازی دیتابیس، مرورگر را در نشانی `http://127.0.0.1:8000` باز می‌کند.

دیتابیس SQLite به‌صورت خودکار در `database/database.sqlite` ساخته می‌شود؛ نیازی به نصب یا تنظیم MySQL نیست. برای بستن برنامه، پنجره مشکی سرور را ببندید.

## اجرای دستی
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## API
- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/user`
- `GET /api/tasks?status=pending&assigned_to=2`
- `POST /api/tasks`
- `GET /api/tasks/{task}`
- `PUT /api/tasks/{task}`
- `DELETE /api/tasks/{task}`
- `PATCH /api/tasks/{task}/status`


## آزمون API با Postman

فایل `postman/TaskFlow.postman_collection.json` را در Postman از مسیر Import وارد کنید. مقدار `baseUrl` را به نشانی اجرای برنامه تغییر دهید. ابتدا Register یا Login را اجرا کنید تا توکن Sanctum به‌صورت خودکار در متغیر `token` ذخیره شود. برای آزمون واگذاری وظیفه، ابتدا یک کاربر دوم ایجاد کنید و شناسه او را در `assigneeId` قرار دهید.
