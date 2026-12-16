# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <strong>English</strong> ·
  <a href="readmes/README.zh-tw.md">繁體中文</a> ·
  <a href="readmes/README.zh-cn.md">简体中文</a> ·
  <a href="readmes/README.ja.md">日本語</a> ·
  <a href="readmes/README.ko.md">한국어</a> ·
  <a href="readmes/README.fr.md">Français</a> ·
  <a href="readmes/README.de.md">Deutsch</a> ·
  <a href="readmes/README.es.md">Español</a> ·
  <a href="readmes/README.pt.md">Português</a> ·
  <a href="readmes/README.it.md">Italiano</a> ·
  <a href="readmes/README.ru.md">Русский</a> ·
  <a href="readmes/README.tr.md">Türkçe</a> ·
  <a href="readmes/README.vi.md">Tiếng Việt</a> ·
  <a href="readmes/README.id.md">Bahasa Indonesia</a> ·
  <a href="readmes/README.ar.md">العربية</a>
</p>

Caching is a common technique for improving performance, and a staple feature of many frameworks and libraries. A shared interface lets libraries use existing caching implementations instead of creating their own. PSR-6 addresses this, but its formal and verbose nature complicates simple use cases. PSR-16 is a simpler approach: a streamlined standard interface for common situations that is easy to make compatible with PSR-6.

***Showcase***

Simple Cache is used in [Cache Master](https://github.com/terrylinooo/cache-master), a [WordPress cache plugin](https://wordpress.org/plugins/cache-master/), and it performs excellently. Check it out if you're running WordPress sites; it won't let you down.

#### Built-in drivers

The required parameters are marked by an asterisk (*).

| Driver name  | `($driver)` | PHP modules | `($config)`                                                           |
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

Note:

- **WinCache** is excluded from unit testing, since it is only used on Windows and the tests run on Linux.
- `unix_socket` is empty by default and accepts the absolute path of a Unix domain socket file. If it is set, `host` and `port` are ignored.

The following command displays a list of the installed PHP modules.

```bash
php -m
```
Before using a driver, make sure the required PHP modules are installed on your system.

---

## Table of Contents

- Install
- Usage
    - Cache
        - Built-in drivers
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
- Build Data Schema
    - MySQL
    - SQLite
- Garbage Collection
- Contributing
- Author
- License

---

## Install

```bash
composer require shieldon/simple-cache
```

## Usage

### `Cache`

The `Cache` class is an adapter that accepts any instance of `Psr\SimpleCache\CacheInterface`, and also comes with built-in drivers.

####  __construct(`$driver = ''`, `$config = []`)

Create a cache handler using the file driver.

Example:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

The name of a built-in driver, or a PSR-16 driver that implements `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

An array of parameters that is passed to a built-in driver.

Example:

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

These API methods are defined in `Psr\SimpleCache\CacheInterface`. Please check out the [PSR-16 document](https://www.php-fig.org/psr/psr-16/) for a detailed explanation.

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

Note that **$ttl** accepts `null`, `int` and `DateInterval`. `null` means that the key never expires until it is deleted.

Example:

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

Example:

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

Example:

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

Example:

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

Note that **$ttl** accepts `null`, `int` and `DateInterval`. `null` means that the key never expires until it is deleted.

Example:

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

Example:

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

Example:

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

Example:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Note*: The **Memcache** and **Memcached** drivers only clear their own items, and don't affect other applications on the same server.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

This method returns a list of the deleted cache keys.

*Note*: The **Redis**, **Memcache** and **Memcached** drivers always return an empty array. See the *Garbage Collection* section below.

Example:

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

## Build Data Schema

The data schema needs to be built before using the MySQL and SQLite drivers for the first time.

This API can be used for this purpose.

```php
$cache->rebuild();
```

If the `table` setting of the MySQL driver is changed, call it again to create the new table.

Or build it manually.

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

For the built-in drivers, enabling garbage collection automatically clears expired cache items from your system.

Use the following parameters:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

This gives a 1% probability of running garbage collection. Avoid setting it to 100%, as it would unnecessarily fetch and check all keys one by one.

Example:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

You can enable garbage collection with `gc_enable` alone.

### Note

The **Redis**, **Memcache** and **Memcached** drivers don't need this, as expired items are cleared automatically.

---

## Contributing

Thank you for your interest in contributing to our project! We welcome contributions from everyone. Before getting started, please take a moment to review the guidelines below:

### Guidelines

- Fork the repository and create your branch from master.
- Make sure your code follows our coding style and conventions.
- Keep your code concise, well-documented and modular.
- Write clear commit messages that describe the purpose of your changes.
- Test your changes thoroughly to ensure they don't introduce any new issues.
- Make sure your code builds successfully without any errors or warnings.
- Update the relevant documentation, including the README files if necessary.
- Submit a pull request (PR) to the master branch of the original repository.

### Code Testing

The development environment is defined in `compose.yaml`. It runs PHP with all the required extensions, together with MySQL, Redis (with an ACL user), Memcached and MongoDB. All you need on your machine is Docker with Compose v2.

Start the environment and install the dependencies:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Run all tests, or only some of them:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Generate the code coverage report in `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Use another PHP version (the default is 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

The tests of the APC driver are skipped on PHP 8, because the APC functions are not available there.

Stop the environment and remove its data:

```bash
docker compose down
```

- If your user ID is not 1000, set `HOST_UID` and `HOST_GID`, for example in a `.env` file.
- No ports are published to the host. Use `docker compose exec` to access a service, for example `docker compose exec redis redis-cli`.

The all-in-one image in `tests/Fixture/docker` is still available through `composer test:docker:build` and `composer test:docker:run`.

---

## Author

Created by **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (English)](https://terryl.in/en/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Also by the author: [PCDIY](https://pcdiy.com) — free online tools and file converters for media and code.

## License

MIT
