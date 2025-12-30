<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

class StaticMethodSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        if (! \is_array($callback) || \count($callback) !== 2) {
            return false;
        }

        [$class, $method] = $callback;

        return \is_string($class) &&
               \is_string($method) &&
               class_exists($class) &&
               method_exists($class, $method);
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize invalid static method callback');
        }

        [$class, $method] = $callback;

        return "{$class}::{$method}";
    }

    /**
     * {@inheritDoc}
     */
    public function unserialize(string $serialized): mixed
    {
        $parts = explode('::', $serialized);

        if (\count($parts) !== 2) {
            throw new SerializationException('Invalid serialized static method format');
        }

        [$class, $method] = $parts;

        if (! class_exists($class) || ! method_exists($class, $method)) {
            throw new SerializationException("Static method {$class}::{$method} does not exist");
        }

        return [$class, $method];
    }

    public function getPriority(): int
    {
        return 90;
    }
}
