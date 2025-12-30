<?php

declare(strict_types=1);

use Rcalicdan\Serializer\CallbackSerializationManager;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('CallbackSerializationManager', function () {
    it('registers default serializers', function () {
        $manager = new CallbackSerializationManager();
        $info = $manager->getSerializerInfo();

        expect($info)->toBeArray();
        expect(count($info))->toBeGreaterThan(0);

        $names = array_column($info, 'name');
        expect($names)->toContain('StringFunctionSerializer');
        expect($names)->toContain('StaticMethodSerializer');
        expect($names)->toContain('InstanceMethodSerializer');
        expect($names)->toContain('ClosureSerializer');
        expect($names)->toContain('AnonymousClassSerializer');
        expect($names)->toContain('InvokableObjectSerializer');
    });

    it('sorts serializers by priority', function () {
        $manager = new CallbackSerializationManager();
        $info = $manager->getSerializerInfo();
        $priorities = array_column($info, 'priority');

        $sortedPriorities = $priorities;
        rsort($sortedPriorities);
        expect($priorities)->toBe($sortedPriorities);
    });

    it('can add custom serializers', function () {
        $manager = new CallbackSerializationManager();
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

        $manager->addSerializer($customSerializer);
        $info = $manager->getSerializerInfo();

        expect($info[0]['priority'])->toBe(999);
    });

    it('serializes string function callbacks', function () {
        $manager = new CallbackSerializationManager();
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe('strlen');
    });

    it('unserializes string function callbacks', function () {
        $manager = new CallbackSerializationManager();
        $serialized = $manager->serializeCallback('strlen');
        $callback = $manager->unserializeCallback($serialized);

        expect($callback)->toBe('strlen');
        expect(is_callable($callback))->toBeTrue();
        expect($callback('test'))->toBe(4);
    });

    it('serializes static method callbacks', function () {
        $manager = new CallbackSerializationManager();
        $callbacks = TestCallbacks::getAll();
        $result = $manager->serializeCallback($callbacks['static_method']);

        expect($result)->toContain(TestClass::class);
        expect($result)->toContain('staticMethod');
    });

    it('unserializes static method callbacks', function () {
        $manager = new CallbackSerializationManager();
        $callbacks = TestCallbacks::getAll();

        $serialized = $manager->serializeCallback($callbacks['static_method']);
        $callback = $manager->unserializeCallback($serialized);

        expect($callback)->toBeArray();
        expect(is_callable($callback))->toBeTrue();
        expect($callback())->toBe('static');
    });

    it('checks if callback can be serialized', function () {
        $manager = new CallbackSerializationManager();
        $callbacks = TestCallbacks::getAll();

        expect($manager->canSerializeCallback('strlen'))->toBeTrue();
        expect($manager->canSerializeCallback($callbacks['static_method']))->toBeTrue();
    });

    it('serializes context data', function () {
        $manager = new CallbackSerializationManager();
        $context = ['key' => 'value'];
        $result = $manager->serializeContext($context);

        expect($result)->toBeString();
    });

    it('unserializes context data', function () {
        $manager = new CallbackSerializationManager();
        $context = ['key' => 'value', 'number' => 42];

        $serialized = $manager->serializeContext($context);
        $restored = $manager->unserializeContext($serialized);

        expect($restored)->toBe($context);
    });

    it('checks if context can be serialized', function () {
        $manager = new CallbackSerializationManager();

        expect($manager->canSerializeContext(['simple' => 'data']))->toBeTrue();
        expect($manager->canSerializeContext([]))->toBeTrue();
    });

    it('tries multiple serializers until one succeeds', function () {
        $manager = new CallbackSerializationManager();
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe('strlen');
    });

    it('provides serializer information', function () {
        $manager = new CallbackSerializationManager();
        $info = $manager->getSerializerInfo();

        expect($info)->toBeArray();

        foreach ($info as $serializerInfo) {
            expect($serializerInfo)->toHaveKeys(['class', 'name', 'priority']);
            expect($serializerInfo['priority'])->toBeInt();
        }
    });

    it('uses highest priority serializer first', function () {
        $manager = new CallbackSerializationManager();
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

        $manager->addSerializer($highPrioritySerializer);
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe('custom_strlen');
        expect($highPriorityUsed)->toBeTrue();
    });

    it('can round-trip callbacks', function () {
        $manager = new CallbackSerializationManager();
        $callbacks = TestCallbacks::getAll();

        // Test string function
        $serialized = $manager->serializeCallback('strlen');
        $unserialized = $manager->unserializeCallback($serialized);
        expect($unserialized('test'))->toBe(4);

        // Test static method
        $serialized = $manager->serializeCallback($callbacks['static_method']);
        $unserialized = $manager->unserializeCallback($serialized);
        expect($unserialized())->toBe('static');
    });

    it('can round-trip context', function () {
        $manager = new CallbackSerializationManager();
        $original = [
            'string' => 'value',
            'number' => 42,
            'nested' => ['key' => 'value'],
        ];

        $serialized = $manager->serializeContext($original);
        $unserialized = $manager->unserializeContext($serialized);

        expect($unserialized)->toBe($original);
    });

    it('serializes closures', function () {
        $manager = new CallbackSerializationManager();
        $closure = fn ($x) => $x * 2;

        $serialized = $manager->serializeCallback($closure);
        $unserialized = $manager->unserializeCallback($serialized);

        expect($unserialized)->toBeInstanceOf(Closure::class);
        expect($unserialized(5))->toBe(10);
    });

    it('serializes instance methods', function () {
        $manager = new CallbackSerializationManager();
        $callbacks = TestCallbacks::getAll();

        $serialized = $manager->serializeCallback($callbacks['instance_method']);
        $unserialized = $manager->unserializeCallback($serialized);

        expect($unserialized)->toBeArray();
        expect(is_callable($unserialized))->toBeTrue();
    });
});
