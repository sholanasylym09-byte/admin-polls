<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Link;
use App\Models\Option;
use App\Models\Poll;
use App\Models\Response;
use App\Models\Token;
use App\Models\User;
use App\Services\PollService;
use App\Services\Reports;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private $p;

    private $l;

    private $q;

    private $body;

    private $url;

    private $data;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->data = ['title' => 'Проверка', 'description' => 'Описание', 'category_id' => Category::first()->id, 'questions' => [
            ['type' => 'single', 'text' => 'Выбор', 'options' => [['text' => 'Один'], ['text' => 'Два'], ['text' => 'Три']]],
            ['type' => 'text', 'text' => 'Почему', 'condition' => '0:1']]];
        $this->p = app(PollService::class)->save(new Poll, $this->data);
        $this->p->status = 'published';
        $this->p->save();
        $this->l = $this->p->links()->create(['name' => 'Тест', 'code' => 'a1234567']);
        $this->url = '/admin/polls/'.$this->p->id;
        $this->q = $this->p->questions->first();
        $this->body = ['answers' => [$this->q->id => $this->q->options[0]->id]];
    }

    public function admin()
    {
        return $this->actingAs(User::whereRole('admin')->first());
    }

    public function openForm()
    {
        $this->get('/a1234567')->assertOk()->assertSee('Почему');
        $this->body['nonce'] = session('forms.a1234567.nonce');
    }

    public function submit()
    {
        $this->openForm();
        $this->post('/a1234567', $this->body)->assertRedirect('/a1234567');
    }

    public function test_guest()
    {
        foreach (['/admin', '/admin/audit', $this->url.'/responses'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }

    public function test_analyst()
    {
        $this->actingAs(User::whereRole('analyst')->first());
        foreach (['/admin/categories', '/admin/polls', '/admin/tokens', $this->url.'/delete', $this->url.'/links'] as $url) {
            $this->post($url)->assertForbidden();
        }
    }

    public function test_block()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['name' => 'admin', 'password' => 'bad'])->assertSessionHasErrors('name');
        }$this->post('/admin/login', ['name' => 'admin', 'password' => 'toor'])->assertSessionHasErrors('name');
        $this->assertGuest();
    }

    public function test_login()
    {
        $this->post('/admin/login', ['name' => 'admin', 'password' => 'toor'])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_category()
    {
        foreach ([false, true] as $deleted) {
            if ($deleted) {
                $this->p->delete();
            }$this->admin()->post('/admin/categories/'.$this->p->category_id.'/delete')->assertSessionHasErrors('category');
        }
    }

    public function test_duplicate_category()
    {
        $this->admin()->post('/admin/categories', ['title' => ' образование '])->assertSessionHasErrors('title');
    }

    public function test_rollback()
    {
        $n = Poll::count();
        Option::creating(fn () => throw new \RuntimeException('failure'));
        try {
            app(PollService::class)->save(new Poll, $this->data);
            $this->fail();
        } catch (\RuntimeException $e) {
            $this->assertSame('failure', $e->getMessage());
        }$this->assertSame($n, Poll::count());
    }

    public function test_fixed()
    {
        $this->data['questions'] = app(PollService::class)->structure($this->p);
        $this->data['questions'][] = ['type' => 'text', 'text' => 'Новый'];
        $this->admin()->post($this->url, $this->data)->assertSessionHasErrors('questions');
        $this->assertCount(2, $this->p->fresh()->questions);
    }

    public function test_unknown()
    {
        $this->get('/abcd9999')->assertNotFound();
    }

    public function test_draft_first()
    {
        $this->p->status = 'draft';
        $this->p->save();
        $this->l->delete();
        $this->get('/a1234567')->assertNotFound();
    }

    public function test_gone()
    {
        $this->l->active = false;
        $this->l->save();
        $this->p->delete();
        $this->get('/a1234567')->assertGone()->assertSee('Опрос больше не доступен');
    }

    public function test_disabled()
    {
        $this->l->active = false;
        $this->l->save();
        $this->p->status = 'closed';
        $this->p->save();
        $this->get('/a1234567')->assertForbidden()->assertSee('Ссылка недействительна');
    }

    public function test_expired()
    {
        $this->l->update(['expires_at' => now()->subDay()]);
        $this->get('/a1234567')->assertForbidden()->assertSee('Ссылка недействительна');
    }

    public function test_period()
    {
        $this->p->update(['starts_at' => now()->addDay()]);
        $this->get('/a1234567')->assertForbidden()->assertSee('Опрос не проводится');
    }

    public function test_limit()
    {
        $this->l->update(['cap' => 1]);
        $this->submit();
        $this->get('/a1234567')->assertSee('Спасибо');
        $this->post('/a1234567', $this->body)->assertForbidden()->assertSee('Лимит прохождений исчерпан');
        $this->assertDatabaseCount('responses', 1);
    }

    public function test_browser()
    {
        $this->withCookie('done_a1234567', '1')->get('/a1234567')->assertOk()->assertSee('Вы уже прошли этот опрос');
    }

    public function test_repeat()
    {
        $this->submit();
        $this->post('/a1234567', $this->body)->assertSee('Вы уже прошли');
        $this->assertDatabaseCount('responses', 1);
    }

    public function test_form()
    {
        $this->openForm();
        $this->assertSame(1, $this->l->fresh()->visits);
    }

    public function test_foreign()
    {
        $this->openForm();
        $this->body['answers'][$this->q->id] = Option::first()->id;
        $this->post('/a1234567', $this->body)->assertSessionHasErrors('answers.'.$this->q->id);
    }

    public function test_hidden()
    {
        $this->body['answers'][$this->p->questions[1]->id] = 'лишнее';
        $this->submit();
        $this->assertDatabaseCount('answers', 1);
        $this->assertDatabaseHas('responses', ['suspicious' => 1]);
    }

    public function test_visible()
    {
        $this->openForm();
        $this->body['answers'][$this->q->id] = $this->q->options[1]->id;
        $this->post('/a1234567', $this->body)->assertSessionHasErrors('answers.'.$this->p->questions[1]->id);
    }

    public function test_percentages()
    {
        foreach ($this->q->options as $o) {
            $this->body['answers'] = [$this->q->id => $o->id, $this->p->questions[1]->id => 'Да'];
            $this->submit();
            $this->get('/a1234567')->assertSee('Спасибо');
        }
        $this->assertEquals([34, 33, 33], array_column(app(Reports::class)->stats($this->p)['questions'][0]['options'], 'percent'));
    }

    public function test_snapshot()
    {
        $this->submit();
        $this->q->options[0]->update(['text' => 'Новое']);
        $this->admin()->get($this->url.'/responses')->assertSee('Один');
        $this->assertStringContainsString('Один', $this->get($this->url.'/responses/export')->streamedContent());
    }

    public function test_token_required()
    {
        $this->get('/api/polls/1/stats')->assertUnauthorized();
    }

    public function test_api()
    {
        $this->submit();
        Token::create(['digest' => hash('sha256', 'secret'), 'created_at' => now()]);
        $this->withToken('secret')->get('/api/polls/'.$this->p->id.'/stats')->assertJsonPath('poll.responses_count', 1)->assertJsonPath('questions.0.options.0.percent', 100)->assertJsonStructure(['poll' => ['id', 'title', 'status', 'responses_count'], 'questions' => ['*' => ['id', 'type', 'text', 'answered']]]);
    }

    public function test_pages()
    {
        $this->admin();
        foreach (['/admin', '/admin/categories', '/admin/audit', '/admin/tokens', '/admin/polls/create', $this->url.'/edit', $this->url.'/stats', $this->url.'/links'] as $path) {
            $this->get($path)->assertOk()->assertSee('Отклик');
        }
    }

    public function test_create()
    {
        $this->admin()->post('/admin/polls', $this->data)->assertRedirect('/admin');
        $this->assertDatabaseHas('audits', ['entity' => 'Poll', 'action' => 'created']);
    }

    public function test_publish_copy()
    {
        $this->admin()->post($this->url.'/copy')->assertRedirect();
        $p = Poll::latest('id')->firstOrFail();
        $this->assertEquals('Проверка (копия)', $p->title);
        $this->assertSame($p->questions[0]->options[1]->id, $p->questions[1]->condition_id);
        $this->post('/admin/polls/'.$p->id.'/published')->assertSessionHasNoErrors();
        $this->assertEquals('published', $p->fresh()->status);
    }

    public function test_update_after_response()
    {
        $this->submit();
        $this->data['questions'] = app(PollService::class)->structure($this->p);
        $this->data['questions'][0]['options'][0]['text'] = 'Первый';
        $this->admin()->post($this->url, $this->data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('choices', ['label' => 'Один']);
        $this->assertDatabaseHas('options', ['id' => $this->q->options[0]->id, 'text' => 'Первый']);
        $this->data['category_id'] = Category::where('id', '!=', $this->p->category_id)->first()->id;
        $this->post($this->url, $this->data)->assertSessionHasErrors('category_id');
    }

    public function test_revoke()
    {
        $this->admin()->post('/admin/tokens')->assertRedirect();
        $key = Str::afterLast(session('ok'), ' ');
        $t = Token::firstOrFail();
        $this->assertSame(hash('sha256', $key), $t->digest);
        $this->post('/admin/tokens/'.$t->id)->assertRedirect();
        $this->withToken($key)->get('/api/polls/1/stats')->assertUnauthorized();
    }

    public function test_exclusion()
    {
        $this->submit();
        $this->admin()->post('/admin/responses/'.Response::first()->id.'/exclude')->assertRedirect();
        $this->assertSame(0, app(Reports::class)->stats($this->p)['poll']['responses_count']);
    }

    public function test_invalid_condition()
    {
        $this->data['questions'][1]['condition'] = '1:0';
        $this->admin()->post('/admin/polls', $this->data)->assertSessionHasErrors('questions.1.condition');
    }

    public function test_link()
    {
        $this->admin()->post($this->url.'/links', ['name' => 'Новый', 'expires_at' => now('Asia/Almaty')->addDay()->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();
        $this->assertMatchesRegularExpression('/^[a-z0-9]{8}$/', Link::latest('id')->first()->code);
        $this->assertSame(2, Link::count());
    }

    public function test_post_order()
    {
        $this->l->delete();
        $this->post('/a1234567')->assertGone();
    }

    public function test_fake_responses()
    {
        $this->artisan('polls:fake-responses', ['poll' => Poll::firstOrFail()->id, 'count' => 6])->assertSuccessful();
        $s = app(Reports::class)->stats(Poll::first());
        $this->assertSame(6,$s['questions'][0]['answered']);
        $this->assertSame(6,array_sum($s['questions'][0]['distribution']));
    }
}