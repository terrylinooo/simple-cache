# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <a href="../README.md">English</a> ·
  <a href="README.zh-tw.md">繁體中文</a> ·
  <strong>简体中文</strong> ·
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
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

缓存是提升性能的常见技术，也是许多框架和库的基本功能。有了通用的接口，库就可以直接使用现有的缓存实现，而不必自己重新开发。PSR-6 解决了这个问题，但其设计较为正式且繁琐，使简单的使用场景变得复杂。PSR-16 采用更简单的方式：为常见场景提供精简的标准接口，并且能轻松与 PSR-6 兼容。

***实际应用***

[Cache Master](https://github.com/terrylinooo/cache-master) 这款 [WordPress 缓存插件](https://wordpress.org/plugins/cache-master/)就使用了 Simple Cache，性能表现十分出色。如果你在运营 WordPress 网站，不妨试试，它不会让你失望。

#### 内置驱动

必填参数以星号 (*) 标示。

| 驱动名称     | `($driver)` | PHP 模块    | `($config)`                                                           |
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

注意：

- **WinCache** 不在单元测试范围内，因为它只能在 Windows 上使用，而测试是在 Linux 环境中运行的。
- `unix_socket` 默认为空，可填写 Unix 域套接字文件的绝对路径。设置后将忽略 `host` 和 `port`。

以下命令会列出已安装的 PHP 模块。

```bash
php -m
```
使用驱动之前，请确认系统已安装所需的 PHP 模块。

---

## 目录

- 安装
- 使用方法
    - Cache
        - 内置驱动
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
- 创建数据表结构
    - MySQL
    - SQLite
- 垃圾回收
- 参与贡献
- 作者
- 许可证

---

## 安装

```bash
composer require shieldon/simple-cache
```

## 使用方法

### `Cache`

`Cache` 类是一个适配器，可接受任何 `Psr\SimpleCache\CacheInterface` 的实例，同时也提供内置驱动。

####  __construct(`$driver = ''`, `$config = []`)

使用文件驱动创建缓存对象。

示例：

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

内置驱动的名称，或实现了 `Psr\SimpleCache\CacheInterface` 的 PSR-16 驱动。

#### `$config`

(array)

传递给内置驱动的参数数组。

示例：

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

这些 API 方法定义于 `Psr\SimpleCache\CacheInterface`，详细说明请参阅 [PSR-16 文档](https://www.php-fig.org/psr/psr-16/)。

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

请注意，**$ttl** 可接受 `null`、`int` 和 `DateInterval`。`null` 表示该键永不过期，直到被删除为止。

示例：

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

示例：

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

示例：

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

示例：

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

请注意，**$ttl** 可接受 `null`、`int` 和 `DateInterval`。`null` 表示该键永不过期，直到被删除为止。

示例：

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

示例：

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

示例：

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

示例：

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*注意*：**Memcache** 和 **Memcached** 驱动只会清除自己的项目，不会影响同一台服务器上的其他应用程序。

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

此方法返回已删除的缓存键列表。

*注意*：**Redis**、**Memcache** 和 **Memcached** 驱动始终返回空数组，请参阅下方的*垃圾回收*章节。

示例：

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

## 创建数据表结构

首次使用 MySQL 和 SQLite 驱动之前，需要先创建数据表结构。

可以使用这个 API 来创建。

```php
$cache->rebuild();
```

如果更改了 MySQL 驱动的 `table` 设置，请再次调用以创建新的数据表。

也可以手动创建。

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

## 垃圾回收

对内置驱动启用垃圾回收后，系统会自动清除过期的缓存项目。

使用以下参数：

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

这表示有 1% 的概率执行垃圾回收。请避免设为 100%，否则每次都会不必要地逐一读取并检查所有的键。

示例：
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

只设置 `gc_enable` 也可以启用垃圾回收。

### 注意

**Redis**、**Memcache** 和 **Memcached** 驱动不需要此功能，因为过期的项目会自动清除。

---

## 参与贡献

感谢你有兴趣为本项目做贡献！我们欢迎每个人的参与。开始之前，请先花点时间阅读以下准则：

### 贡献准则

- Fork 本仓库，并从 master 创建你的分支。
- 确保代码符合我们的代码风格和约定。
- 保持代码简洁、模块化，并附有完善的说明。
- 编写清晰的 commit 信息，说明更改的目的。
- 充分测试你的更改，确保没有引入新的问题。
- 确保代码能够成功构建，没有任何错误或警告。
- 更新相关文档，必要时也包括 README 文件。
- 向原始仓库的 master 分支提交 pull request (PR)。

### 代码测试

开发环境定义在 `compose.yaml` 中，包含已安装所有必需扩展的 PHP，以及 MySQL、Redis（含一个 ACL 用户）、Memcached 和 MongoDB。你的电脑只需安装 Docker 和 Compose v2。

启动环境并安装依赖：

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

运行全部测试，或只运行其中一部分：

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

在 `tests/report` 中生成代码覆盖率报告：

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

使用其他 PHP 版本（默认为 7.4）：

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

在 PHP 8 上会跳过 APC 驱动的测试，因为该版本没有 APC 函数。

停止环境并删除其数据：

```bash
docker compose down
```

- 如果你的用户 ID 不是 1000，请设置 `HOST_UID` 和 `HOST_GID`，例如写在 `.env` 文件中。
- 不会向主机开放任何端口。请使用 `docker compose exec` 访问服务，例如 `docker compose exec redis redis-cli`。

`tests/Fixture/docker` 中的一体化镜像仍可通过 `composer test:docker:build` 和 `composer test:docker:run` 使用。

---

## 作者

由 **Terry Lin** 创建 — [terryl.in](https://terryl.in) · [Blog (简体中文)](https://terryl.in/zh-cn/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

作者的其他作品：[PCDIY](https://pcdiy.com) — 免费的在线工具和文件转换器，适用于音视频媒体和代码。

## 许可证

MIT
