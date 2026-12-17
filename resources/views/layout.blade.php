<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Отклик · Опросы</title><link rel="stylesheet" href="/style.css?v=3">
<body>
@php($panel=auth()->check() && request()->is('admin','admin/*') && !request()->is('admin/login'))
<header><nav><a class="brand" href="{{ $panel?'/admin':'#' }}"><img src="/art/1f338.svg" width="38" alt=""> Отклик</a>
@if($panel)<div class="tabs">
@foreach(['/admin'=>'Опросы','/admin/categories'=>'Категории','/admin/trash'=>'Удалённые','/admin/audit'=>'Журнал'] as $href=>$title)
<a class="{{ request()->getPathInfo()===$href?'active':'' }}" href="{{ $href }}">{{ $title }}</a>
@endforeach
@can('write') <a href="/admin/tokens">API-токены</a> @endcan
</div><form class="end" method="post" action="/admin/logout">@csrf <small>{{auth()->user()->name}}</small> <button class="light">Выйти</button></form>
@endif</nav></header>
<main class="{{ $panel?'':'narrow' }}">
@if(session('ok'))<aside>{{session('ok')}}</aside>@endif
@if($errors->any())<aside class="error">{{$errors->first()}}</aside>@endif
@yield('content')
</main></body></html>
