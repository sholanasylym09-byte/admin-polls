<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class LinkService {
function create(Poll $p,array $data){
$data['expires_at']=PollService::utc($data['expires_at']??null);
for($i=0;$i<5;$i++){
$code='';for($j=0;$j<8;$j++)$code.='abcdefghijklmnopqrstuvwxyz0123456789'[random_int(0,35)];
try{return $p->links()->create(['code'=>$code]+$data);}catch(\Illuminate\Database\UniqueConstraintViolationException $e){}
}
throw ValidationException::withMessages(['code'=>'Не удалось подобрать уникальный код']);
}
}
