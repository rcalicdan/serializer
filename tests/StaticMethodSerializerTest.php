<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\StaticMethodSerializer;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('StaticMethodSerializer', function () {
    it('can serialize static method callbacks', function () {
        $serializer = new StaticMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['static_method']))->toBeTrue();
    });

    it('cannot serialize invalid static methods', function () {
        $serializer = new StaticMethodSerializer();

        expect($serializer->canSerialize(['NonExistent', 'method']))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'nonExistent']))->toBeFalse();
        expect($serializer->canSerialize('strlen'))->toBeFalse();
    });

    it('cannot serialize instance methods', function () {
        $serializer = new StaticMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['instance_method']))->toBeFalse();
    });

    it('serializes static methods correctly', function () {
        $serializer = new StaticMethodSerializer();
        $callbacks = TestCallbacks::getAll();
        $result = $serializer->serialize($callbacks['static_method']);

        expect($result)->toContain(TestClass::class);
        expect($result)->toContain('staticMethod');
        expect($result)->toBe(TestClass::class.'::staticMethod');
    });

    it('can unserialize static methods correctly', function () {
        $serializer = new StaticMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        $serialized = $serializer->serialize($callbacks['static_method']);
        $restoredCallback = $serializer->unserialize($serialized);

        expect($restoredCallback)->toBeArray();
        expect($restoredCallback[0])->toBe(TestClass::class);
        expect($restoredCallback[1])->toBe('staticMethod');
        expect($restoredCallback())->toBe('static');
    });

    it('throws exception when unserializing non-existent class', function () {
        $serializer = new StaticMethodSerializer();
        $serializer->unserialize('NonExistentClass::method');
    })->throws(SerializationException::class);

    it('throws exception when unserializing non-existent method', function () {
        $serializer = new StaticMethodSerializer();
        $serializer->unserialize(TestClass::class.'::nonExistentMethod');
    })->throws(SerializationException::class);

    it('throws exception when unserializing invalid format', function () {
        $serializer = new StaticMethodSerializer();
        $serializer->unserialize('InvalidFormat');
    })->throws(SerializationException::class);

    it('throws exception for invalid callback', function () {
        $serializer = new StaticMethodSerializer();
        $serializer->serialize('strlen');
    })->throws(SerializationException::class);

    it('has priority of 90', function () {
        $serializer = new StaticMethodSerializer();
        expect($serializer->getPriority())->toBe(90);
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new StaticMethodSerializer();
        $callbacks = TestCallbacks::getAll();
        $original = $callbacks['static_method'];

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized)->toEqual($original);
        expect(is_callable($unserialized))->toBeTrue();
    });
});
