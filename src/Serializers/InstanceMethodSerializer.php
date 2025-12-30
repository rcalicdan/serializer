<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

use function Opis\Closure\serialize as opisSerialize;
use function Opis\Closure\unserialize as opisUnserialize;

class InstanceMethodSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        if (! \is_array($callback) || \count($callback) !== 2) {
            return false;
        }

        [$object, $method] = $callback;

        return \is_object($object) &&
            \is_string($method) &&
            method_exists($object, $method);
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize instance method callback');
        }

        try {
            return opisSerialize($callback);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize object instance: '.$e->getMessage(), $e);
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
            throw new SerializationException('Failed to unserialize instance method: '.$e->getMessage(), $e);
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
