<?php

use App\Models\Poll;
use App\Services\LinkService;
use App\Services\SubmissionService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('polls:fake-responses {poll} {count}', function () {
    $p = Poll::with('questions.options')->findOrFail($this->argument('poll'));
    $count = (int) $this->argument('count');
    if ($count < 1) {
        return 1;
    }
    $l = app(LinkService::class)->create($p, ['name' => 'Тестовые данные']);
    $l->setRelation('poll', $p);
    $s = app(SubmissionService::class);
    for ($i = 0; $i < $count; $i += 200) {
        DB::transaction(function () use ($i, $count, $s, $p, $l) {
            for ($j = $i; $j < min($i + 200, $count); $j++) {
                $values = [];
                foreach ($p->questions as $q) {
                    $values[$q->id] = match ($q->type) {
                        'text' => 'Отзыв №'.($j + 1),'scale' => random_int(1, $q->scale_max),'single' => $q->options->random()->id,'multiple' => $q->options->random(random_int($q->min_choices, $q->max_choices))->modelKeys()
                    };
                }
                $s->persist($l, $s->validateAnswers($p->questions, $values), random_int(1, 300), bin2hex(random_bytes(20)), '127.0.0.1', 'Artisan', now());
            }
        });
    }
    $l->visits = $count;
    $l->active = false;
    $l->save();
});
