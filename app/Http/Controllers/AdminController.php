<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\LinkRequest;
use App\Http\Requests\PollRequest;
use App\Models\Category;
use App\Models\Link;
use App\Models\Poll;
use App\Models\Response;
use App\Models\User;
use App\Services\LinkService;
use App\Services\PollService;
use App\Services\Reports;
use Illuminate\Support\Facades\DB;

class AdminController
{
    public function __construct(private PollService $service, private Reports $reports) {}

    public function index()
    {
        $q = Poll::with('category')->withCount('responses');
        $trash = request()->is('admin/trash');
        if ($trash) {
            $q->onlyTrashed();
        }
        foreach (['category_id', 'status'] as $k) {
            if (request()->filled($k)) {
                $q->where($k, request()->string($k)->toString());
            }
        }
        if (request()->filled('q')) {
            $q->where('title', 'like', '%'.request()->string('q').'%');
        }
        $polls = $q->orderBy(request('sort') === 'count' ? 'responses_count' : 'created_at', request('dir') === 'asc' ? 'asc' : 'desc')->latest('id')->paginate(10)->withQueryString();

        return view('index', compact('polls', 'trash') + ['categories' => Category::all()]);
    }

    public function edit(Poll $poll)
    {
        $rows = $this->service->structure($poll->load('questions.options'));

        return view('edit', ['p' => $poll, 'rows' => $rows, 'categories' => Category::all(), 'locked' => $poll->exists && $poll->responses()->exists()]);
    }

    public function save(PollRequest $r, Poll $poll)
    {
        $this->service->save($poll, $r->validated());

        return redirect('/admin')->with('ok', $poll->wasRecentlyCreated ? 'Опрос создан' : 'Изменения сохранены');
    }

    public function action(Poll $poll, $op)
    {
        match ($op) {
            'copy' => $this->service->duplicate($poll),'delete' => $poll->delete(),default => $this->service->transition($poll, $op)
        };

        return back()->with('ok', match ($op) {
            'copy' => 'Создана копия','delete' => 'Опрос удалён',default => 'Статус изменён'
        });
    }

    public function categories()
    {
        return view('categories', ['categories' => Category::withCount('polls')->get()]);
    }

    public function category(CategoryRequest $r, Category $category)
    {
        $category->fill($r->validated())->save();

        return back()->with('ok', 'Категория сохранена');
    }

    public function remove(Category $category)
    {
        if ($n = $category->polls()->withTrashed()->count()) {
            return back()->withErrors(['category' => "Нельзя удалить. Опросов в категории — $n"]);
        }
        $category->delete();

        return back()->with('ok', 'Категория удалена');
    }

    public function links(Poll $poll)
    {
        return view('links', ['p' => $poll, 'links' => $poll->links()->withCount('responses')->latest('id')->get()]);
    }

    public function link(LinkRequest $r, Poll $poll, LinkService $links)
    {
        $l = $links->create($poll, $r->validated());

        return back()->with('ok', 'Ссылка создана '.url($l->code));
    }

    public function toggle(Link $link, $op)
    {
        abort_if($link->poll->trashed(), 404);
        if ($op === 'delete') {
            $link->delete();
        } else {
            $link->active = ! $link->active;
            $link->save();
        }

return back()->with('ok', 'Ссылка обновлена');
    }

    public function report(FilterRequest $r, Poll $poll)
    {
        $f = $r->validated();
        if ($r->is('*/export')) {
            return $this->reports->export($poll, $f);
        }
        $links = $poll->links()->withTrashed()->get();
        $p = $poll;

        return view('report', compact('links', 'p') + ($r->is('*/stats') ? ['stats' => $this->reports->stats($poll, $f)] : ['responses' => $this->reports->query($poll, $f)->with('answers.options', 'link')->latest('created_at')->latest('id')->paginate(20)->withQueryString()]));
    }

    public function exclude(Response $response)
    {
        abort_if($response->link->poll->trashed(), 404);
        $response->excluded = ! $response->excluded;
        $response->save();

        return back()->with('ok', 'Участие в статистике изменено');
    }

    public function audit(FilterRequest $r)
    {
        $f = $r->validated();
        $q = $this->reports->dates(DB::table('audits')->join('users', 'users.id', '=', 'user_id')->select('audits.*', 'users.name'), $f, 'audits.created_at');
        if ($f['user'] ?? null) {
            $q->whereUserId($f['user']);
        }if ($f['entity'] ?? null) {
            $q->whereEntity($f['entity']);
        }

        return view('audit', ['users' => User::all(), 'entities' => DB::table('audits')->distinct()->pluck('entity'), 'rows' => $q->latest('audits.id')->paginate(30)->withQueryString()]);
    }
}