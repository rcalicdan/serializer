<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Serializers\InstanceMethodSerializer;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('InstanceMethodSerializer', function () {
    it('serialize instance method callbacks', function () {
        $serializer = new InstanceMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['instance_method']))->toBeTrue();
    });

    it('cannot serialize non-instance-method callbacks', function () {
        $serializer = new InstanceMethodSerializer();

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
    });

    it('cannot serialize invalid method names', function () {
        $serializer = new InstanceMethodSerializer();
        $obj = new TestClass();

        expect($serializer->canSerialize([$obj, 'nonExistent']))->toBeFalse();
    });

    it('serializes instance method callbacks correctly', function () {
        $serializer = new InstanceMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        $result = $serializer->serialize($callbacks['instance_method']);

        expect($result)->toBeString();
        expect(strlen($result))->toBeGreaterThan(0);
    });

    it('can unserialize instance method callbacks correctly', function () {
        $serializer = new InstanceMethodSerializer();
        $callbacks = TestCallbacks::getAll();

        $serialized = $serializer->serialize($callbacks['instance_method']);
        $restoredCallback = $serializer->unserialize($serialized);

        expect($restoredCallback)->toBeArray();
        expect($restoredCallback)->toHaveCount(2);
        expect(is_object($restoredCallback[0]))->toBeTrue();
        expect(is_string($restoredCallback[1]))->toBeTrue();
        expect(is_callable($restoredCallback))->toBeTrue();
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new InstanceMethodSerializer();
        $obj = new TestClass();
        $original = [$obj, 'instanceMethod'];

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized)->toBeArray();
        expect(is_callable($unserialized))->toBeTrue();
        expect($unserialized())->toBe($original());
    });

    it('has priority of 70', function () {
        $serializer = new InstanceMethodSerializer();
        expect($serializer->getPriority())->toBe(70);
    });
});
