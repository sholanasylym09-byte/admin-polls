<?php

namespace Tests\Unit;

use App\Services\Reports;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_russian_plural_forms(): void
    {
        foreach ([1 => 'ответ', 2 => 'ответа', 5 => 'ответов', 11 => 'ответов', 21 => 'ответ', 111 => 'ответов'] as $n => $word) {
            $this->assertSame($word, Reports::word($n));
        }
    }
}
