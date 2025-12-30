<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer;

use Rcalicdan\Serializer\Exceptions\SerializationException;
use Rcalicdan\Serializer\Interfaces\CallbackSerializerInterface;

class CallbackSerializer
{
    /**
     * @var CallbackSerializationManager|null Singleton instance
     */
    private static ?CallbackSerializationManager $instance = null;

    /**
     * Prevent instantiation
     */
    private function __construct()
    {
    }

    /**
     * Get the manager instance
     */
    private static function manager(): CallbackSerializationManager
    {
        if (self::$instance === null) {
            self::$instance = new CallbackSerializationManager();
        }

        return self::$instance;
    }

    /**
     * Serialize a callback
     *
     * @param  callable  $callback  The callback to serialize
     * @return string Serialized callback
     *
     * @throws SerializationException
     */
    public static function serialize(callable $callback): string
    {
        return self::manager()->serializeCallback($callback);
    }

    /**
     * Unserialize a callback
     *
     * @param  string  $serialized  The serialized callback
     * @return callable The reconstructed callback
     *
     * @throws SerializationException
     */
    public static function unserialize(string $serialized): callable
    {
        return self::manager()->unserializeCallback($serialized);
    }

    /**
     * Serialize context data
     *
     * @param  array<string, mixed>  $context  The context data
     * @return string Serialized context
     *
     * @throws SerializationException
     */
    public static function serializeContext(array $context): string
    {
        return self::manager()->serializeContext($context);
    }

    /**
     * Unserialize context data
     *
     * @param  string  $serialized  The serialized context
     * @return array<string, mixed> The reconstructed context
     *
     * @throws SerializationException
     */
    public static function unserializeContext(string $serialized): array
    {
        return self::manager()->unserializeContext($serialized);
    }

    /**
     * Check if a callback can be serialized
     *
     * @param  callable  $callback  The callback to check
     */
    public static function canSerialize(callable $callback): bool
    {
        return self::manager()->canSerializeCallback($callback);
    }

    /**
     * Check if context can be serialized
     *
     * @param  array<string, mixed>  $context  The context to check
     */
    public static function canSerializeContext(array $context): bool
    {
        return self::manager()->canSerializeContext($context);
    }

    /**
     * Add a custom serializer
     */
    public static function addSerializer(CallbackSerializerInterface $serializer): void
    {
        self::manager()->addSerializer($serializer);
    }

    /**
     * Get serializer information
     *
     * @return array<int|string, mixed>
     */
    public static function getSerializerInfo(): array
    {
        return self::manager()->getSerializerInfo();
    }

    /**
     * Reset the singleton instance (useful for testing)
     */
    public static function reset(): void
    {
        self::$instance = null;
    }
}
