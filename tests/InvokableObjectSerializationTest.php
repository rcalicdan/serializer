<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Serializers\InvokableObjectSerializer;
use Tests\Fixtures\InvokableTestClass;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('InvokableObjectSerializer', function () {
    it('can serialize invokable objects when opis/closure is available', function () {
        $serializer = new InvokableObjectSerializer();
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['invokable']))->toBeTrue();
    });

    it('cannot serialize non-invokable objects', function () {
        $serializer = new InvokableObjectSerializer();
        $obj = new TestClass();

        expect($serializer->canSerialize($obj))->toBeFalse();
    });

    it('cannot serialize non-objects', function () {
        $serializer = new InvokableObjectSerializer();

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
    });

    it('serializes invokable objects correctly', function () {
        $serializer = new InvokableObjectSerializer();
        $invokable = new InvokableTestClass();
        $result = $serializer->serialize($invokable);

        expect($result)->toBeString();
        expect(strlen($result))->toBeGreaterThan(0);
    });

    it('can unserialize invokable objects correctly', function () {
        $serializer = new InvokableObjectSerializer();
        $invokable = new InvokableTestClass();

        $serialized = $serializer->serialize($invokable);
        $restoredCallback = $serializer->unserialize($serialized);

        expect($restoredCallback)->toBeInstanceOf(InvokableTestClass::class);
        expect(is_callable($restoredCallback))->toBeTrue();
        expect($restoredCallback())->toBe('invoked');
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new InvokableObjectSerializer();
        $original = new InvokableTestClass();

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized)->toBeInstanceOf(InvokableTestClass::class);
        expect($unserialized())->toBe($original());
        expect(is_callable($unserialized))->toBeTrue();
    });

    it('preserves invokable object state', function () {
        $serializer = new InvokableObjectSerializer();
        $invokable = new InvokableTestClass();

        $serialized = $serializer->serialize($invokable);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized())->toBe('invoked');
    });

    it('has priority of 60', function () {
        $serializer = new InvokableObjectSerializer();
        expect($serializer->getPriority())->toBe(60);
    });
});
