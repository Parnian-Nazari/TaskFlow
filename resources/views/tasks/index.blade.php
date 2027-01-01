@extends('layouts.app')
@section('title','داشبورد | TaskFlow')
@section('page-title','داشبورد')
@section('content')
<section class="welcome-row"><div><h2>سلام {{ auth()->user()->name }}، روزت بخیر 👋</h2><p>اینجا می‌تونی همه کارهات رو یک‌جا مدیریت کنی.</p></div><div class="date-chip">{{ now()->format('Y/m/d') }} <span>●</span></div></section>
<section class="stats-grid">
<div class="stat-card"><div class="stat-top"><span>همه وظایف</span><span class="stat-icon blue">▦</span></div><strong>{{ $stats['all'] }}</strong><small>وظایف قابل مشاهده</small></div>
<div class="stat-card"><div class="stat-top"><span>در انتظار</span><span class="stat-icon amber">◷</span></div><strong>{{ $stats['pending'] }}</strong><small>نیازمند پیگیری</small></div>
<div class="stat-card"><div class="stat-top"><span>انجام‌شده</span><span class="stat-icon green">✓</span></div><strong>{{ $stats['done'] }}</strong><small>به پایان رسیده</small></div>
<div class="stat-card"><div class="stat-top"><span>ایجادشده توسط من</span><span class="stat-icon violet">✎</span></div><strong>{{ $stats['created'] }}</strong><small>وظایفی که ساخته‌ای</small></div>
</section>
<section class="panel"><div class="panel-heading"><div><h3>فهرست وظایف</h3><p>وظایفی که ساخته‌ای یا به تو واگذار شده‌اند.</p></div><span class="result-count">{{ $tasks->total() }} مورد</span></div>
<form class="filters" method="GET" action="{{ route('dashboard') }}"><div class="search-box"><span>⌕</span><input name="search" value="{{ request('search') }}" placeholder="جست‌وجو در عنوان یا توضیحات..."></div><select name="status"><option value="">همه وضعیت‌ها</option><option value="pending" @selected(request('status')==='pending')>در انتظار</option><option value="done" @selected(request('status')==='done')>انجام‌شده</option></select><select name="assigned_to"><option value="">همه مسئولان</option>@foreach($users as $person)<option value="{{ $person->id }}" @selected((string)request('assigned_to')===(string)$person->id)>{{ $person->name }}</option>@endforeach</select><button class="button button-dark">اعمال فیلتر</button><a class="clear-link" href="{{ route('dashboard') }}">پاک‌کردن</a></form>
@if($tasks->count())<div class="task-list">@foreach($tasks as $task)<article class="task-row"><div class="task-check {{ $task->status==='done'?'is-done':'' }}">{{ $task->status==='done'?'✓':'•' }}</div><div class="task-main"><a class="task-title" href="{{ route('tasks.show',$task) }}">{{ $task->title }}</a><p>{{ $task->description ? \Illuminate\Support\Str::limit($task->description,100) : 'بدون توضیحات' }}</p><div class="task-meta"><span>سازنده: {{ $task->user->name }}</span><span>مسئول: {{ $task->assignee?->name ?? 'تعیین نشده' }}</span></div></div><div class="task-actions"><span class="status {{ $task->status==='done'?'status-done':'status-pending' }}">{{ $task->status==='done'?'انجام‌شده':'در انتظار' }}</span><a class="icon-action" title="مشاهده" href="{{ route('tasks.show',$task) }}">↗</a></div></article>@endforeach</div><div class="pagination">{{ $tasks->links() }}</div>
@else<div class="empty-state"><div class="empty-icon">▤</div><h3>هنوز وظیفه‌ای پیدا نشد</h3><p>فیلترها را تغییر بده یا اولین وظیفه‌ات را بساز.</p><a class="button button-primary" href="{{ route('tasks.create') }}">＋ ایجاد وظیفه</a></div>@endif
</section>
@endsection
