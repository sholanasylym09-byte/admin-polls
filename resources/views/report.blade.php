@extends('layout')
@section('content')
<h1>{{isset($stats)?'Статистика':'Ответы'}}</h1><p>{{$p->title}}</p>
<form class="row"><select name="link"><option value="">Все ссылки</option>@foreach($links as $l)<option value="{{$l->id}}" @selected(request('link')==$l->id)>{{$l->name}} · {{$l->code}} {{$l->trashed()?'(удалена)':''}}</option>@endforeach</select>@include('dates')
@isset($responses)<label><input type="checkbox" name="suspect" value="1" @checked(request('suspect'))> Только подозрительные</label>@endisset
<button>Применить</button>
@isset($responses)<a href="{{url()->current()}}/export?{{http_build_query(request()->query())}}">Скачать CSV ↓</a>@endisset</form>
@isset($stats)
<h2>Прохождений · {{$stats['poll']['responses_count']}}</h2>
@foreach($stats['questions'] as $q)<article class="card"><h2>{{$q['text']}}</h2><p>Ответили · {{$q['answered']}} @isset($q['skipped']) · Пропуски · {{$q['skipped']}} @endisset</p>
@if($q['type']==='multiple')<small>Можно выбрать несколько вариантов. Сумма процентов может превышать 100 %.</small>@endif
@foreach($q['options']??[] as $o)<div class="row">{{$o['text']}}<b class="end">{{$o['count']}} {{App\Services\Reports::word($o['count'])}} · {{$o['percent']}} %</b></div><progress value="{{$o['percent']}}" max="100"></progress>@endforeach
@isset($q['distribution'])Среднее · {{$q['answered']?number_format($q['average'],2,',',''):'—'}} · Медиана · {{$q['median']??'—'}}
@foreach($q['distribution'] as $k=>$n)<div>{{$k}} · {{$n}} {{App\Services\Reports::word($n)}}</div>@endforeach @endisset
@foreach($q['latest']??[] as $text)<p>{{$text}}</p>@endforeach</article>@endforeach
@else
@forelse($responses as $r)<article class="card"><b>{{App\Services\PollService::local($r->created_at)}} · {{$r->time()}} {{$r->suspicious?'· Подозрительное':''}} {{$r->excluded?'· Исключено':''}}</b><p>{{$r->link->name}} · {{$r->link->code}} {{$r->link->trashed()?'(удалена)':''}} · {{$r->ip}} · {{$r->agent}}</p>
@foreach($r->answers as $a)<b>{{$a->question}}</b><p>{{$a->display()?:($a->value==='0'?'0':'Пропуск')}}</p>@endforeach
@can('write') @unless($p->trashed())<form action="/admin/responses/{{$r->id}}/exclude" method="post">@csrf<button class="light">{{$r->excluded?'Вернуть в статистику':'Исключить'}}</button></form>@endunless @endcan</article>
@empty<p>Ответов пока нет</p>@endforelse
{{$responses->links('pager')}}
@endisset
@endsection
