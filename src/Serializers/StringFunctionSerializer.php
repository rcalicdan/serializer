<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

class StringFunctionSerializer implements CallbackSerializerInterface
{
    /**
     * {@inheritDoc}
     */
    public function canSerialize(mixed $callback): bool
    {
        return \is_string($callback) && function_exists($callback);
    }

    /**
     * {@inheritDoc}
     */
    public function serialize(mixed $callback): string
    {
        if (! $this->canSerialize($callback)) {
            throw new SerializationException('Cannot serialize non-string function callback');
        }

        return $callback;
    }

    /**
     * {@inheritDoc}
     */
    public function unserialize(string $serialized): mixed
    {
        if (! function_exists($serialized)) {
            throw new SerializationException("Function '{$serialized}' does not exist");
        }

        return $serialized;
    }

    /**
     * {@inheritDoc}
     */
    public function getPriority(): int
    {
        return 100;
    }
}
