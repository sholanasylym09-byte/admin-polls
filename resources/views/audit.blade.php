@extends('layout')
@section('content')
@php($names=['Poll'=>'Опрос','Question'=>'Вопрос','Option'=>'Вариант','Category'=>'Категория','Link'=>'Ссылка','Response'=>'Прохождение','Token'=>'API-токен'])
<section class="hero">
    <div><small>История изменений</small><h1>Журнал действий</h1></div>
    @include('mascot')
</section>
<form class="card audit-filter">
    <label>Сотрудник<select name="user"><option value="">Все сотрудники</option>
    @foreach($users as $u)<option value="{{$u->id}}" @selected(request('user')==$u->id)>{{$u->name}}</option>@endforeach
    </select></label>
    <label>Объект<select name="entity"><option value="">Все объекты</option>
    @foreach($entities as $e)<option value="{{$e}}" @selected(request('entity')==$e)>{{$names[$e]??$e}}</option>@endforeach
    </select></label>
    @include('dates')
    <button>Применить</button>
    <a href="/admin/audit">Сбросить</a>
</form>
@forelse($rows as $r)
<article class="card">
    <div class="row"><span class="pill">{{$r->name}}</span><b>{{['created'=>'Создание','updated'=>'Изменение','deleted'=>'Удаление','archived'=>'Архивация'][$r->action]}} · {{$names[$r->entity]??$r->entity}} №{{$r->entity_id}}</b>
    <small class="end">{{App\Services\PollService::local($r->created_at)}} · {{$r->ip}}</small></div>
    @foreach(json_decode($r->changes) as $key=>$item)
    <div class="change"><strong>{{$key}}</strong> {{$item->old??'—'}} → {{$item->new??'—'}}</div>
    @endforeach
</article>
@empty
<section class="card empty"><img src="/art/1f338.svg" width="46" alt=""><h2>Записей пока нет</h2>
<p>{{request()->hasAny(['user','entity','from','to'])?'Попробуйте изменить фильтры.':'Здесь появятся изменения, внесённые сотрудниками.'}}</p></section>
@endforelse
{{$rows->links('pager')}}
@endsection
