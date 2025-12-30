<?php

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

use function Opis\Closure\serialize;

/**
 * Serializes closure callbacks using opis/closure
 */
class ClosureSerializer implements CallbackSerializerInterface
{
    public function canSerialize(mixed $callback): bool
    {
        return $callback instanceof \Closure;
    }

    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize non-closure callback');
        }

        try {
            $serialized = serialize($callback);

            return \sprintf('\\Opis\\Closure\\unserialize(%s)', var_export($serialized, true));
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize closure: '.$e->getMessage(), $e);
        }
    }

    public function getPriority(): int
    {
        return 80;
    }
}
