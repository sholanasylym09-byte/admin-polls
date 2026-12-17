<?php

namespace App\Services;

use App\Models\Link;
use App\Models\Poll;
use Illuminate\Validation\ValidationException;

class SubmissionService
{
    public function access($code, $lock = false)
    {
        $l = Link::withTrashed()->whereCode($code)->firstOrFail();
        $p = Poll::withTrashed()->when($lock, fn ($q) => $q->lockForUpdate())->findOrFail($l->poll_id);
        if ($lock) {
            $l = Link::withTrashed()->lockForUpdate()->findOrFail($l->id);
        }
        $l->setRelation('poll', $p);
        abort_if($p->status === 'draft', 404);
        abort_if($p->trashed() || $l->trashed(), 410, 'Опрос больше не доступен');
        abort_if(! $l->active || ($l->expires_at && $l->expires_at <= now()), 403, 'Ссылка недействительна');
        $early = $p->starts_at && $p->starts_at > now();
        abort_if($p->status === 'closed' || $early || ($p->ends_at && $p->ends_at <= now()), 403, 'Опрос не проводится'.($early ? ' · '.PollService::local($p->starts_at) : ''));
        abort_if($l->cap && $l->responses()->lockForUpdate()->count() >= $l->cap, 403, 'Лимит прохождений исчерпан');

        return $l;
    }

    public function validateAnswers($questions, $input)
    {
        $errors = [];
        $rows = [];
        $selected = [];
        if (array_diff(array_keys($input), $questions->modelKeys())) {
            $errors['answers'] = 'Неизвестный вопрос';
        }
        foreach ($questions as $q) {
            if ($q->condition_id && ! isset($selected[$q->condition_id])) {
                continue;
            }
            $v = $input[$q->id] ?? null;
            if (is_string($v)) {
                $v = trim($v);
            }
            $blank = $v === null || $v === '' || $v === [];
            $validId = fn ($x) => (is_int($x) || is_string($x)) && preg_match('/^[1-9][0-9]*$/D', (string) $x) && $q->options->containsStrict(fn ($o) => (string) $o->id === (string) $x);
            $ok = $blank ? ! $q->required : match ($q->type) {
                'single' => $validId($v),
                'multiple' => is_array($v) && array_is_list($v) && count($v) >= $q->min_choices && count($v) <= $q->max_choices && collect($v)->every($validId) && count(array_unique($v)) === count($v),
                'text' => is_string($v) && mb_strlen($v) <= 500,
                'scale' => (is_int($v) || is_string($v)) && in_array((string) $v, array_map('strval', range(1, $q->scale_max)), true)
            };
            if (! $ok) {
                $errors["answers.$q->id"] = 'Проверьте ответ и допустимое количество вариантов';

                continue;
            }
            if (! $blank && $q->type === 'single') {
                $selected[$v] = true;
            }
            $rows[] = [$q, $blank ? null : $v];
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return $rows;
    }

    public function persist(Link $l, $rows, $seconds, $nonce, $ip, $agent, $at)
    {
        $r = $l->responses()->create(['created_at' => $at, 'ip' => $ip, 'agent' => mb_substr($agent, 0, 2000), 'nonce' => $nonce, 'duration' => $seconds, 'suspicious' => $seconds < 2 * $l->poll->questions->count()]);
        foreach ($rows as [$q,$v]) {
            $a = $r->answers()->create(['question_id' => $q->id, 'question' => $q->text, 'value' => in_array($q->type, ['text', 'scale']) ? $v : null]);
            foreach ($q->options as $o) {
                if (in_array($o->id, (array) $v)) {
                    $a->options()->attach($o->id,['label' => $o->text]);
                }
            }
        }

        return $r;
    }
}
