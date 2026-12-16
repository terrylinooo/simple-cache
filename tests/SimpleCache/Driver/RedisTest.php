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
use Shieldon\SimpleCache\Driver\Redis;
use Shieldon\SimpleCache\Exception\CacheException;

class RedisTest extends DriverIntegrationTestCase
{
    public function getCacheDriver()
    {
        $cache = new Redis([
            'host' => get_service_host('redis'),
        ]);

        return $cache;
    }

    public function testStart()
    {
        $this->console('Driver: Redis');
    }

    public function testCacheDriver()
    {
        $driver = $this->getCacheDriver();
        $this->assertTrue($driver instanceof CacheInterface);
    }

    public function testInvalidUsernameAndPassword()
    {
        $cache = new Redis([
            'host' => get_service_host('redis'),
            'user' => 'hello',
            'pass' => 'world',
        ]);

        // Nothing happended??
    }

    public function testConnectWithUnixSocket()
    {
        $unixSocketFilePath = '/var/run/redis/redis.sock';

        if (file_exists($unixSocketFilePath)) {
            $cache = new Redis([
                'unix_socket' => $unixSocketFilePath,
            ]);

            $cache->set('redis_socket', 'good');
            $this->assertSame('good', $cache->get('redis_socket'));
        } else {
            $this->console(sprintf(
                'Ingore testing with unix domain socket because that file "%s" does not exist.',
                $unixSocketFilePath
            ));
        }
    }

    /**
     * The server refuses every command before the authentication.
     */
    public function testServerRequiringPassword()
    {
        $host = get_service_host('redis');

        $admin = new \Redis();
        $admin->connect($host);
        $admin->config('SET', 'requirepass', 'secret');

        try {
            $cache = new Redis(['host' => $host, 'pass' => 'secret']);
            $this->assertTrue($cache->set('auth', 'default user'));

            $cache = new Redis(['host' => $host, 'user' => 'hello', 'pass' => 'world']);
            $this->assertSame('default user', $cache->get('auth'));

            $this->expectException(CacheException::class);
            new Redis(['host' => $host, 'user' => 'hello', 'pass' => 'wrong']);
        } finally {
            $admin->config('SET', 'requirepass', '');
        }
    }
}
