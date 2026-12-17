<?php

use App\Models\Poll;
use App\Services\FakeResponses;
use Illuminate\Support\Facades\Artisan;

Artisan::command('polls:fake-responses {poll} {count}', function () {
    $poll = Poll::with('questions.options')->findOrFail($this->argument('poll'));
    $count = filter_var($this->argument('count'), FILTER_VALIDATE_INT);
    if ($count < 1) {
        $this->error('Количество должно быть положительным целым числом.');
        return 1;
    }

    app(FakeResponses::class)->generate($poll, $count);
    $this->info("Создано прохождений — $count");
});