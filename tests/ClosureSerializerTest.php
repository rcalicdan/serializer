<?php

use Rcalicdan\Serializer\Serializers\ClosureSerializer;
use Tests\Fixtures\TestCallbacks;

describe('ClosureSerializer', function () {
    it('serialize closures', function () {
        $serializer = new ClosureSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['closure']))->toBeTrue();
        expect($serializer->canSerialize($callbacks['closure_with_use']))->toBeTrue();
    });

    it('cannot serialize non-closure callbacks', function () {
        $serializer = new ClosureSerializer;

        expect($serializer->canSerialize('strlen'))->toBeFalse();
    });

    it('serializes complex closures', function () {
        if (! function_exists('Opis\\Closure\\serialize')) {
            expect(true)->toBeTrue();

            return;
        }

        $serializer = new ClosureSerializer;
        $closure = fn ($x) => $x * 2;
        $result = $serializer->serialize($closure);

        expect($result)->toContain('Opis\\Closure\\unserialize');

        $restoredCallback = eval("return {$result};");
        expect($restoredCallback(5))->toBe(10);
    });

    it('has priority of 80', function () {
        $serializer = new ClosureSerializer;
        expect($serializer->getPriority())->toBe(80);
    });
});
