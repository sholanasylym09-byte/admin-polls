<?php
namespace Tests\Unit;
class ExampleTest extends \PHPUnit\Framework\TestCase{
function test_russian_plural_forms():void{
foreach([1=>'ответ',2=>'ответа',5=>'ответов',11=>'ответов',21=>'ответ',111=>'ответов'] as $n=>$word)$this->assertSame($word,\App\Services\Reports::word($n));
}
}