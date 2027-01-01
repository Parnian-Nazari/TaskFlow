@extends('layouts.app')
@section('title','وظیفه جدید | TaskFlow')
@section('page-title','ایجاد وظیفه')
@section('content')<div class="page-intro"><p>اطلاعات وظیفه جدید را وارد کن و در صورت نیاز آن را به فرد دیگری بسپار.</p></div>@include('tasks.form',['action'=>route('tasks.store'),'method'=>'POST','submitLabel'=>'ایجاد وظیفه'])@endsection
