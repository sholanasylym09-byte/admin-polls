<?php

namespace App\Services;

use App\Models\Link;
use App\Models\Poll;
use Illuminate\Support\Facades\DB;

class FakeResponses
{
    public function __construct(private SubmissionService $submissions, private LinkService $links) {}

    public function generate(Poll $poll, int $count): void
    {
        $link = $this->links->create($poll, ['name' => 'Тестовые данные']);
        $link->active = false;
        $link->save();
        $size = max(1, min(250, intdiv(4000, max(1, $poll->questions->count()))));
        for ($offset = 0; $offset < $count; $offset += $size) {
            $length = min($size, $count - $offset);
            DB::transaction(fn () => $this->batch($poll, $link, $offset, $length));
        }
    }

    private function batch(Poll $poll, Link $link, int $offset, int $length): void
    {
        $rows = [];
        for ($i = 0; $i < $length; $i++) {
            $duration = random_int(1, 300);
            $rows[] = [
                'link_id' => $link->id, 'ip' => '127.0.0.1', 'agent' => 'Artisan',
                'duration' => $duration, 'created_at' => now(), 'nonce' => bin2hex(random_bytes(20)),
                'suspicious' => $duration < 2 * $poll->questions->count(),
            ];
        }
        DB::table('responses')->insert($rows);
        $ids = DB::table('responses')->whereIn('nonce', array_column($rows, 'nonce'))->pluck('id');
        $answers = $labels = [];
        foreach ($ids as $id) {
            $values = [];
            foreach ($poll->questions as $question) {
                $values[$question->id] = match ($question->type) {
                    'text' => 'Отзыв №'.($offset + 1),
                    'scale' => random_int(1, $question->scale_max),
                    'single' => $question->options->random()->id,
                    'multiple' => $question->options->random(random_int($question->min_choices, $question->max_choices))->modelKeys(),
                };
            }
            $offset++;
            foreach ($this->submissions->validateAnswers($poll->questions, $values) as [$q, $value]) {
                $answers[] = [
                    'response_id' => $id, 'question_id' => $q->id, 'question' => $q->text,
                    'value' => in_array($q->type, ['text', 'scale']) ? $value : null,
                ];
                foreach ($q->options as $option) {
                    if (in_array($option->id, (array) $value, true)) {
                        $labels[$id][$q->id][$option->id] = $option->text;
                    }
                }
            }
        }
        foreach (array_chunk($answers, 2000) as $part) {
            DB::table('answers')->insert($part);
        }
        $choices = [];
        foreach (DB::table('answers')->whereIn('response_id', $ids)->get(['id', 'response_id', 'question_id']) as $answer) {
            foreach ($labels[$answer->response_id][$answer->question_id] ?? [] as $option => $label) {
                $choices[] = ['answer_id' => $answer->id, 'option_id' => $option, 'label' => $label];
            }
        }
        foreach (array_chunk($choices, 2000) as $part) {
            DB::table('choices')->insert($part);
        }
        $link->increment('visits', $length);
    }
}