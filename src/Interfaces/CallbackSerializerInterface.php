<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Interfaces;

use Rcalicdan\Serializer\Exceptions\SerializationException;

/**
 * Interface for callback serialization strategies
 */
interface CallbackSerializerInterface
{
    /**
     * Check if this serializer can handle the given callback
     *
     * @param  mixed  $callback  The value to check
     * @return bool True if this serializer can handle the callback
     */
    public function canSerialize(mixed $callback): bool;

    /**
     * Serialize a callback to a storable format
     *
     * @param  mixed  $callback  The callback to serialize
     * @return string Serialized representation
     *
     * @throws SerializationException If serialization fails
     */
    public function serialize(mixed $callback): string;

    /**
     * Unserialize a callback from its stored format
     *
     * @param  string  $serialized  The serialized callback
     * @return mixed The reconstructed callback
     *
     * @throws SerializationException If unserialization fails
     */
    public function unserialize(string $serialized): mixed;

    /**
     * Get the priority of this serializer (higher = preferred)
     *
     * @return int Priority value
     */
    public function getPriority(): int;
}
