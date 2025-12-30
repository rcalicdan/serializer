<?php

declare(strict_types=1);

namespace Tests\Fixtures;

class TestClass
{
    public static function staticMethod(): string
    {
        return 'static';
    }

    public function instanceMethod(): string
    {
        return 'instance';
    }
}
