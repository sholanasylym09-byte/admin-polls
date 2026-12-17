<?php
namespace App\Policies;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class AdminPolicy {
function write(User $user):bool{return $user->role==='admin';}
}
