# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <a href="../README.md">English</a> ·
  <a href="README.zh-tw.md">繁體中文</a> ·
  <a href="README.zh-cn.md">简体中文</a> ·
  <a href="README.ja.md">日本語</a> ·
  <a href="README.ko.md">한국어</a> ·
  <a href="README.fr.md">Français</a> ·
  <a href="README.de.md">Deutsch</a> ·
  <a href="README.es.md">Español</a> ·
  <a href="README.pt.md">Português</a> ·
  <a href="README.it.md">Italiano</a> ·
  <a href="README.ru.md">Русский</a> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <strong>Bahasa Indonesia</strong> ·
  <a href="README.ar.md">العربية</a>
</p>

Caching adalah teknik umum untuk meningkatkan performa dan fitur dasar pada banyak framework dan pustaka. Antarmuka bersama memungkinkan pustaka menggunakan implementasi cache yang sudah ada tanpa harus membuat sendiri. PSR-6 menjawab kebutuhan ini, tetapi sifatnya yang formal dan bertele-tele mempersulit kasus penggunaan sederhana. PSR-16 adalah pendekatan yang lebih sederhana: antarmuka standar yang ringkas untuk situasi umum dan mudah dibuat kompatibel dengan PSR-6.

***Contoh Penerapan***

Simple Cache digunakan di [Cache Master](https://github.com/terrylinooo/cache-master), sebuah [plugin cache WordPress](https://wordpress.org/plugins/cache-master/), dengan performa yang sangat baik. Cobalah jika Anda mengelola situs WordPress; Anda tidak akan kecewa.

#### Driver bawaan

Parameter wajib ditandai dengan tanda bintang (*).

| Nama driver  | `($driver)` | Modul PHP   | `($config)`                                                           |
| ------------ | ----------- | ----------- | --------------------------------------------------------------------- |
| File         | `file`      | -           | `*storage`                                                            |
| Redis        | `redis`     | redis       | `host`, `port`, `user`, `pass`, `unix_socket`                         |
| MongoDB      | `mongo`     | mongodb     | `host`, `port`, `user`, `pass`, `dbname`, `collection`, `unix_socket` |
| MySQL        | `mysql`     | pdo_mysql   | `host`, `port`, `*user`, `*pass`, `*dbname`, `table`, `charset`       |
| SQLite       | `sqlite`    | pdo_sqlite  | `*storage`                                                            |
| APC          | `apc`       | apc         | -                                                                     |
| APCu         | `apcu`      | apcu        | -                                                                     |
| Memcache     | `memcache`  | memcache    | `host`, `port`, `unix_socket`                                         |
| LibMemcached | `memcached` | memcached   | `host`, `port`, `unix_socket`                                         |
| WinCache     | `wincache`  | wincache    | -                                                                     |

Catatan:

- **WinCache** tidak disertakan dalam pengujian unit karena hanya digunakan di Windows, sedangkan pengujian dijalankan di Linux.
- `unix_socket` secara default kosong dan menerima path absolut file Unix domain socket. Jika diatur, `host` dan `port` akan diabaikan.

Perintah berikut menampilkan daftar modul PHP yang terpasang.

```bash
php -m
```
Sebelum menggunakan driver, pastikan modul PHP yang diperlukan sudah terpasang di sistem Anda.

---

## Daftar Isi

- Instalasi
- Penggunaan
    - Cache
        - Driver bawaan
        - __construct
        - $driver
        - $config
- API
    - set
    - get
    - has
    - delete
    - getMultiple
    - setMultiple
    - deleteMultiple
    - clear
    - clearExpiredItems `(Non-PSR-16)`
- Membuat Skema Data
    - MySQL
    - SQLite
- Garbage Collection
- Berkontribusi
- Penulis
- Lisensi

---

## Instalasi

```bash
composer require shieldon/simple-cache
```

## Penggunaan

### `Cache`

Kelas `Cache` adalah adaptor yang menerima instance `Psr\SimpleCache\CacheInterface` apa pun, dan juga dilengkapi driver bawaan.

####  __construct(`$driver = ''`, `$config = []`)

Buat handler cache menggunakan driver file.

Contoh:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Nama driver bawaan, atau driver PSR-16 yang mengimplementasikan `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Array parameter yang diteruskan ke driver bawaan.

Contoh:

*Redis*
```php
$config = [
    'host' => '127.0.0.1',
    'port' => 6379,
    'user' => null,
    'pass' => null,
];
```

*File*
```php
$config = [
    'storage' => '/tmp/simple-cache',
];
```

*Mysql*
```php
$config = [
    'host'    => '127.0.0.1',
    'port'    => 3306,
    'user'    => null,
    'pass'    => null,
    'dbname'  => null,
    'table'   => 'cache_data',
    'charset' => 'utf8'
];
```

*Sqlite*
```php
$config = [
    'storage' => '/tmp/simple-cache',
];
```

*Mongo*
```php
$config = [
    'host'       => '127.0.0.1',
    'port'       => 27017,
    'user'       => null,
    'pass'       => null,
    'dbname'     => 'test',
    'collection' => 'cache_data',
];
```

*Memcache*, *Memcached*
```php
$config = [
    'host' => '127.0.0.1',
    'port' => 11211,
];
```

---

## API

Metode API ini didefinisikan di `Psr\SimpleCache\CacheInterface`. Silakan lihat [dokumen PSR-16](https://www.php-fig.org/psr/psr-16/) untuk penjelasan lengkap.

- set
- get
- has
- delete
- setMultiple
- getMultiple
- deleteMultiple
- clear
- clearExpiredItems *(Non-PSR-16)*

### set

```php
public function set(string $key, mixed value, $ttl = null);
```

Perhatikan bahwa **$ttl** menerima `null`, `int`, dan `DateInterval`. `null` berarti kunci tidak pernah kedaluwarsa sampai dihapus.

Contoh:

```php
$cache->set('foo', 'bar', 300);
$cache->set('foo2', 'bar2');

$array = [
    'hello' => 'world',
    'yes' => 'Taiwan',
];

$cache->set('foo3', $array);
$cache->set('foo4', $array, 300);
```

### get

```php
public function get(string $key, mixed $default = null): mixed
```

Contoh:

```php
echo $cache->get('foo', 'placeholder');
// bar

sleep(301);

echo $cache->get('foo', 'placeholder');
// placeholder

echo $cache->get('foo');
// null

echo $cache->get('foo2', 'placeholder');
// bar2

$example = $cache->get('foo4', 'placeholder');
var_dump($example);
// string(11) "placeholder"

$example = $cache->get('foo3', 'placeholder');
var_dump($example);
/* 
    array(2) {
    ["hello"]=>
    string(5) "world"
    ["yes"]=>
    string(6) "Taiwan"
    }
*/
```

### has

```php
public function has(string $key): bool
```

Contoh:

```php
if ($cache->has('foo3')) {
    echo 'foo3 exists.';
} else {
    echo 'foo3 does not exist.';
}
// foo3 exists.
```

### delete

```php
public function delete(string $key): bool
```

Contoh:

```php

if ($cache->delete('foo3')) {
    echo 'foo3 has been deleted successfully.';
} else {
    echo 'Failed to delete key foo3.';
}
// foo3 has been deleted successfully.

if ($cache->has('foo3')) {
    echo 'foo3 exists.';
} else {
    echo 'foo3 does not exist.';
}
// foo3 does not exist.
```

### setMultiple

```php
public function setMultiple(iterable $values, $ttl = null): bool
```

Perhatikan bahwa **$ttl** menerima `null`, `int`, dan `DateInterval`. `null` berarti kunci tidak pernah kedaluwarsa sampai dihapus.

Contoh:

```php
$array = [
    'bar' => 'foo',
    'bar2' => 'foo2',
];

$cache->setMultiple($array, 300);
```

### getMultiple

```php
public function getMultiple(array $keys, mixed $default = null): iterable
```

Contoh:

```php
$example = $cache->getMultiple(['bar', 'bar2', 'bar3'], 'hello');
var_dump($example);
/* 
    array(3) {
    ["bar"]=>
    string(3) "foo"
    ["bar2"]=>
    string(4) "foo2"
    ["bar3"]=>
    string(5) "hello"
    }
*/
```

### deleteMultiple

```php
public function deleteMultiple(array $keys): bool
```

Contoh:

```php
if ($cache->deleteMultiple(['bar', 'bar2'])) {
    echo 'bar and bar2 have been deleted successfully.';
} else {
    echo 'Failed to delete keys bar or bar2.';
}
// bar and bar2 have been deleted successfully.

$example = $cache->getMultiple(['bar', 'bar2', 'bar3'], 'hello');
var_dump($example);
/* 
    array(3) {
    ["bar"]=>
    string(5) "hello"
    ["bar2"]=>
    string(5) "hello"
    ["bar3"]=>
    string(5) "hello"
    }
*/
```

### clear

```php
public function clear(): bool
```

Contoh:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Catatan*: Driver **Memcache** dan **Memcached** hanya menghapus item miliknya sendiri dan tidak memengaruhi aplikasi lain di server yang sama.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Metode ini mengembalikan daftar kunci cache yang dihapus.

*Catatan*: Driver **Redis**, **Memcache**, dan **Memcached** selalu mengembalikan array kosong. Lihat bagian *Garbage Collection* di bawah.

Contoh:

```php
$cache->set('foo', 'bar', 300);
$cache->set('foo2', 'bar2', 5);
$cache->set('foo3', 'bar3', 5);

sleep(6);

$expiredItems = $cache->clearExpiredItems();
var_dump($expiredItems);

/* 
    array(2) {
    [0]=>
    string(4) "foo2"
    [1]=>
    string(4) "foo3"
    }
*/
```

---

## Membuat Skema Data

Skema data perlu dibuat sebelum driver MySQL dan SQLite digunakan untuk pertama kali.

API ini dapat digunakan untuk keperluan tersebut.

```php
$cache->rebuild();
```

Jika pengaturan `table` pada driver MySQL diubah, panggil lagi untuk membuat tabel baru.

Atau buat secara manual.

### MySQL

```sql
CREATE TABLE IF NOT EXISTS `cache_data` (
    `cache_key` varchar(40) NOT NULL,
    `cache_value` longtext,
    PRIMARY KEY (`cache_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### SQLite

```sql
CREATE TABLE IF NOT EXISTS cache_data (
    cache_key VARCHAR(40) PRIMARY KEY,
    cache_value LONGTEXT
);
```

---

## Garbage Collection

Untuk driver bawaan, mengaktifkan garbage collection akan otomatis menghapus item cache yang kedaluwarsa dari sistem Anda.

Gunakan parameter berikut:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Artinya, ada peluang 1% untuk menjalankan garbage collection. Hindari mengaturnya ke 100%, karena semua kunci akan dibaca dan diperiksa satu per satu tanpa perlu.

Contoh:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Anda dapat mengaktifkan garbage collection cukup dengan `gc_enable`.

### Catatan

Driver **Redis**, **Memcache**, dan **Memcached** tidak memerlukan ini, karena item yang kedaluwarsa dihapus secara otomatis.

---

## Berkontribusi

Terima kasih atas minat Anda untuk berkontribusi pada proyek kami! Kami menyambut kontribusi dari siapa saja. Sebelum memulai, luangkan waktu sejenak untuk membaca pedoman di bawah ini:

### Pedoman

- Fork repositori ini dan buat branch Anda dari master.
- Pastikan kode Anda mengikuti gaya dan konvensi penulisan kode kami.
- Jaga agar kode Anda ringkas, terdokumentasi dengan baik, dan modular.
- Tulis pesan commit yang jelas dan menerangkan tujuan perubahan Anda.
- Uji perubahan Anda secara menyeluruh untuk memastikan tidak ada masalah baru.
- Pastikan kode Anda berhasil di-build tanpa kesalahan atau peringatan.
- Perbarui dokumentasi terkait, termasuk file README jika perlu.
- Kirim pull request (PR) ke branch master repositori asli.

### Pengujian Kode

Lingkungan pengembangan didefinisikan di `compose.yaml`. Lingkungan ini menjalankan PHP dengan semua ekstensi yang diperlukan, bersama MySQL, Redis (dengan pengguna ACL), Memcached, dan MongoDB. Komputer Anda hanya memerlukan Docker dengan Compose v2.

Jalankan lingkungan dan pasang dependensi:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Jalankan semua pengujian, atau hanya sebagian:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Buat laporan cakupan kode di `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Gunakan versi PHP lain (default-nya 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Pengujian driver APC dilewati di PHP 8, karena fungsi APC tidak tersedia di sana.

Hentikan lingkungan dan hapus datanya:

```bash
docker compose down
```

- Jika ID pengguna Anda bukan 1000, atur `HOST_UID` dan `HOST_GID`, misalnya di file `.env`.
- Tidak ada port yang dibuka ke host. Gunakan `docker compose exec` untuk mengakses layanan, misalnya `docker compose exec redis redis-cli`.

Image all-in-one di `tests/Fixture/docker` masih tersedia melalui `composer test:docker:build` dan `composer test:docker:run`.

---

## Penulis

Dibuat oleh **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Bahasa Indonesia)](https://terryl.in/id/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Proyek lain dari penulis: [PCDIY](https://pcdiy.com) — alat online dan konverter file gratis untuk media dan kode.

## Lisensi

MIT
