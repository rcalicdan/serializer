<?php

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\StringFunctionSerializer;
use Tests\Fixtures\TestCallbacks;

describe('StringFunctionSerializer', function () {
    it('can serialize string function callbacks', function () {
        $serializer = new StringFunctionSerializer;

        expect($serializer->canSerialize('strlen'))->toBeTrue();
        expect($serializer->canSerialize('array_map'))->toBeTrue();
        expect($serializer->canSerialize('count'))->toBeTrue();
    });

    it('cannot serialize non-string callbacks', function () {
        $serializer = new StringFunctionSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['closure']))->toBeFalse();
        expect($serializer->canSerialize($callbacks['static_method']))->toBeFalse();
    });

    it('serializes string functions correctly', function () {
        $serializer = new StringFunctionSerializer;
        $result = $serializer->serialize('strlen');

        expect($result)->toBe("'strlen'");

        $callback = eval("return {$result};");
        expect($callback('test'))->toBe(4);
    });

    it('throws exception for non-existent function', function () {
        $serializer = new StringFunctionSerializer;
        $serializer->serialize('nonExistentFunction');
    })->throws(SerializationException::class);

    it('throws exception for non-string callback', function () {
        $serializer = new StringFunctionSerializer;
        $callbacks = TestCallbacks::getAll();

        $serializer->serialize($callbacks['closure']);
    })->throws(SerializationException::class);

    it('has priority of 100', function () {
        $serializer = new StringFunctionSerializer;
        expect($serializer->getPriority())->toBe(100);
    });
});
