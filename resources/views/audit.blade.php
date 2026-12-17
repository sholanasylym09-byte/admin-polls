@extends('layout')
@section('content')
<h1>Журнал действий</h1><form class="row"><select name="user"><option value="">Все сотрудники</option>@foreach($users as $u)<option value="{{$u->id}}" @selected(request('user')==$u->id)>{{$u->name}}</option>@endforeach</select><select name="entity"><option value="">Все сущности</option>@foreach($entities as $e)<option @selected(request('entity')==$e)>{{$e}}</option>@endforeach</select>@include('dates')<button>Применить</button></form>
@foreach($rows as $r)<article class="card"><b>{{$r->name}} · {{$r->entity}} №{{$r->entity_id}} · {{['created'=>'Создание','updated'=>'Изменение','deleted'=>'Удаление','archived'=>'Архивация'][$r->action]}}</b><p>{{App\Services\PollService::local($r->created_at)}} · {{$r->ip}}</p>
@foreach(json_decode($r->changes) as $key=>$item)<div>{{$key}} · {{$item->old??'—'}} → {{$item->new??'—'}}</div>@endforeach</article>@endforeach
{{$rows->links('pager')}}
@endsection