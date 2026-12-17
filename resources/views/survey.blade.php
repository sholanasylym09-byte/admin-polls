@extends('layout')
@section('content')
<small>{{$p->category->title}}</small><h1>{{$p->title}}</h1><p>{{$p->description}}</p>
<form method="post" id="survey">@csrf<input type="hidden" name="nonce" value="{{$nonce}}">
@foreach($p->questions as $q)
@php($name="answers[$q->id]")
@php($old=old("answers.$q->id"))
<section class="card" data-if="{{$q->condition_id}}" data-min="{{$q->required?($q->min_choices??1):0}}">
<h2>{{$loop->iteration}}. {{$q->text}} {{$q->required?'*':''}}</h2>
@if($q->type==='text')<textarea name="{{$name}}" maxlength="500">{{is_string($old)?$old:''}}</textarea>
@elseif($q->type==='scale')<div class="row">@foreach(range(1,$q->scale_max) as $v)<label><input type="radio" name="{{$name}}" value="{{$v}}" @checked($old==$v)> {{$v}}</label>@endforeach</div>
@else
@if($q->type==='multiple')<small>Выберите от {{$q->min_choices}} до {{$q->max_choices}}</small>@endif
@foreach($q->options as $o)<label><input data-option="{{$o->id}}" type="{{$q->type==='single'?'radio':'checkbox'}}" name="{{$name}}{{$q->type==='multiple'?'[]':''}}" value="{{$o->id}}" @checked(in_array($o->id,(array)$old))> {{$o->text}}</label>@endforeach
@endif
@error("answers.$q->id")<p class="error">{{$message}}</p>@enderror</section>
@endforeach<button disabled>Завершить опрос</button></form>
<script>
function update(){
let selected=new Set(),valid=true;
for(const s of document.querySelectorAll('section')){
s.hidden=!!s.dataset.if&&!selected.has(s.dataset.if);
s.querySelectorAll('input,textarea').forEach(el=>el.disabled=s.hidden);
if(s.hidden)continue;
let values=s.querySelectorAll(':checked');
values.forEach(el=>selected.add(el.dataset.option));
if(values.length<Number(s.dataset.min)&&!s.querySelector('textarea')?.value.trim())valid=false;
}
document.querySelector('main button').disabled=!valid;
}
document.querySelector('#survey').oninput=update;update()
</script>
@endsection
