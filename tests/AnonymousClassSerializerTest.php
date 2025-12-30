<?php

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\AnonymousClassSerializer;
use Tests\Fixtures\TestClass;

describe('AnonymousClassSerializer', function () {
    it('can serialize anonymous classes', function () {
        $serializer = new AnonymousClassSerializer;

        $anonymousClass = new class
        {
            public function test(): string
            {
                return 'anonymous';
            }
        };

        expect($serializer->canSerialize($anonymousClass))->toBeTrue();
    });

    it('can serialize invokable anonymous classes', function () {
        $serializer = new AnonymousClassSerializer;

        $invokableAnonymous = new class
        {
            public function __invoke(): string
            {
                return 'invoked';
            }
        };

        expect($serializer->canSerialize($invokableAnonymous))->toBeTrue();
    });

    it('cannot serialize regular classes', function () {
        $serializer = new AnonymousClassSerializer;

        $regularClass = new TestClass;

        expect($serializer->canSerialize($regularClass))->toBeFalse();
    });

    it('cannot serialize non-objects', function () {
        $serializer = new AnonymousClassSerializer;

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
        expect($serializer->canSerialize(fn () => 'test'))->toBeFalse();
    });

    it('serializes anonymous classes correctly', function () {
        $serializer = new AnonymousClassSerializer;

        $anonymousClass = new class
        {
            private string $value = 'test';

            public function getValue(): string
            {
                return $this->value;
            }
        };

        $result = $serializer->serialize($anonymousClass);

        expect($result)->toBeString();
        expect($result)->toContain('unserialize');

        $restored = eval("return {$result};");
        expect($restored->getValue())->toBe('test');
    });

    it('serializes invokable anonymous classes correctly', function () {
        $serializer = new AnonymousClassSerializer;

        $invokableAnonymous = new class
        {
            public function __invoke(int $x): int
            {
                return $x * 3;
            }
        };

        $result = $serializer->serialize($invokableAnonymous);

        expect($result)->toBeString();
        expect($result)->toContain('unserialize');

        $restored = eval("return {$result};");
        expect($restored(5))->toBe(15);
    });

    it('serializes anonymous classes with closures', function () {
        $serializer = new AnonymousClassSerializer;

        $anonymousClass = new class
        {
            private $closure;

            public function __construct()
            {
                $this->closure = fn ($x) => $x * 2;
            }

            public function execute(int $value): int
            {
                return ($this->closure)($value);
            }
        };

        $result = $serializer->serialize($anonymousClass);

        expect($result)->toBeString();

        $restored = eval("return {$result};");
        expect($restored->execute(10))->toBe(20);
    });

    it('throws exception for non-anonymous class', function () {
        $serializer = new AnonymousClassSerializer;
        $regularClass = new TestClass;

        $serializer->serialize($regularClass);
    })->throws(SerializationException::class, 'Cannot serialize non-anonymous class');

    it('has priority of 70', function () {
        $serializer = new AnonymousClassSerializer;
        expect($serializer->getPriority())->toBe(70);
    });
});
