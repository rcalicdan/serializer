<?php

declare(strict_types=1);

namespace Rcalicdan\Serializer\Serializers;

use Rcalicdan\Serializer\Exceptions\SerializationException;

use function Opis\Closure\serialize as opisSerialize;
use function Opis\Closure\unserialize as opisUnserialize;

/**
 * Handles serialization of context data using opis/closure
 */
class ContextSerializer
{
    /**
     * Serialize context data
     *
     * @param  array<string, mixed>  $context  The context data to serialize
     * @return string Serialized context
     *
     * @throws SerializationException If serialization fails
     */
    public function serialize(array $context): string
    {
        if (empty($context)) {
            return '';
        }

        try {
            return opisSerialize($context);
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to serialize context data: '.$e->getMessage(), $e);
        }
    }

    /**
     * Unserialize context data
     *
     * @param  string  $serialized  The serialized context
     * @return array<string, mixed> The reconstructed context
     *
     * @throws SerializationException If unserialization fails
     */
    public function unserialize(string $serialized): array
    {
        if (empty($serialized)) {
            return [];
        }

        try {
            $context = opisUnserialize($serialized);

            if (! \is_array($context)) {
                throw new SerializationException('Unserialized context is not an array');
            }

            return $context;
        } catch (\Throwable $e) {
            throw new SerializationException('Failed to unserialize context data: '.$e->getMessage(), $e);
        }
    }

    /**
     * Check if context can be serialized
     *
     * @param  array<string, mixed>  $context  The context to check
     * @return bool True if context can be serialized
     */
    public function canSerialize(array $context): bool
    {
        try {
            $this->serialize($context);

            return true;
        } catch (SerializationException $e) {
            return false;
        }
    }

    /**
     * Safe test of context serialization without throwing exceptions
     *
     * @param  array<string, mixed>  $context  The context to test
     * @return array{success: bool, method: string, size: int, errors: array<int, string>} Test result with details
     */
    public function testSerialization(array $context): array
    {
        $result = [
            'success' => false,
            'method' => 'opis/closure',
            'size' => 0,
            'errors' => [],
        ];

        try {
            $serialized = $this->serialize($context);
            $result['success'] = true;
            $result['size'] = \strlen($serialized);
        } catch (\Throwable $e) {
            $result['errors'][] = 'Serialization failed: '.$e->getMessage();
        }

        return $result;
    }

    /**
     * Safe test of context round-trip (serialize then unserialize)
     *
     * @param  array<string, mixed>  $context  The context to test
     * @return array{success: bool, method: string, serialized_size: int, round_trip_success: bool, errors: array<int, string>} Test result with details
     */
    public function testRoundTrip(array $context): array
    {
        $result = [
            'success' => false,
            'method' => 'opis/closure',
            'serialized_size' => 0,
            'round_trip_success' => false,
            'errors' => [],
        ];

        try {
            $serialized = $this->serialize($context);
            $result['serialized_size'] = \strlen($serialized);

            $unserialized = $this->unserialize($serialized);

            if ($unserialized !== $context) {
                $result['errors'][] = 'Round-trip context mismatch';
            }

            $result['round_trip_success'] = true;
            $result['success'] = true;
        } catch (\Throwable $e) {
            $result['errors'][] = $e->getMessage();
        }

        return $result;
    }
}
