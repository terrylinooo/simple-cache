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
use Shieldon\SimpleCache\Driver\Mysql;

class MysqlTest extends DriverIntegrationTestCase
{
    public function getCacheDriver()
    {
        $cache = new Mysql([
            'host' => get_service_host('mysql'),
            'dbname' => 'shieldon_unittest',
            'user' => 'shieldon',
            'pass' => 'taiwan',
        ]);

        return $cache;
    }

    public function testStart()
    {
        $this->console('Driver: MySQL');
    }

    public function testCacheDriver()
    {
        $driver = $this->getCacheDriver();
        $this->assertTrue($driver instanceof CacheInterface);
    }

    public function testGetAll()
    {
        $cache = $this->getCacheDriver();
        $cache->clear();
    
        $cache->setMultiple([
            'foo9' => 'bar9',
            'foo10' => 'bar10',
        ], 300);

        $reflection = new \ReflectionObject($cache);
        $method = $reflection->getMethod('getAll');
        $method->setAccessible(true);

        $items = $method->invokeArgs($cache, []);
        
        $this->assertEquals(count($items), 2);
        $this->assertSame($items['foo9']['value'], 'bar9');
        $this->assertSame($items['foo10']['value'], 'bar10');
    }

    public function testCustomTable()
    {
        $default = $this->getCacheDriver();
        $default->rebuild();
        $default->set('table_test', 'default');

        $cache = new Mysql([
            'host' => get_service_host('mysql'),
            'dbname' => 'shieldon_unittest',
            'user' => 'shieldon',
            'pass' => 'taiwan',
            'table' => 'custom-cache',
        ]);

        $this->assertTrue($cache->rebuild());
        $cache->clear();
        $this->assertFalse($cache->has('table_test'));

        $cache->set('table_test', 'custom');
        $this->assertSame('custom', $cache->get('table_test'));
        $this->assertSame('default', $default->get('table_test'));
    }
}
