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
use Shieldon\Test\SimpleCache\DriverIntegrationTestCase;
use Shieldon\SimpleCache\Driver\Memcached;

class MemcachedTest extends DriverIntegrationTestCase
{
    public function getCacheDriver()
    {
        $cache = new Memcached([
            'host' => get_service_host('memcached'),
            'port' => 11211,
        ]);

        return $cache;
    }

    public function testStart()
    {
        $this->console('Driver: Memcached');
    }

    public function testCacheDriver()
    {
        $driver = $this->getCacheDriver();
        $this->assertTrue($driver instanceof CacheInterface);
    }

    public function testConnectWithUnixSocket()
    {
        $unixSocketFilePath = '/var/run/memcached/memcached.sock';

        if (file_exists($unixSocketFilePath)) {
            $cache = new Memcached([
                'unix_socket' => $unixSocketFilePath,
            ]);

            $cache->set('memcached_socket', 'good');
            $this->assertSame('good', $cache->get('memcached_socket'));
        } else {
            $this->console(sprintf(
                'Ingore testing with unix domain socket because that file "%s" does not exist.',
                $unixSocketFilePath
            ));
        }
    }

    public function testClearKeepsItemsOfOtherApplications()
    {
        $server = new \Memcached();
        $server->addServer(get_service_host('memcached'), 11211);
        $server->set('other_app', 'keep', 300);

        $cache = $this->getCacheDriver();
        $cache->set('other_app', 'mine', 300);
        $this->assertSame('keep', $server->get('other_app'));

        $this->assertTrue($cache->clear());
        $this->assertFalse($cache->has('other_app'));
        $this->assertSame('keep', $server->get('other_app'));
    }

    public function testClearIsVisibleToOtherInstances()
    {
        $cache = $this->getCacheDriver();
        $another = $this->getCacheDriver();

        $cache->set('foo', 'bar', 300);
        $this->assertSame('bar', $another->get('foo'));

        $another->clear();
        $this->assertNull($cache->get('foo'));

        $cache->set('foo', 'new', 300);
        $this->assertSame('new', $another->get('foo'));
    }

    public function testKeyWithSpace()
    {
        $cache = $this->getCacheDriver();
        $saved = $cache->set('a b', 'bar', 300);

        // Memcache replaces the space; Memcached refuses the key.
        $this->assertSame($saved ? 'bar' : null, $cache->get('a b'));
    }
}
