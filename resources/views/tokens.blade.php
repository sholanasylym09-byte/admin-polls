@extends('layout')
@section('content')
<h1>API-токены</h1><form method="post">@csrf<button>Создать токен</button></form>
@foreach($tokens as $t)<form class="card row" method="post" action="/admin/tokens/{{$t->id}}">@csrf Токен №{{$t->id}} · {{App\Services\PollService::local($t->created_at)}}<button class="danger end">Отозвать</button></form>@endforeach
@endsection
