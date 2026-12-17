@extends('layout')
@section('content')
<h1>Короткие ссылки</h1><p>{{$p->title}}</p>
@can('write')<form class="card row" method="post">@csrf<label>Название<input required name="name" maxlength="64" value="{{old('name')}}"></label><label>Лимит<input type="number" min="1" name="cap" value="{{old('cap')}}"></label><label>Срок · Алматы<input type="datetime-local" name="expires_at" value="{{old('expires_at')}}"></label><button>Создать ссылку</button></form>@endcan
@forelse($links as $l)<article class="card"><div class="row"><b>{{$l->name}}</b><span class="pill">{{$l->state()}}</span><a href="{{url($l->code)}}">{{url($l->code)}}</a></div>
<p>Переходы · {{$l->visits}} &nbsp; Завершено · {{$l->responses_count}} &nbsp; Конверсия · {{$l->visits?number_format(100*$l->responses_count/$l->visits,1,',','').' %':'—'}} &nbsp; Осталось · {{$l->cap?max(0,$l->cap-$l->responses_count):'∞'}}</p>
@can('write')<div class="row">@foreach(['toggle'=>$l->active?'Отключить':'Активировать','delete'=>'Удалить'] as $op=>$label)<form method="post" action="/admin/links/{{$l->id}}/{{$op}}">@csrf<button class="light">{{$label}}</button></form>@endforeach</div>@endcan</article>
@empty<p>Ссылок пока нет</p>@endforelse
@endsection
