@extends('layout')
@section('content')
<div class="hero"><div><small>Рабочее пространство</small><h1>{{$trash?'Удалённые опросы':'Опросы'}} <small>{{$polls->total()}}</small></h1></div>@include('mascot')
@can('write') @unless($trash)<a class="btn" href="/admin/polls/create">＋ Создать опрос</a>@endunless @endcan</div>
<form class="row filter"><input name="q" placeholder="Поиск по названию" value="{{request('q')}}">
@foreach(['category_id'=>['Все категории',$categories->pluck('title','id')],'status'=>['Все статусы',['draft'=>'Черновик','published'=>'Опубликован','closed'=>'Закрыт']],'sort'=>['По дате',['count'=>'По ответам']],'dir'=>['По убыванию',['asc'=>'По возрастанию']]] as $key=>[$label,$list])
<select aria-label="{{$label}}" name="{{$key}}"><option value="">{{$label}}</option>@foreach($list as $id=>$name)<option value="{{$id}}" @selected(request($key)==$id)>{{$name}}</option>@endforeach</select>
@endforeach<button class="light">Применить</button><a href="{{url()->current()}}">Сбросить</a></form>
@forelse($polls as $p)
@php($base="/admin/polls/$p->id")
<article class="card"><div class="row"><span class="pill {{$p->status}}">{{['draft'=>'Черновик','published'=>'Опубликован','closed'=>'Закрыт'][$p->status]}}</span><small>{{$p->category->title}}</small><small class="end">{{App\Services\PollService::local($p->created_at)}}</small></div>
<h2>{{$p->title}}</h2><p>{{Str::limit($p->description,170)}}</p>
<div class="row"><a href="{{$base}}/responses">{{$p->responses_count}} {{App\Services\Reports::word($p->responses_count)}}</a><a href="{{$base}}/stats">Статистика</a>
@unless($trash)<a href="{{$base}}/links">Ссылки</a>
@can('write')<a class="end" href="{{$base}}/edit">Изменить</a>
@foreach(['copy'=>'Копировать',($p->status==='published'?'closed':'published')=>($p->status==='published'?'Закрыть':'Опубликовать'),'delete'=>'Удалить'] as $op=>$label)
<form method="post" action="{{$base}}/{{$op}}">@csrf<button class="{{$op==='delete'?'danger':'light'}}" @if($op==='delete') onclick="return confirm('Удалить опрос без восстановления?')" @endif>{{$label}}</button></form>
@endforeach @endcan @endunless</div></article>
@empty <section class="card">Опросов не найдено</section> @endforelse
{{$polls->links('pager')}}
@endsection

