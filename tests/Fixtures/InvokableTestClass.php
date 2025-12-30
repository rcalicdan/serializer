<?php

namespace Tests\Fixtures;

class InvokableTestClass
{
    public function __invoke(): string
    {
        return 'invoked';
    }
}
