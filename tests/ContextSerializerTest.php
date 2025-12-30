<?php

use Rcalicdan\Serializer\Serializers\ContextSerializer;

describe('ContextSerializer', function () {
    it('serializes empty arrays', function () {
        $serializer = new ContextSerializer;
        $result = $serializer->serialize([]);

        expect($result)->toBe('[]');
    });

    it('serializes simple arrays', function () {
        $serializer = new ContextSerializer;
        $context = ['key' => 'value', 'number' => 42];
        $result = $serializer->serialize($context);

        expect($result)->toBeString();
        $restored = eval("return {$result};");
        expect($restored)->toBe($context);
    });

    it('serializes nested arrays', function () {
        $serializer = new ContextSerializer;
        $context = [
            'nested' => ['deep' => ['value' => 123]],
            'list' => [1, 2, 3],
        ];

        $result = $serializer->serialize($context);
        $restored = eval("return {$result};");
        expect($restored)->toBe($context);
    });

    it('serializes arrays with mixed types', function () {
        $serializer = new ContextSerializer;
        $context = [
            'string' => 'value',
            'int' => 42,
            'float' => 3.14,
            'bool' => true,
            'null' => null,
            'array' => [1, 2, 3],
        ];

        $result = $serializer->serialize($context);
        $restored = eval("return {$result};");
        expect($restored)->toBe($context);
    });

    it('can check if context is serializable', function () {
        $serializer = new ContextSerializer;

        expect($serializer->canSerialize(['simple' => 'array']))->toBeTrue();
        expect($serializer->canSerialize([]))->toBeTrue();
    });

    it('test serialization returns error details on failure', function () {
        $serializer = new ContextSerializer;
        $context = ['resource' => fopen('php://memory', 'r')];
        $result = $serializer->testSerialization($context);

        expect($result)->toHaveKey('errors');
        expect($result['errors'])->toBeArray();
    });

    it('handles complex nested structures', function () {
        $serializer = new ContextSerializer;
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

        $result = $serializer->serialize($context);
        $restored = eval("return {$result};");
        expect($restored)->toBe($context);
    });
});
