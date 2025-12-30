<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

use function Opis\Closure\serialize as opisSerialize;
use function Opis\Closure\unserialize as opisUnserialize;

class InvokableObjectSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        return \is_object($callback) && method_exists($callback, '__invoke');
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize non-invokable object');
        }

        try {
            return opisSerialize($callback);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize invokable object: '.$e->getMessage(), $e);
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
            throw new SerializationException('Failed to unserialize invokable object: '.$e->getMessage(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getPriority(): int
    {
        return 60;
    }
}
