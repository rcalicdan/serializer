<?php

use Rcalicdan\Serializer\CallbackSerializationManager;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;
use Tests\Fixtures\TestCallbacks;
use Tests\Fixtures\TestClass;

describe('CallbackSerializationManager', function () {
    it('registers default serializers', function () {
        $manager = new CallbackSerializationManager;
        $info = $manager->getSerializerInfo();

        expect($info)->toBeArray();
        expect(count($info))->toBeGreaterThan(0);

        $names = array_column($info, 'name');
        expect($names)->toContain('StringFunctionSerializer');
        expect($names)->toContain('StaticMethodSerializer');
        expect($names)->toContain('InstanceMethodSerializer');
        expect($names)->toContain('ClosureSerializer');
        expect($names)->toContain('InvokableObjectSerializer');
        expect($names)->toContain('FallbackClosureSerializer');
    });

    it('sorts serializers by priority', function () {
        $manager = new CallbackSerializationManager;
        $info = $manager->getSerializerInfo();
        $priorities = array_column($info, 'priority');

        $sortedPriorities = $priorities;
        rsort($sortedPriorities);
        expect($priorities)->toBe($sortedPriorities);
    });

    it('can add custom serializers', function () {
        $manager = new CallbackSerializationManager;
        $customSerializer = new class implements CallbackSerializerInterface
        {
            public function canSerialize(mixed $callback): bool
            {
                return false;
            }

            public function serialize(mixed $callback): string
            {
                return '';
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
        $manager = new CallbackSerializationManager;
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe("'strlen'");
    });

    it('serializes static method callbacks', function () {
        $manager = new CallbackSerializationManager;
        $callbacks = TestCallbacks::getAll();
        $result = $manager->serializeCallback($callbacks['static_method']);

        expect($result)->toContain(TestClass::class);
        expect($result)->toContain('staticMethod');
    });

    it('checks if callback can be serialized', function () {
        $manager = new CallbackSerializationManager;
        $callbacks = TestCallbacks::getAll();

        expect($manager->canSerializeCallback('strlen'))->toBeTrue();
        expect($manager->canSerializeCallback($callbacks['static_method']))->toBeTrue();
    });

    it('serializes context data', function () {
        $manager = new CallbackSerializationManager;
        $context = ['key' => 'value'];
        $result = $manager->serializeContext($context);

        expect($result)->toBeString();
        $restored = eval("return {$result};");
        expect($restored)->toBe($context);
    });

    it('checks if context can be serialized', function () {
        $manager = new CallbackSerializationManager;

        expect($manager->canSerializeContext(['simple' => 'data']))->toBeTrue();
        expect($manager->canSerializeContext([]))->toBeTrue();
    });

    it('tries multiple serializers until one succeeds', function () {
        $manager = new CallbackSerializationManager;
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe("'strlen'");
    });

    it('provides serializer information', function () {
        $manager = new CallbackSerializationManager;
        $info = $manager->getSerializerInfo();

        expect($info)->toBeArray();

        foreach ($info as $serializerInfo) {
            expect($serializerInfo)->toHaveKeys(['class', 'name', 'priority']);
            expect($serializerInfo['priority'])->toBeInt();
        }
    });

    it('uses highest priority serializer first', function () {
        $manager = new CallbackSerializationManager;
        $highPriorityUsed = false;

        $highPrioritySerializer = new class($highPriorityUsed) implements CallbackSerializerInterface
        {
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

                return "'custom_strlen'";
            }

            public function getPriority(): int
            {
                return 1000;
            }
        };

        $manager->addSerializer($highPrioritySerializer);
        $result = $manager->serializeCallback('strlen');

        expect($result)->toBe("'custom_strlen'");
        expect($highPriorityUsed)->toBeTrue();
    });
});
