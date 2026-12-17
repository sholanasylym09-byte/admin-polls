@extends('layout')
@section('content')
<h1>Категории</h1>
@can('write')<form class="row" method="post" action="/admin/categories">@csrf<input name="title" required placeholder="Новая категория" value="{{old('title')}}"><button>Добавить</button></form>@endcan
@foreach($categories as $c)<article class="card row">
@can('write')<form class="row" method="post" action="/admin/categories/{{$c->id}}">@csrf<input name="title" value="{{$c->title}}"><button class="light">Сохранить</button></form>
<form method="post" action="/admin/categories/{{$c->id}}/delete">@csrf<button class="danger">Удалить</button></form>
@else<b>{{$c->title}}</b>@endcan
<span class="end">Опросов · {{$c->polls_count}}</span></article>@endforeach
@endsection
