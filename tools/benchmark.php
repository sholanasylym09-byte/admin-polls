<?php

use App\Models\Category;
use App\Models\Poll;
use App\Services\LinkService;
use App\Services\PollService;
use App\Services\Reports;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (DB::connection()->getDatabaseName() !== 'adminp_test') {
    exit("Требуется база adminp_test\n");
}
DB::beginTransaction();
try {
    $c = Category::create(['title' => uniqid('Bench')]);
    $p = app(PollService::class)->save(new Poll, [
        'title' => 'Тест нагрузки', 'description' => '20 шкал', 'category_id' => $c->id,
        'questions' => array_fill(0, 20, ['text' => 'Оценка', 'type' => 'scale', 'scale_max' => 5])]);
    $l = app(LinkService::class)->create($p, ['name' => 'Тест']);
    for ($i = 0; $i < 50; $i++) {
        $batch = [];
        for ($j = 0; $j < 1000; $j++) {
            $batch[] = ['link_id' => $l->id, 'ip' => '127.0.0.1', 'agent' => 'test', 'nonce' => bin2hex(random_bytes(20)), 'created_at' => now(), 'duration' => 90, 'suspicious' => 0];
        }
        DB::table('responses')->insert($batch);
        if ($i === 9) {
            DB::insert('INSERT INTO answers (response_id,question_id,question,value) SELECT r.id,q.id,q.text,1+MOD(r.id,5) FROM responses r CROSS JOIN questions q WHERE r.link_id=? AND q.poll_id=?', [$l->id, $p->id]);
            DB::enableQueryLog();
            $stats = app(Reports::class)->stats($p);
            echo 'SQL: '.count(DB::getQueryLog()).' / questions: '.count($stats['questions']).' / responses: '.$stats['poll']['responses_count'].PHP_EOL;
            DB::disableQueryLog();
        }
    }
    DB::insert('INSERT INTO answers (response_id,question_id,question,value) SELECT r.id,q.id,q.text,1+MOD(r.id,5) FROM responses r CROSS JOIN questions q WHERE r.link_id=? AND q.poll_id=? AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.response_id=r.id)', [$l->id, $p->id]);
    $lines = 0;
    ob_start(function ($chunk) use (&$lines) {
        $lines += substr_count($chunk, "\n");

        return '';
    }, 8192);
    app(Reports::class)->export($p, [])->sendContent();
    ob_end_flush();
    echo "CSV lines: $lines / peak MiB: ".(memory_get_peak_usage(true) / 1048576).PHP_EOL;
    if ($lines !== 50001) {
        throw new RuntimeException('Неполная выгрузка');
    }
} finally {
    DB::rollBack();
}
