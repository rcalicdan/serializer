<?php

declare(strict_types=1);

namespace Tests\Fixtures;

class NonSerializableObject
{
    private $resource;

    public function __construct()
    {
        $this->resource = fopen('php://memory', 'r');
    }
}
