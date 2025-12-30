<?php

use Rcalicdan\Serializer\Serializers\InstanceMethodSerializer;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('InstanceMethodSerializer', function () {
    it('serialize instance method callbacks', function () {
        $serializer = new InstanceMethodSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['instance_method']))->toBeTrue();
    });

    it('cannot serialize non-instance-method callbacks', function () {
        $serializer = new InstanceMethodSerializer;

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
    });

    it('cannot serialize invalid method names', function () {
        $serializer = new InstanceMethodSerializer;
        $obj = new TestClass;

        expect($serializer->canSerialize([$obj, 'nonExistent']))->toBeFalse();
    });

    it('has priority of 70', function () {
        $serializer = new InstanceMethodSerializer;
        expect($serializer->getPriority())->toBe(70);
    });
});
