<?php
namespace Database\Seeders;
use App\Models\{User,Poll,Category};
class DatabaseSeeder extends \Illuminate\Database\Seeder{
function run(){
foreach(['admin'=>'toor','analyst'=>'an@lyst-2026'] as $name=>$password)User::forceCreate(compact('name','password')+['role'=>$name,'email'=>$name.'@example.test']);
$read=fn($name)=>json_decode(file_get_contents(base_path("media/$name.json")),true,512,JSON_THROW_ON_ERROR);
foreach($read('categories') as $c)Category::create($c);
foreach($read('polls') as $d){
$d['category_id']=Category::whereTitle($d['category'])->firstOrFail()->id;
foreach($d['questions'] as &$q)$q['options']=array_map(fn($s)=>['text'=>$s],$q['options']??[]);
unset($q);
$p=app(\App\Services\PollService::class)->save(new Poll,$d);$p->status=$d['status'];$p->save();
}
}
}