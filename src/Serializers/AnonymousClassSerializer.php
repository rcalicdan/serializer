<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

use function Opis\Closure\serialize as opisSerialize;
use function Opis\Closure\unserialize as opisUnserialize;

class AnonymousClassSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        if (! \is_object($callback)) {
            return false;
        }

        $reflection = new \ReflectionClass($callback);

        return $reflection->isAnonymous();
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize non-anonymous class');
        }

        try {
            return opisSerialize($callback);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize anonymous class: '.$e->getMessage(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function unserialize(string $serialized): mixed
    {
        try {
            return opisUnserialize($serialized);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to unserialize anonymous class: '.$e->getMessage(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getPriority(): int
    {
        return 70;
    }
}
