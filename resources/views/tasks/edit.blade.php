@extends('layouts.app')
@section('title','ویرایش وظیفه | TaskFlow')
@section('page-title','ویرایش وظیفه')
@section('content')<div class="page-intro"><p>اطلاعات وظیفه را به‌روزرسانی کن.</p></div>@include('tasks.form',['action'=>route('tasks.update',$task),'method'=>'PUT','submitLabel'=>'ذخیره تغییرات'])@endsection
