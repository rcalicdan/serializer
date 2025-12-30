<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Serializers\ClosureSerializer;
use Tests\Fixtures\TestCallbacks;

describe('ClosureSerializer', function () {
    it('serialize closures', function () {
        $serializer = new ClosureSerializer();
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['closure']))->toBeTrue();
        expect($serializer->canSerialize($callbacks['closure_with_use']))->toBeTrue();
    });

    it('cannot serialize non-closure callbacks', function () {
        $serializer = new ClosureSerializer();

        expect($serializer->canSerialize('strlen'))->toBeFalse();
    });

    it('serializes closures correctly', function () {
        $serializer = new ClosureSerializer();
        $closure = fn ($x) => $x * 2;
        $result = $serializer->serialize($closure);

        expect($result)->toBeString();
        expect(strlen($result))->toBeGreaterThan(0);
    });

    it('can unserialize closures correctly', function () {
        $serializer = new ClosureSerializer();
        $closure = fn ($x) => $x * 2;

        $serialized = $serializer->serialize($closure);
        $restoredCallback = $serializer->unserialize($serialized);

        expect($restoredCallback)->toBeInstanceOf(Closure::class);
        expect(is_callable($restoredCallback))->toBeTrue();
        expect($restoredCallback(5))->toBe(10);
    });

    it('can serialize closures with use variables', function () {
        $serializer = new ClosureSerializer();
        $multiplier = 3;
        $closure = fn ($x) => $x * $multiplier;

        $serialized = $serializer->serialize($closure);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized(5))->toBe(15);
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new ClosureSerializer();
        $original = fn ($x, $y) => $x + $y;

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized)->toBeInstanceOf(Closure::class);
        expect($unserialized(3, 7))->toBe(10);
    });

    it('has priority of 80', function () {
        $serializer = new ClosureSerializer();
        expect($serializer->getPriority())->toBe(80);
    });
});
