<?php

declare(strict_types=1);

namespace Tests\Fixtures;

class TestCallbacks
{
    public static function getAll(): array
    {
        return [
            'string_function' => 'strlen',
            'custom_function' => [self::class, 'customFunction'],
            'static_method' => [TestClass::class, 'staticMethod'],
            'instance_method' => [new TestClass(), 'instanceMethod'],
            'closure' => fn ($x) => $x * 2,
            'closure_with_use' => (function () {
                $value = 42;

                return fn ($x) => $x + $value;
            })(),
            'invokable' => new InvokableTestClass(),
        ];
    }

    public static function customFunction(): string
    {
        return 'test';
    }
}
