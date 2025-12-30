<?php

declare(strict_types=1);

use Rcalicdan\Serializer\CallbackSerializer;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('CallbackSerializer (Facade)', function () {
    beforeEach(function () {
        CallbackSerializer::reset();
    });

    it('serializes string function callbacks', function () {
        $result = CallbackSerializer::serialize('strlen');

        expect($result)->toBe('strlen');
    });

    it('unserializes string function callbacks', function () {
        $serialized = CallbackSerializer::serialize('strlen');
        $callback = CallbackSerializer::unserialize($serialized);

        expect($callback)->toBe('strlen');
        expect(is_callable($callback))->toBeTrue();
        expect($callback('test'))->toBe(4);
    });

    it('serializes static method callbacks', function () {
        $callbacks = TestCallbacks::getAll();
        $result = CallbackSerializer::serialize($callbacks['static_method']);

        expect($result)->toContain(TestClass::class);
        expect($result)->toContain('staticMethod');
    });

    it('unserializes static method callbacks', function () {
        $callbacks = TestCallbacks::getAll();

        $serialized = CallbackSerializer::serialize($callbacks['static_method']);
        $callback = CallbackSerializer::unserialize($serialized);

        expect($callback)->toBeArray();
        expect(is_callable($callback))->toBeTrue();
        expect($callback())->toBe('static');
    });

    it('checks if callback can be serialized', function () {
        $callbacks = TestCallbacks::getAll();

        expect(CallbackSerializer::canSerialize('strlen'))->toBeTrue();
        expect(CallbackSerializer::canSerialize($callbacks['static_method']))->toBeTrue();
    });

    it('serializes context data', function () {
        $context = ['key' => 'value'];
        $result = CallbackSerializer::serializeContext($context);

        expect($result)->toBeString();
    });

    it('unserializes context data', function () {
        $context = ['key' => 'value', 'number' => 42];

        $serialized = CallbackSerializer::serializeContext($context);
        $restored = CallbackSerializer::unserializeContext($serialized);

        expect($restored)->toBe($context);
    });

    it('checks if context can be serialized', function () {
        expect(CallbackSerializer::canSerializeContext(['simple' => 'data']))->toBeTrue();
        expect(CallbackSerializer::canSerializeContext([]))->toBeTrue();
    });

    it('serializes closures', function () {
        $closure = fn ($x) => $x * 2;

        $serialized = CallbackSerializer::serialize($closure);
        $unserialized = CallbackSerializer::unserialize($serialized);

        expect($unserialized)->toBeInstanceOf(Closure::class);
        expect($unserialized(5))->toBe(10);
    });

    it('serializes instance methods', function () {
        $callbacks = TestCallbacks::getAll();

        $serialized = CallbackSerializer::serialize($callbacks['instance_method']);
        $unserialized = CallbackSerializer::unserialize($serialized);

        expect($unserialized)->toBeArray();
        expect(is_callable($unserialized))->toBeTrue();
    });

    it('can add custom serializers', function () {
        $customSerializer = new class () implements CallbackSerializerInterface {
            public function canSerialize(mixed $callback): bool
            {
                return false;
            }

            public function serialize(mixed $callback): string
            {
                return '';
            }

            public function unserialize(string $serialized): mixed
            {
                return fn () => null;
            }

            public function getPriority(): int
            {
                return 999;
            }
        };

        CallbackSerializer::addSerializer($customSerializer);
        $info = CallbackSerializer::getSerializerInfo();

        expect($info[0]['priority'])->toBe(999);
    });

    it('provides serializer information', function () {
        $info = CallbackSerializer::getSerializerInfo();

        expect($info)->toBeArray();

        foreach ($info as $serializerInfo) {
            expect($serializerInfo)->toHaveKeys(['class', 'name', 'priority']);
            expect($serializerInfo['priority'])->toBeInt();
        }
    });

    it('uses highest priority serializer first', function () {
        $highPriorityUsed = false;

        $highPrioritySerializer = new class ($highPriorityUsed) implements CallbackSerializerInterface {
            private $flag;

            public function __construct(&$flag)
            {
                $this->flag = &$flag;
            }

            public function canSerialize(mixed $callback): bool
            {
                return is_string($callback) && $callback === 'strlen';
            }

            public function serialize(mixed $callback): string
            {
                $this->flag = true;

                return 'custom_strlen';
            }

            public function unserialize(string $serialized): mixed
            {
                return 'strlen';
            }

            public function getPriority(): int
            {
                return 1000;
            }
        };

        CallbackSerializer::addSerializer($highPrioritySerializer);
        $result = CallbackSerializer::serialize('strlen');

        expect($result)->toBe('custom_strlen');
        expect($highPriorityUsed)->toBeTrue();
    });

    it('can round-trip callbacks', function () {
        $callbacks = TestCallbacks::getAll();

        $serialized = CallbackSerializer::serialize('strlen');
        $unserialized = CallbackSerializer::unserialize($serialized);
        expect($unserialized('test'))->toBe(4);

        $serialized = CallbackSerializer::serialize($callbacks['static_method']);
        $unserialized = CallbackSerializer::unserialize($serialized);
        expect($unserialized())->toBe('static');
    });

    it('can round-trip context', function () {
        $original = [
            'string' => 'value',
            'number' => 42,
            'nested' => ['key' => 'value'],
        ];

        $serialized = CallbackSerializer::serializeContext($original);
        $unserialized = CallbackSerializer::unserializeContext($serialized);

        expect($unserialized)->toBe($original);
    });

    it('reuses the same manager instance (singleton)', function () {
        CallbackSerializer::serialize('strlen');
        $info1 = CallbackSerializer::getSerializerInfo();

        CallbackSerializer::serialize('count');
        $info2 = CallbackSerializer::getSerializerInfo();

        expect($info1)->toBe($info2);
    });

    it('resets the singleton instance', function () {
        $customSerializer = new class () implements CallbackSerializerInterface {
            public function canSerialize(mixed $callback): bool
            {
                return false;
            }

            public function serialize(mixed $callback): string
            {
                return '';
            }

            public function unserialize(string $serialized): mixed
            {
                return fn () => null;
            }

            public function getPriority(): int
            {
                return 999;
            }
        };

        CallbackSerializer::addSerializer($customSerializer);
        $infoBefore = CallbackSerializer::getSerializerInfo();

        CallbackSerializer::reset();
        $infoAfter = CallbackSerializer::getSerializerInfo();

        expect(count($infoBefore))->toBeGreaterThan(count($infoAfter));
    });

    it('handles closures with captured variables', function () {
        $multiplier = 3;
        $closure = fn ($x) => $x * $multiplier;

        $serialized = CallbackSerializer::serialize($closure);
        $unserialized = CallbackSerializer::unserialize($serialized);

        expect($unserialized(5))->toBe(15);
    });

    it('handles empty context arrays', function () {
        $context = [];
        $serialized = CallbackSerializer::serializeContext($context);
        $unserialized = CallbackSerializer::unserializeContext($serialized);

        expect($unserialized)->toBe([]);
    });

    it('maintains isolation between tests', function () {
        $info = CallbackSerializer::getSerializerInfo();

        $names = array_column($info, 'name');
        expect($names)->toContain('StringFunctionSerializer');
        expect($names)->toContain('StaticMethodSerializer');
        expect($names)->toContain('InstanceMethodSerializer');
        expect($names)->toContain('ClosureSerializer');
        expect($names)->toContain('AnonymousClassSerializer');
        expect($names)->toContain('InvokableObjectSerializer');
    });

    it('serializes different callback types consistently', function () {
        $callbacks = TestCallbacks::getAll();

        $result1 = CallbackSerializer::serialize('strlen');
        expect($result1)->toBeString();

        $result2 = CallbackSerializer::serialize($callbacks['static_method']);
        expect($result2)->toBeString();

        $result3 = CallbackSerializer::serialize($callbacks['instance_method']);
        expect($result3)->toBeString();

        $result4 = CallbackSerializer::serialize(fn ($x) => $x);
        expect($result4)->toBeString();
    });
});
