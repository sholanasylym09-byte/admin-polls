@extends('layout')
@section('content')
<h1>{{$p->exists?'Изменить опрос':'Новый опрос'}}</h1>
<form id="editor" method="post" action="/admin/polls{{$p->exists?'/'.$p->id:''}}">@csrf
<section class="card"><label>Название<input name="title" required minlength="3" maxlength="255" value="{{old('title',$p->title)}}"></label>
<label>Описание<textarea name="description" required maxlength="2000">{{old('description',$p->description)}}</textarea></label>
<label>Категория<select name="category_id" required>@foreach($categories as $cat)<option value="{{$cat->id}}" @disabled($locked&&$cat->id!=$p->category_id) @selected(old('category_id',$p->category_id)==$cat->id)>{{$cat->title}}</option>@endforeach</select></label>
<div class="row">@foreach(['starts_at'=>'Начало','ends_at'=>'Окончание'] as $key=>$label)<label>{{$label}} · Алматы<input type="datetime-local" name="{{$key}}" value="{{old($key,App\Services\PollService::local($p->$key,'Y-m-d\TH:i'))}}"></label>@endforeach</div></section>
<input type="hidden" name="questions" id="payload"><div id="builder"></div>
<div class="row"><button type="button" class="light" id="add">＋ Вопрос</button><button>Сохранить</button></div></form>
<script>
const initial={{Js::from(old('questions',$rows))}}, errors={{Js::from($errors->toArray())}}, fixed={{Js::from($p->exists && $p->status!=='draft')}}, locked={{Js::from($locked)}}
</script><script src="/editor.js"></script>
@endsection
