<?php

namespace App\Services;

use App\Http\Requests\PollRequest;
use App\Models\Option;
use App\Models\Poll;
use App\Models\Question;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PollService
{
    public static function local($date, $format = 'd.m.Y H:i')
    {
        return $date ? Carbon::parse($date)->tz('Asia/Almaty')->format($format) : null;
    }

    public static function utc($date)
    {
        return $date ? Carbon::parse($date, 'Asia/Almaty')->utc() : null;
    }

    public function structure(Poll $p)
    {
        $refs = [];
        $rows = [];
        foreach ($p->questions as $i => $q) {
            $row = $q->only(['id', 'type', 'text', 'min_choices', 'max_choices', 'scale_max']);
            $row['required'] = (bool) $q->required;
            $row['condition'] = $refs[$q->condition_id] ?? null;
            $row['options'] = [];
            foreach ($q->options as $j => $o) {
                $refs[$o->id] = "$i:$j";
                $row['options'][] = $o->only('id', 'text');
            }
            $rows[] = $row;
        }

return $rows;
    }

    public function save(Poll $poll, array $d)
    {
        return DB::transaction(function () use ($poll, $d) {
            $p = $poll->exists ? Poll::lockForUpdate()->findOrFail($poll->id) : $poll;
            $fixed = $p->exists && $p->status !== 'draft';
            $answered = $p->exists && $p->responses()->exists();
            $check = function ($ok, $key = 'questions') {
                if (! $ok) {
                    throw ValidationException::withMessages([$key => 'Изменение структуры запрещено']);
                }
            };
            if ($answered) {
                $check($p->category_id == $d['category_id'], 'category_id');
            }
            foreach (['starts_at', 'ends_at'] as $k) {
                $d[$k] = self::utc($d[$k] ?? null);
            }
            $p->fill(collect($d)->only(['title', 'description', 'category_id', 'starts_at', 'ends_at'])->all())->save();
            $old = $p->questions()->with('options')->get();
            if ($fixed) {
                $check(count($d['questions']) === $old->count());
            } else {
                foreach ($old as $q) {
                    foreach ($q->options as $o) {
                        $o->delete();
                    }$q->delete();
                }
            }
            $refs = [];
            $used = [];
            foreach ($d['questions'] as $i => $row) {
                $key = "questions.$i.text";
                $q = $fixed ? $old->find($row['id'] ?? 0) : new Question;
                $check($q && ! isset($used[$q->id]), $key);
                if ($answered) {
                    $check($q->position === $i, $key);
                }
                $attrs = ['type' => $row['type'], 'required' => (int) ($row['required'] ?? true), 'condition_id' => $refs[$row['condition'] ?? ''] ?? null];
                foreach (['min_choices', 'max_choices', 'scale_max'] as $k) {
                    $attrs[$k] = isset($row[$k]) ? (int) $row[$k] : null;
                }
                if ($fixed) {
                    foreach ($attrs as $k => $v) {
                        $check($v === $q->$k, $key);
                    }
                    $check(count($row['options'] ?? []) === $q->options->count(), $key);
                    foreach ($q->options as $j => $o) {
                        $check($o->id == ($row['options'][$j]['id'] ?? 0), $key);
                    }
                }
                $q->fill($attrs + ['position' => $i, 'text' => $row['text']]);
                $p->questions()->save($q);
                $used[$q->id] = 1;
                // Temporarily free only renamed labels so two options can exchange text.
                if ($fixed) {
                    foreach ($q->options as $idx => $o) {
                        if ($o->text !== $row['options'][$idx]['text']) {
                            DB::table('options')->where('id', $o->id)->update(['text' => bin2hex(random_bytes(20))]);
                        }
                    }
                }
                foreach ($row['options'] ?? [] as $j => $opt) {
                    $o = $fixed ? $q->options[$j] : new Option;
                    $o->fill(['text' => $opt['text'], 'position' => $j]);
                    $q->options()->save($o);
                    $refs["$i:$j"] = $o->id;
                }
            }

return $p;
        });
    }

    public function duplicate(Poll $p)
    {
        $d = $p->only('description', 'category_id', 'starts_at', 'ends_at');
        foreach (['starts_at', 'ends_at'] as $k) {
            $d[$k] = self::local($d[$k], 'Y-m-d H:i:s');
        }
        $d['questions'] = $this->structure($p->load('questions.options'));
        $i = 1;
        do {
            $suffix = $i === 1 ? ' (копия)' : " (копия $i)";
            $d['title'] = mb_substr($p->title, 0, 255 - mb_strlen($suffix)).$suffix;
            $i++;
        } while (Poll::withTrashed()->whereTitle($d['title'])->exists());

        return $this->save(new Poll, $d);
    }

    public function transition(Poll $p, string $status)
    {
        DB::transaction(function () use ($p, $status) {
            $p = Poll::lockForUpdate()->findOrFail($p->id);
            if ($status === 'closed' ? $p->status !== 'published' : ($status !== 'published' || $p->status === 'published' || ! $p->questions()->exists() || ($p->status === 'closed' && $p->ends_at && $p->ends_at <= now()))) {
                throw ValidationException::withMessages(['status' => 'Недопустимый переход или истёк период']);
            }
            if ($status === 'published') {
                $input = $p->only('title', 'description', 'category_id');
                $input['questions'] = $this->structure($p->load('questions.options'));
                $req = PollRequest::create('/', 'POST', $input);
                $req->setContainer(app())->setRedirector(app('redirect'))->validateResolved();
            }
            $p->status = $status;
            $p->save();
        });
    }
}
