<?php
/*
 * This file is part of the Shieldon Simple Cache package.
 *
 * (c) Terry L. <contact@terryl.in>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Shieldon\SimpleCache\Driver;

use function bin2hex;
use function is_array;
use function random_bytes;
use function reset;

/**
 * The shared logic of the Memcache and Memcached drivers.
 *
 * Memcached cannot list or delete items by prefix, and flushing would remove
 * the data of every application on the same server. Therefore every item keeps
 * the "generation" it was stored in, and clearing the cache just starts a new
 * generation. Items of old generations are ignored, and Memcached evicts them.
 */
trait MemcacheTrait
{
    /**
     * Fetch items from the server.
     *
     * @param array $names The item names on the server.
     *
     * @return array The found items, indexed by name.
     */
    abstract protected function fetchItems(array $names): array;

    /**
     * Store an item on the server.
     *
     * @param string $name       The item name on the server.
     * @param mixed  $value      The value.
     * @param int    $expiration The expiration in Memcached format.
     *
     * @return bool
     */
    abstract protected function storeItem(string $name, $value, int $expiration): bool;

    /**
     * Store an item on the server only if it does not exist.
     *
     * @param string $name  The item name on the server.
     * @param mixed  $value The value.
     *
     * @return bool
     */
    abstract protected function addItem(string $name, $value): bool;

    /**
     * Fetch a cache by an extended Cache Driver.
     *
     * @param string $key The key of a cache.
     *
     * @return array
     */
    protected function doGet(string $key): array
    {
        $generationName = $this->getGenerationName();

        $items = $this->fetchItems([$generationName, $this->getKeyName($key)]);
        $generation = $items[$generationName] ?? null;

        // Do not look the item up by name, because the Memcache extension
        // returns it under a changed name if the key has special characters.
        unset($items[$generationName]);
        $data = reset($items);

        if (!is_array($data) || empty($generation) || ($data['generation'] ?? null) !== $generation) {
            return [];
        }

        return $data;
    }

    /**
     * Set a cache by an extended Cache Driver.
     *
     * @param string $key       The key of a cache.
     * @param mixed  $value     The value of a cache. (serialized)
     * @param int    $ttl       The time to live for a cache.
     * @param int    $timestamp The time to store a cache.
     *
     * @return bool
     */
    protected function doSet(string $key, $value, int $ttl, int $timestamp): bool
    {
        $generation = $this->getGeneration();

        if ($generation === '') {
            // @codeCoverageIgnoreStart
            return false;
            // @codeCoverageIgnoreEnd
        }

        $contents = [
            'timestamp'  => $timestamp,
            'ttl'        => $ttl,
            'value'      => $value,
            'generation' => $generation,
        ];

        // Memcached treats a number greater than 30 days as a Unix timestamp.
        $expiration = $ttl > 2592000 ? $timestamp + $ttl : $ttl;

        return $this->storeItem($this->getKeyName($key), $contents, $expiration);
    }

    /**
     * Delete all caches by an extended Cache Driver.
     *
     * @return bool
     */
    protected function doClear(): bool
    {
        return $this->storeItem($this->getGenerationName(), $this->createGeneration(), 0);
    }

    /**
     * Check if the cache exists or not.
     *
     * @param string $key The key of a cache.
     *
     * @return bool
     */
    protected function doHas(string $key): bool
    {
        return !empty($this->doGet($key));
    }

    /**
     * Get the current generation, and start one if there is none.
     *
     * @return string An empty string if the server is not available.
     */
    private function getGeneration(): string
    {
        $name = $this->getGenerationName();
        $items = $this->fetchItems([$name]);

        if (empty($items[$name])) {
            // Another process may be doing the same, so use what is really stored.
            $this->addItem($name, $this->createGeneration());
            $items = $this->fetchItems([$name]);
        }

        return (string) ($items[$name] ?? '');
    }

    /**
     * Create a unique generation.
     *
     * @return string
     */
    private function createGeneration(): string
    {
        // Begin with a letter, so that it is never handled as a number.
        return 'g' . bin2hex(random_bytes(8));
    }

    /**
     * Get the name of the item that stores the current generation.
     * It never conflicts with the names returned by getKeyName().
     *
     * @return string
     */
    private function getGenerationName(): string
    {
        return 'sc:generation';
    }

    /**
     * Get the key name of a cache.
     *
     * @param string $key The key of a cache.
     *
     * @return string
     */
    private function getKeyName(string $key): string
    {
        return 'sc_' . $key;
    }
}
