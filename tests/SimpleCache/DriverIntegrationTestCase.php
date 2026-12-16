<?php
/*
 * This file is part of the Shieldon Simple Cache package.
 *
 * (c) Terry L. <contact@terryl.in>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Shieldon\Test\SimpleCache;

use Psr\SimpleCache\CacheInterface;
use Shieldon\Test\SimpleCache\CacheTestCase;
use DateInterval;
use function method_exists;

/**
 * The integration tests for all methods provided from CacheInterface.
 */
abstract class DriverIntegrationTestCase extends CacheTestCase
{
    /**
     * Get the cache driver for integration
     *
     * @return CacheInterface
     */
    abstract public function getCacheDriver();

    /**
     * Test the driver is an instance of CacheInterface.
     *
     * @return void
     */
    abstract public function testCacheDriver();

    public function testDriverCombinedTests()
    {
        $cache = $this->getCacheDriver();

        if (method_exists($cache, 'rebuild')) {
            $cache->rebuild();
        }

        // Test method `set()` and `get()`
        $cache->set('foo', 'bar');
        $this->assertSame('bar', $cache->get('foo'));

        $cache->set('foo', 'bar bar', 300);
        $this->assertSame('bar bar', $cache->get('foo'));

        // Test method `has()`
        $this->assertTrue($cache->has('foo'));
        $this->assertFalse($cache->has('foo2'));

        // Test method `delete()`
        $cache->delete('foo');
        $this->assertFalse($cache->has('foo'));

        // test method `setMultiple`
        $cache->setMultiple([
            'foo3' => 'bar3',
            'foo4' => 'bar4',
        ], 300);

        $this->assertSame('bar3', $cache->get('foo3'));
        $this->assertSame('bar4', $cache->get('foo4'));

        // test method `getMultiple`
        $result = $cache->getMultiple(['foo3', 'foo4', 'foo5'], 'hello');

        $this->assertEquals([
            'foo3' => 'bar3',
            'foo4' => 'bar4',
            'foo5' => 'hello',
        ], $result);

        // test method `deleteMultiple`
        $cache->deleteMultiple(['foo3']);

        $result = $cache->getMultiple(['foo3', 'foo4', 'foo5'], 'hello');

        $this->assertEquals([
            'foo3' => 'hello',
            'foo4' => 'bar4',
            'foo5' => 'hello',
        ], $result);
    }

    public function testDriverClearAll()
    {
        $cache = $this->getCacheDriver();

        $cache->set('foo', 'bar', 300);
        $cache->set('foo2', 'bar2', 300);
        $this->assertSame('bar', $cache->get('foo'));
        $this->assertSame('bar2', $cache->get('foo2'));

        // Clear all caches.
        $cache->clear();

        $this->assertSame(null, $cache->get('foo'));
        $this->assertSame(null, $cache->get('foo2'));
    }

    public function testDriverCacheExpired()
    {
        $cache = $this->getCacheDriver();

        $cache->set('foo', 'bar', 2);
        $this->assertSame('bar', $cache->get('foo'));
        $this->assertTrue($cache->has('foo'));

        sleep(3);
        $this->assertSame(null, $cache->get('foo'));
        $this->assertFalse($cache->has('foo'));

        // Test DateInterval
        $dateInterval = new DateInterval('PT2S');
        $cache->set('fkk', 'bar', $dateInterval);
        $this->assertSame('bar', $cache->get('fkk'));
        $this->assertTrue($cache->has('fkk'));

        sleep(3);
        $this->assertSame(null, $cache->get('fkk'));
        $this->assertFalse($cache->has('fkk'));
    }

    /**
     * A stored falsy value must be readable and replaceable.
     */
    public function testDriverOverwriteFalsyValues()
    {
        $cache = $this->getCacheDriver();

        foreach ([0, false, '', [], null] as $value) {
            $this->assertTrue($cache->set('falsy', $value, 300));
            $this->assertSame($value, $cache->get('falsy', 'default'));
            $this->assertTrue($cache->set('falsy', 'new', 300));
            $this->assertSame('new', $cache->get('falsy'));
        }
    }

    /**
     * A missing key must not prevent the remaining keys from being deleted.
     */
    public function testDriverDeleteMultipleWithMissingKey()
    {
        $cache = $this->getCacheDriver();

        $cache->delete('missing');
        $cache->set('foo', 'bar', 300);
        $cache->deleteMultiple(['missing', 'foo']);

        $this->assertFalse($cache->has('foo'));
    }

    /**
     * Memcached treats a TTL longer than 30 days as a Unix timestamp.
     */
    public function testDriverTtlLongerThan30Days()
    {
        $cache = $this->getCacheDriver();

        $cache->set('long', 'bar', 86400 * 40);
        $this->assertSame('bar', $cache->get('long'));
        $this->assertTrue($cache->has('long'));
    }
}
