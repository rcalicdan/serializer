<?php

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\StaticMethodSerializer;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('StaticMethodSerializer', function () {
    it('can serialize static method callbacks', function () {
        $serializer = new StaticMethodSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['static_method']))->toBeTrue();
    });

    it('cannot serialize invalid static methods', function () {
        $serializer = new StaticMethodSerializer;

        expect($serializer->canSerialize(['NonExistent', 'method']))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'nonExistent']))->toBeFalse();
        expect($serializer->canSerialize('strlen'))->toBeFalse();
    });

    it('cannot serialize instance methods', function () {
        $serializer = new StaticMethodSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['instance_method']))->toBeFalse();
    });

    it('serializes static methods correctly', function () {
        $serializer = new StaticMethodSerializer;
        $callbacks = TestCallbacks::getAll();
        $result = $serializer->serialize($callbacks['static_method']);

        expect($result)->toContain(TestClass::class);
        expect($result)->toContain('staticMethod');

        $restoredCallback = eval("return {$result};");
        expect($restoredCallback())->toBe('static');
    });

    it('throws exception for invalid callback', function () {
        $serializer = new StaticMethodSerializer;
        $serializer->serialize('strlen');
    })->throws(SerializationException::class);

    it('has priority of 90', function () {
        $serializer = new StaticMethodSerializer;
        expect($serializer->getPriority())->toBe(90);
    });
});
