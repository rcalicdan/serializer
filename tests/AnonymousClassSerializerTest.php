<?php

declare(strict_types=1);

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Serializers\AnonymousClassSerializer;
use Tests\Fixtures\TestClass;

describe('AnonymousClassSerializer', function () {
    it('can serialize anonymous classes', function () {
        $serializer = new AnonymousClassSerializer();

        $anonymousClass = new class () {
            public function test(): string
            {
                return 'anonymous';
            }
        };

        expect($serializer->canSerialize($anonymousClass))->toBeTrue();
    });

    it('can serialize invokable anonymous classes', function () {
        $serializer = new AnonymousClassSerializer();

        $invokableAnonymous = new class () {
            public function __invoke(): string
            {
                return 'invoked';
            }
        };

        expect($serializer->canSerialize($invokableAnonymous))->toBeTrue();
    });

    it('cannot serialize regular classes', function () {
        $serializer = new AnonymousClassSerializer();

        $regularClass = new TestClass();

        expect($serializer->canSerialize($regularClass))->toBeFalse();
    });

    it('cannot serialize non-objects', function () {
        $serializer = new AnonymousClassSerializer();

        expect($serializer->canSerialize('strlen'))->toBeFalse();
        expect($serializer->canSerialize([TestClass::class, 'staticMethod']))->toBeFalse();
        expect($serializer->canSerialize(fn () => 'test'))->toBeFalse();
    });

    it('serializes anonymous classes correctly', function () {
        $serializer = new AnonymousClassSerializer();

        $anonymousClass = new class () {
            private string $value = 'test';

            public function getValue(): string
            {
                return $this->value;
            }
        };

        $result = $serializer->serialize($anonymousClass);

        expect($result)->toBeString();
        expect(strlen($result))->toBeGreaterThan(0);
    });

    it('can unserialize anonymous classes correctly', function () {
        $serializer = new AnonymousClassSerializer();

        $anonymousClass = new class () {
            private string $value = 'test';

            public function getValue(): string
            {
                return $this->value;
            }
        };

        $serialized = $serializer->serialize($anonymousClass);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBeObject();
        expect($restored->getValue())->toBe('test');
    });

    it('can unserialize invokable anonymous classes correctly', function () {
        $serializer = new AnonymousClassSerializer();

        $invokableAnonymous = new class () {
            public function __invoke(int $x): int
            {
                return $x * 3;
            }
        };

        $serialized = $serializer->serialize($invokableAnonymous);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBeObject();
        expect(is_callable($restored))->toBeTrue();
        expect($restored(5))->toBe(15);
    });

    it('can serialize anonymous classes with closures', function () {
        $serializer = new AnonymousClassSerializer();

        $anonymousClass = new class () {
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

        $serialized = $serializer->serialize($anonymousClass);
        $restored = $serializer->unserialize($serialized);

        expect($restored)->toBeObject();
        expect($restored->execute(10))->toBe(20);
    });

    it('can round-trip serialize and unserialize', function () {
        $serializer = new AnonymousClassSerializer();

        $original = new class () {
            public function calculate(int $x): int
            {
                return $x * 4;
            }
        };

        $serialized = $serializer->serialize($original);
        $unserialized = $serializer->unserialize($serialized);

        expect($unserialized->calculate(5))->toBe(20);
    });

    it('throws exception for non-anonymous class', function () {
        $serializer = new AnonymousClassSerializer();
        $regularClass = new TestClass();

        $serializer->serialize($regularClass);
    })->throws(SerializationException::class, 'Cannot serialize non-anonymous class');

    it('has priority of 70', function () {
        $serializer = new AnonymousClassSerializer();
        expect($serializer->getPriority())->toBe(70);
    });
});
