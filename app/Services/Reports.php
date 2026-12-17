<?php

namespace App\Services;

use App\Models\Link;
use App\Models\Poll;
use App\Models\Response;
use Illuminate\Support\Facades\DB;

class Reports
{
    public function dates($query, $f, $col)
    {
        if ($f['from'] ?? null) {
            $query->where($col, '>=', PollService::utc($f['from']));
        }
        if ($f['to'] ?? null) {
            $query->where($col, '<', PollService::utc($f['to'])->addDay());
        }

        return $query;
    }

    public function query(Poll $p, $f)
    {
        $q = Response::whereIn('link_id', Link::withTrashed()->wherePollId($p->id)->select('id'));
        if ($f['link'] ?? null) {
            $q->whereLinkId($f['link']);
        }
        if ($f['suspect'] ?? false) {
            $q->whereSuspicious(true);
        }

        return $this->dates($q, $f, 'responses.created_at');
    }

    public static function word($n)
    {
        return $n % 100 >= 11 && $n % 100 <= 14 ? 'ответов' : match ($n % 10) {
            1 => 'ответ',2,3,4 => 'ответа',default => 'ответов'
        };
    }

    public static function percentages($counts, $total, $single = true)
    {
        $values = [];
        $rest = [];
        foreach ($counts as $i => $n) {
            $values[$i] = ! $total ? 0 : ($single ? intdiv(100 * $n, $total) : (int) round(100 * $n / $total));
            $rest[$i] = $total ? 100 * $n % $total : 0;
        }
        if ($total && $single) {
            arsort($rest);
            foreach (array_slice(array_keys($rest), 0, 100 - array_sum($values)) as $key) {
                $values[$key]++;
            }
        }

        return $values;
    }

    public function stats(Poll $p, $f = [])
    {
        $p->load('questions.options');
        $r = $this->query($p, $f)->whereExcluded(false);
        $total = $r->count();
        $a = DB::table('answers')->whereIn('response_id', $r->select('id'));
        $counts = (clone $a)->whereNotNull('value')->selectRaw('question_id,count(*) as n')->groupBy('question_id')->pluck('n', 'question_id');
        $choices = (clone $a)->join('choices', 'answers.id', '=', 'answer_id')->selectRaw('option_id,count(*) as n')->groupBy('option_id')->pluck('n', 'option_id');
        $answered = (clone $a)->join('choices', 'answers.id', '=', 'answer_id')->selectRaw('question_id,count(distinct answer_id) as n')->groupBy('question_id')->pluck('n', 'question_id');
        $scale = (clone $a)->whereIn('question_id', $p->questions->where('type', 'scale')->modelKeys())->whereNotNull('value')->selectRaw('question_id,value,count(*) as n')->groupBy('question_id', 'value')->get()->groupBy('question_id');
        $recent = (clone $a)->join('responses', 'response_id', '=', 'responses.id')->whereNotNull('value')->whereIn('question_id', $p->questions->where('type', 'text')->modelKeys())->selectRaw('question_id,value,row_number() over(partition by question_id order by responses.created_at desc,answers.id desc) as rn');
        $text = DB::query()->fromSub($recent, 'ranked')->where('rn', '<=', 10)->orderBy('rn')->get()->groupBy('question_id');
        $out = [];
        foreach ($p->questions as $q) {
            $n = $answered[$q->id] ?? $counts[$q->id] ?? 0;
            $row = $q->only('id', 'type', 'text') + ['answered' => $n];
            if (! $q->required) {
                $row['skipped'] = $total - $n;
            }
            if ($q->type === 'text') {
                $row['latest'] = ($text[$q->id] ?? collect())->pluck('value')->all();
            } elseif ($q->type === 'scale') {
                $d = array_fill(1, $q->scale_max, 0);
                $sum = 0;
                foreach ($scale[$q->id] ?? [] as $v) {
                    $d[$v->value] = $v->n;
                    $sum += $v->value * $v->n;
                }
                $middle = function ($index) use ($d) {
                    foreach ($d as $k => $v) {
                        if (($index -= $v) < 0) {
                            return $k;
                        }
                    }
                };
                $row += ['average' => $n ? round($sum / $n, 2) : null, 'median' => $n ? ($middle(intdiv($n - 1, 2)) + $middle(intdiv($n, 2))) / 2 : null, 'distribution' => $d];
            } else {
                $c = $q->options->map(fn ($o) => $choices[$o->id] ?? 0)->all();
                $pct = self::percentages($c, $n, $q->type === 'single');
                foreach ($q->options as $i => $o) {
                    $row['options'][] = $o->only('id', 'text') + ['count' => $c[$i], 'percent' => $pct[$i]];
                }
            }
            $out[] = $row;
        }

        return ['poll' => $p->only('id', 'title', 'status') + ['responses_count' => $total], 'questions' => $out];
    }

    public function export(Poll $p, $f)
    {
        $ids = $p->questions->modelKeys();

        return response()->streamDownload(function () use ($p, $f, $ids) {
            $fp = fopen('php://output', 'w');
            fwrite($fp, "\xEF\xBB\xBF");
            $write = fn ($fields) => fputcsv($fp, array_map(fn ($s) => preg_match('/^[=+@\-\t\r]/u', (string) $s) ? "'".$s : $s, $fields), ';', '"', '');
            $write(array_merge(['ID', 'Время Алматы', 'Ссылка', 'IP', 'Браузер', 'Время', 'Подозрительное', 'Исключено'], array_map(fn ($id) => "Вопрос №$id", $ids)));
            foreach ($this->query($p, $f)->with('answers.options', 'link')->lazyById(50) as $r) {
                $a = $r->answers->keyBy('question_id');
                $line = [$r->id, PollService::local($r->created_at), $r->link->name.' / '.$r->link->code.($r->link->trashed() ? ' (удалена)' : ''), $r->ip, $r->agent, $r->time(), $r->suspicious, $r->excluded];
                foreach ($ids as $id) {
                    $line[] = isset($a[$id]) ? $a[$id]->question.' — '.$a[$id]->display() : '';
                }
                $write($line);
            }fclose($fp);
        }, "poll-$p->id.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
