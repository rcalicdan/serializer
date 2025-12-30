<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

use function Opis\Closure\serialize as opisSerialize;
use function Opis\Closure\unserialize as opisUnserialize;

class ClosureSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        return $callback instanceof \Closure;
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize non-closure callback');
        }

        try {
            return opisSerialize($callback);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize closure: '.$e->getMessage(), $e);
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
            throw new SerializationException('Failed to unserialize closure: '.$e->getMessage(), $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getPriority(): int
    {
        return 80;
    }
}
