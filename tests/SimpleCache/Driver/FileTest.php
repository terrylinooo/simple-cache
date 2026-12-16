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
use Shieldon\SimpleCache\Driver\File;
use Shieldon\Test\SimpleCache\DriverIntegrationTestCase;

class FileTest extends DriverIntegrationTestCase
{
    public function getCacheDriver()
    {
        $cache = new File([
            'storage' => create_tmp_directory(),
        ]);

        return $cache;
    }

    public function testStart()
    {
        $this->console('Driver: File');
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

    private function getAllItems(File $cache): array
    {
        $method = new \ReflectionMethod($cache, 'getAll');
        $method->setAccessible(true);

        return $method->invoke($cache);
    }

    public function testKeyCannotEscapeFromStorage()
    {
        $storage = create_tmp_directory('traversal/storage');
        $outside = dirname($storage) . '/evil.cache';
        $cache = new File(['storage' => $storage]);
        $cache->clear();

        // A file outside the storage must be neither read, overwritten nor deleted.
        file_put_contents($outside, serialize(['timestamp' => time(), 'ttl' => 0, 'value' => 'outside']));

        $this->assertNull($cache->get('../evil'));
        $this->assertFalse($cache->has('../evil'));
        $cache->delete('../evil');
        $this->assertFileExists($outside);

        $this->assertTrue($cache->set('../evil', 'inside'));
        $this->assertSame('inside', $cache->get('../evil'));
        $this->assertStringContainsString('outside', file_get_contents($outside));

        unlink($outside);
        $cache->clear();
    }

    public function testKeysWithSpecialCharacters()
    {
        $cache = new File(['storage' => create_tmp_directory('special')]);
        $cache->clear();

        $values = [
            'a/b'       => 1,
            'a%2Fb'     => 2,
            'a\\b'      => 3,
            '50%'       => 4,
            'x.cache.y' => 5,
            'a:b c'     => 6,
        ];

        $cache->setMultiple($values, 1);

        $this->assertSame($values, $cache->getMultiple(array_keys($values)));
        $this->assertEqualsCanonicalizing(array_keys($values), array_keys($this->getAllItems($cache)));

        // The garbage collection needs the original keys.
        sleep(2);
        $this->assertEqualsCanonicalizing(array_keys($values), $cache->gc(1, 1));
        $this->assertSame([], $this->getAllItems($cache));
    }

    public function testFileNamesOfOrdinaryKeysAreUnchanged()
    {
        $storage = create_tmp_directory('special');
        $cache = new File(['storage' => $storage]);

        $cache->set('foo.bar_1-2:3', 'value');
        $this->assertFileExists($storage . '/foo.bar_1-2:3.cache');
        $cache->clear();
    }

    public function testCorruptedFileIsTreatedAsMissing()
    {
        $storage = create_tmp_directory('corrupted');
        $cache = new File(['storage' => $storage]);

        foreach (['', 'a:3:{s:9:"timest', serialize('string'), serialize(['value' => 1])] as $content) {
            file_put_contents($storage . '/bad.cache', $content);
            $this->assertSame('default', $cache->get('bad', 'default'));
            $this->assertSame([], $cache->gc(1, 1));
        }

        $this->assertTrue($cache->set('bad', 'good'));
        $this->assertSame('good', $cache->get('bad'));
        $cache->clear();
    }

    public function testWriteReplacesFileAtomically()
    {
        $storage = create_tmp_directory('atomic');
        $cache = new File(['storage' => $storage]);
        $cache->set('foo', 'old');

        // A reader that has opened the file keeps seeing the complete old content.
        $reader = fopen($storage . '/foo.cache', 'r');
        $cache->set('foo', 'new');
        $this->assertSame('old', unserialize(stream_get_contents($reader))['value']);
        fclose($reader);

        $this->assertSame('new', $cache->get('foo'));
        $this->assertSame('0640', substr(sprintf('%o', fileperms($storage . '/foo.cache')), -4));

        // No temporary files are left.
        $this->assertSame(['.', '..', 'foo.cache'], scandir($storage));
        $cache->clear();
    }

    public function testGarbageCollectionWithNumericKey()
    {
        $cache = new File(['storage' => create_tmp_directory('numeric')]);
        $cache->clear();
        $cache->set('123', 'bar', 1);

        sleep(2);
        $this->assertSame(['123'], $cache->gc(1, 1));
        $this->assertFalse($cache->has('123'));
    }
}
