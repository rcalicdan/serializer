<?php

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\FallbackClosureSerializer;
use Tests\Fixtures\TestCallbacks;

describe('FallbackClosureSerializer', function () {
    it('can serialize closures', function () {
        $serializer = new FallbackClosureSerializer;
        $callbacks = TestCallbacks::getAll();

        expect($serializer->canSerialize($callbacks['closure']))->toBeTrue();
    });

    it('cannot serialize non-closures', function () {
        $serializer = new FallbackClosureSerializer;

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestCallbacks::class, 'customFunction']))->toBeFalse();
    });

    it('has lowest priority of 10', function () {
        $serializer = new FallbackClosureSerializer;
        expect($serializer->getPriority())->toBe(10);
    });

    it('attempts to extract closure source', function () {
        $serializer = new FallbackClosureSerializer;
        $closure = function ($x) {
            return $x * 2;
        };

        try {
            $result = $serializer->serialize($closure);
            expect($result)->toBeString();
            expect($result)->toContain('function');
        } catch (SerializationException $e) {
            expect($e->getMessage())->toContain('Could not extract closure source code');
        }
    });
});
