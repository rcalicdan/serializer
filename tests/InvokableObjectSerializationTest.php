<?php

use Rcalicdan\Serializer\Serializers\InvokableObjectSerializer;
use Tests\Fixtures\InvokableTestClass;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('InvokableObjectSerializer', function () {
    it('can serialize invokable objects when opis/closure is available', function () {
        $serializer = new InvokableObjectSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['invokable']))->toBeTrue();
    });

    it('cannot serialize non-invokable objects', function () {
        $serializer = new InvokableObjectSerializer;
        $obj = new TestClass;

        expect($serializer->canSerialize($obj))->toBeFalse();
    });

    it('cannot serialize non-objects', function () {
        $serializer = new InvokableObjectSerializer;

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
    });

    it('serializes invokable objects correctly when available', function () {
        $serializer = new InvokableObjectSerializer;
        $invokable = new InvokableTestClass;
        $result = $serializer->serialize($invokable);

        expect($result)->toContain('unserialize');

        $restoredCallback = eval("return {$result};");
        expect($restoredCallback())->toBe('invoked');
    });

    it('has priority of 60', function () {
        $serializer = new InvokableObjectSerializer;
        expect($serializer->getPriority())->toBe(60);
    });
});
