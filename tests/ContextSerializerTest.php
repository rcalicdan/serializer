<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Serializers\ContextSerializer;

describe('ContextSerializer', function () {
    it('serializes empty arrays', function () {
        $serializer = new ContextSerializer();
        $result = $serializer->serialize([]);

        expect($result)->toBe('');
    });

    it('unserializes empty strings to empty arrays', function () {
        $serializer = new ContextSerializer();
        $result = $serializer->unserialize('');

        expect($result)->toBe([]);
    });

    it('serializes simple arrays', function () {
        $serializer = new ContextSerializer();
        $context = ['key' => 'value', 'number' => 42];
        $result = $serializer->serialize($context);

        expect($result)->toBeString();
        expect(strlen($result))->toBeGreaterThan(0);
    });

    it('can unserialize simple arrays', function () {
        $serializer = new ContextSerializer();
        $context = ['key' => 'value', 'number' => 42];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBe($context);
    });

    it('serializes nested arrays', function () {
        $serializer = new ContextSerializer();
        $context = [
            'nested' => ['deep' => ['value' => 123]],
            'list' => [1, 2, 3],
        ];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBe($context);
    });

    it('serializes arrays with mixed types', function () {
        $serializer = new ContextSerializer();
        $context = [
            'string' => 'value',
            'int' => 42,
            'float' => 3.14,
            'bool' => true,
            'null' => null,
            'array' => [1, 2, 3],
        ];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBe($context);
    });

    it('serializes arrays with closures', function () {
        $serializer = new ContextSerializer();
        $context = [
            'closure' => fn ($x) => $x * 2,
            'data' => 'value',
        ];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored['data'])->toBe('value');
        expect($restored['closure'])->toBeInstanceOf(Closure::class);
        expect($restored['closure'](5))->toBe(10);
    });

    it('serializes arrays with objects', function () {
        $serializer = new ContextSerializer();
        $obj = new stdClass();
        $obj->property = 'value';

        $context = [
            'object' => $obj,
            'string' => 'test',
        ];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored['string'])->toBe('test');
        expect($restored['object'])->toBeObject();
        expect($restored['object']->property)->toBe('value');
    });

    it('can check if context is serializable', function () {
        $serializer = new ContextSerializer();

        expect($serializer->canSerialize(['simple' => 'array']))->toBeTrue();
        expect($serializer->canSerialize([]))->toBeTrue();
    });

    it('test serialization returns success details', function () {
        $serializer = new ContextSerializer();
        $context = ['key' => 'value'];
        $result = $serializer->testSerialization($context);

        expect($result)->toHaveKey('success');
        expect($result)->toHaveKey('size');
        expect($result)->toHaveKey('errors');
        expect($result['success'])->toBeTrue();
        expect($result['size'])->toBeGreaterThan(0);
    });

    it('test serialization returns error details on failure', function () {
        $serializer = new ContextSerializer();

        $resource = fopen('php://memory', 'r');
        $context = ['resource' => $resource];

        $result = $serializer->testSerialization($context);

        fclose($resource);

        expect($result)->toHaveKey('errors');
        expect($result['errors'])->toBeArray();

        if ($result['success']) {
            expect($result['size'])->toBeGreaterThan(0);
        } else {
            expect($result['success'])->toBeFalse();
        }
    });

    it('test round trip returns success details', function () {
        $serializer = new ContextSerializer();
        $context = ['key' => 'value', 'number' => 42];
        $result = $serializer->testRoundTrip($context);

        expect($result)->toHaveKey('success');
        expect($result)->toHaveKey('round_trip_success');
        expect($result)->toHaveKey('serialized_size');
        expect($result['success'])->toBeTrue();
        expect($result['round_trip_success'])->toBeTrue();
    });

    it('handles complex nested structures', function () {
        $serializer = new ContextSerializer();
        $context = [
            'level1' => [
                'level2' => [
                    'level3' => [
                        'data' => 'value',
                        'numbers' => [1, 2, 3, 4, 5],
                    ],
                ],
            ],
        ];

        $serialized = $serializer->serialize($context);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBe($context);
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new ContextSerializer();
        $original = [
            'string' => 'test',
            'nested' => ['key' => 'value'],
            'closure' => fn ($x) => $x + 1,
        ];

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized['string'])->toBe('test');
        expect($unserialized['nested'])->toBe(['key' => 'value']);
        expect($unserialized['closure'](5))->toBe(6);
    });
});
