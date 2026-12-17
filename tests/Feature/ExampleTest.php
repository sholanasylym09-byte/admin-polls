<?php
namespace Tests\Feature;
use App\Models\{User,Link,Poll,Category,Token,Response,Option};
use App\Services\{PollService,Reports};
use Illuminate\Support\Facades\DB;
class ExampleTest extends \Tests\TestCase {
use \Illuminate\Foundation\Testing\RefreshDatabase;
private $p,$l,$q,$body,$url,$data;
protected function setUp():void{
parent::setUp();$this->seed();
$this->data=['title'=>'Проверка','description'=>'Описание','category_id'=>Category::first()->id,'questions'=>[
['type'=>'single','text'=>'Выбор','options'=>[['text'=>'Один'],['text'=>'Два'],['text'=>'Три']]],
['type'=>'text','text'=>'Почему','condition'=>'0:1']]];
$this->p=app(PollService::class)->save(new Poll,$this->data);
$this->p->status='published';$this->p->save();
$this->l=$this->p->links()->create(['name'=>'Тест','code'=>'a1234567']);$this->url='/admin/polls/'.$this->p->id;
$this->q=$this->p->questions->first();
$this->body=['answers'=>[$this->q->id=>$this->q->options[0]->id]];
}
function admin(){return $this->actingAs(User::whereRole('admin')->first());}
function openForm(){$this->get('/a1234567')->assertOk()->assertSee('Почему');$this->body['nonce']=session('forms.a1234567.nonce');}
function submit(){$this->openForm();$this->post('/a1234567',$this->body)->assertRedirect('/a1234567');}
function test_guest(){foreach(['/admin','/admin/audit',$this->url.'/responses'] as $url)$this->get($url)->assertRedirect('/admin/login');}
function test_analyst(){ $this->actingAs(User::whereRole('analyst')->first());foreach(['/admin/categories','/admin/polls','/admin/tokens',$this->url.'/delete',$this->url.'/links'] as $url)$this->post($url)->assertForbidden();}
function test_block(){for($i=0;$i<5;$i++)$this->post('/admin/login',['name'=>'admin','password'=>'bad'])->assertSessionHasErrors('name');$this->post('/admin/login',['name'=>'admin','password'=>'toor'])->assertSessionHasErrors('name');$this->assertGuest();}
function test_login(){$this->post('/admin/login',['name'=>'admin','password'=>'toor'])->assertRedirect('/admin');$this->assertAuthenticated();}
function test_category(){foreach([false,true] as $deleted){if($deleted)$this->p->delete();$this->admin()->post('/admin/categories/'.$this->p->category_id.'/delete')->assertSessionHasErrors('category');}}
function test_duplicate_category(){$this->admin()->post('/admin/categories',['title'=>' образование '])->assertSessionHasErrors('title');}
function test_rollback(){ $n=Poll::count();Option::creating(fn()=>throw new \RuntimeException('failure'));try{app(PollService::class)->save(new Poll,$this->data);$this->fail();}catch(\RuntimeException $e){$this->assertSame('failure',$e->getMessage());}$this->assertSame($n,Poll::count());}
function test_fixed(){ $this->data['questions']=app(PollService::class)->structure($this->p);$this->data['questions'][]=['type'=>'text','text'=>'Новый'];$this->admin()->post($this->url,$this->data)->assertSessionHasErrors('questions');$this->assertCount(2,$this->p->fresh()->questions);}
function test_unknown(){$this->get('/abcd9999')->assertNotFound();}
function test_draft_first(){$this->p->updateQuietly([]);$this->p->status='draft';$this->p->save();$this->l->delete();$this->get('/a1234567')->assertNotFound();}
function test_gone(){$this->l->active=false;$this->l->save();$this->p->delete();$this->get('/a1234567')->assertGone()->assertSee('Опрос больше не доступен');}
function test_disabled(){$this->l->active=false;$this->l->save();$this->p->status='closed';$this->p->save();$this->get('/a1234567')->assertForbidden()->assertSee('Ссылка недействительна');}
function test_expired(){$this->l->update(['expires_at'=>now()->subDay()]);$this->get('/a1234567')->assertForbidden()->assertSee('Ссылка недействительна');}
function test_period(){$this->p->update(['starts_at'=>now()->addDay()]);$this->get('/a1234567')->assertForbidden()->assertSee('Опрос не проводится');}
function test_limit(){$this->l->update(['cap'=>1]);$this->submit();$this->get('/a1234567')->assertSee('Спасибо');$this->post('/a1234567',$this->body)->assertForbidden()->assertSee('Лимит прохождений исчерпан');$this->assertDatabaseCount('responses',1);}
function test_browser(){$this->withCookie('done_a1234567','1')->get('/a1234567')->assertOk()->assertSee('Вы уже прошли этот опрос');}
function test_repeat(){$this->submit();$this->post('/a1234567',$this->body)->assertSee('Вы уже прошли');$this->assertDatabaseCount('responses',1);}
function test_form(){$this->openForm();$this->assertSame(1,$this->l->fresh()->visits);}
function test_foreign(){$this->openForm();$this->body['answers'][$this->q->id]=Option::first()->id;$this->post('/a1234567',$this->body)->assertSessionHasErrors('answers.'.$this->q->id);}
function test_hidden(){$this->body['answers'][$this->p->questions[1]->id]='лишнее';$this->submit();$this->assertDatabaseCount('answers',1);$this->assertDatabaseHas('responses',['suspicious'=>1]);}
function test_visible(){$this->openForm();$this->body['answers'][$this->q->id]=$this->q->options[1]->id;$this->post('/a1234567',$this->body)->assertSessionHasErrors('answers.'.$this->p->questions[1]->id);}
function test_percentages(){foreach($this->q->options as $o){$this->body['answers']=[$this->q->id=>$o->id,$this->p->questions[1]->id=>'Да'];$this->submit();$this->get('/a1234567')->assertSee('Спасибо');}
$this->assertEquals([34,33,33],array_column(app(Reports::class)->stats($this->p)['questions'][0]['options'],'percent'));}
function test_snapshot(){$this->submit();$this->q->options[0]->update(['text'=>'Новое']);$this->admin()->get($this->url.'/responses')->assertSee('Один');$this->assertStringContainsString('Один',$this->get($this->url.'/responses/export')->streamedContent());}
function test_token_required(){$this->get('/api/polls/1/stats')->assertUnauthorized();}
function test_api(){$this->submit();Token::create(['digest'=>hash('sha256','secret'),'created_at'=>now()]);$this->withToken('secret')->get('/api/polls/'.$this->p->id.'/stats')->assertJsonPath('poll.responses_count',1)->assertJsonPath('questions.0.options.0.percent',100)->assertJsonStructure(['poll'=>['id','title','status','responses_count'],'questions'=>['*'=>['id','type','text','answered']]]);}
function test_pages(){$this->admin();foreach(['/admin','/admin/categories','/admin/audit','/admin/tokens','/admin/polls/create',$this->url.'/edit',$this->url.'/stats',$this->url.'/links'] as $path)$this->get($path)->assertOk()->assertSee('Отклик');}
function test_create(){$this->admin()->post('/admin/polls',$this->data)->assertRedirect('/admin');$this->assertDatabaseHas('audits',['entity'=>'Poll','action'=>'created']);}
}