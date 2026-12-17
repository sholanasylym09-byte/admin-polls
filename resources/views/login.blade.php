@extends('layout')
@section('content')
<form class="card login" method="post" action="/admin/login">@csrf
@include('mascot')
<small>УПРАВЛЕНИЕ ОПРОСАМИ</small><h1>Вход в панель</h1>
<label>Логин<input name="name" value="{{old('name')}}" required autofocus autocomplete="username"></label>
<label>Пароль<input name="password" type="password" required autocomplete="current-password"></label>
<button>Войти →</button></form>
@endsection

