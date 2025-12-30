<?php

declare(strict_types=1);

namespace Tests\Fixtures;

class InvokableTestClass
{
    public function __invoke(): string
    {
        return 'invoked';
    }
}
