# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <a href="../README.md">English</a> ·
  <strong>繁體中文</strong> ·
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
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

快取是提升效能的常見技術，也是許多框架與函式庫的基本功能。有了共通的介面，函式庫就能直接使用現有的快取實作，不必自己重做一套。PSR-6 解決了這個問題，但它的設計較為正式且繁瑣，讓簡單的使用情境變得複雜。PSR-16 採取更簡單的做法：為常見情境提供精簡的標準介面，並且能輕鬆與 PSR-6 相容。

***實際應用***

[Cache Master](https://github.com/terrylinooo/cache-master) 這款 [WordPress 快取外掛](https://wordpress.org/plugins/cache-master/)就採用了 Simple Cache，效能表現十分出色。如果你有經營 WordPress 網站，歡迎試試看，不會讓你失望。

#### 內建驅動程式

必填參數以星號 (*) 標示。

| 驅動程式名稱 | `($driver)` | PHP 模組    | `($config)`                                                           |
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

- **WinCache** 不在單元測試範圍內，因為它只能在 Windows 上使用，而測試是在 Linux 環境執行。
- `unix_socket` 預設為空值，可填入 Unix domain socket 檔案的絕對路徑。設定後會忽略 `host` 與 `port`。

以下指令會列出已安裝的 PHP 模組。

```bash
php -m
```
使用驅動程式之前，請先確認系統已安裝所需的 PHP 模組。

---

## 目錄

- 安裝
- 使用方式
    - Cache
        - 內建驅動程式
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
- 建立資料表結構
    - MySQL
    - SQLite
- 垃圾回收
- 參與貢獻
- 作者
- 授權條款

---

## 安裝

```bash
composer require shieldon/simple-cache
```

## 使用方式

### `Cache`

`Cache` 類別是一個轉接器，可接受任何 `Psr\SimpleCache\CacheInterface` 的實例，同時也提供內建驅動程式。

####  __construct(`$driver = ''`, `$config = []`)

使用檔案驅動程式建立快取物件。

範例：

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

內建驅動程式的名稱，或是實作 `Psr\SimpleCache\CacheInterface` 的 PSR-16 驅動程式。

#### `$config`

(array)

傳給內建驅動程式的參數陣列。

範例：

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

這些 API 方法定義於 `Psr\SimpleCache\CacheInterface`，詳細說明請參閱 [PSR-16 文件](https://www.php-fig.org/psr/psr-16/)。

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

請注意，**$ttl** 可接受 `null`、`int` 與 `DateInterval`。`null` 表示該鍵永不過期，直到被刪除為止。

範例：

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

範例：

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

範例：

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

範例：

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

請注意，**$ttl** 可接受 `null`、`int` 與 `DateInterval`。`null` 表示該鍵永不過期，直到被刪除為止。

範例：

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

範例：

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

範例：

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

範例：

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*注意*：**Memcache** 與 **Memcached** 驅動程式只會清除自己的項目，不會影響同一台伺服器上的其他應用程式。

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

此方法會回傳已刪除的快取鍵清單。

*注意*：**Redis**、**Memcache** 與 **Memcached** 驅動程式一律回傳空陣列，請參閱下方的*垃圾回收*章節。

範例：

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

## 建立資料表結構

首次使用 MySQL 與 SQLite 驅動程式之前，必須先建立資料表結構。

可以使用這個 API 來建立。

```php
$cache->rebuild();
```

如果變更了 MySQL 驅動程式的 `table` 設定，請再呼叫一次以建立新的資料表。

也可以手動建立。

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

對內建驅動程式啟用垃圾回收後，系統會自動清除過期的快取項目。

使用以下參數：

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

這代表有 1% 的機率執行垃圾回收。請避免設為 100%，否則每次都會不必要地逐一讀取並檢查所有的鍵。

範例：
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

只設定 `gc_enable` 也可以啟用垃圾回收。

### 注意

**Redis**、**Memcache** 與 **Memcached** 驅動程式不需要此功能，因為過期的項目會自動清除。

---

## 參與貢獻

感謝你有興趣參與這個專案！我們歡迎每個人的貢獻。開始之前，請先花點時間閱讀以下準則：

### 貢獻準則

- Fork 此儲存庫，並從 master 建立你的分支。
- 確認程式碼符合我們的程式碼風格與慣例。
- 保持程式碼簡潔、模組化，並附上完整的說明。
- 撰寫清楚的 commit 訊息，說明變更的目的。
- 徹底測試你的變更，確保沒有引入新的問題。
- 確認程式碼能順利建置，沒有任何錯誤或警告。
- 更新相關文件，必要時也包括 README 檔案。
- 向原始儲存庫的 master 分支提交 pull request (PR)。

### 程式碼測試

開發環境定義於 `compose.yaml`，包含已安裝所有必要擴充套件的 PHP，以及 MySQL、Redis（含一個 ACL 使用者）、Memcached 與 MongoDB。你的電腦只需要安裝 Docker 與 Compose v2。

啟動環境並安裝相依套件：

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

執行全部測試，或只執行其中一部分：

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

在 `tests/report` 產生程式碼覆蓋率報告：

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

使用其他 PHP 版本（預設為 7.4）：

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

在 PHP 8 上會略過 APC 驅動程式的測試，因為該版本沒有 APC 函式。

停止環境並移除其資料：

```bash
docker compose down
```

- 如果你的使用者 ID 不是 1000，請設定 `HOST_UID` 與 `HOST_GID`，例如寫在 `.env` 檔案中。
- 不會對主機開放任何連接埠。請使用 `docker compose exec` 存取服務，例如 `docker compose exec redis redis-cli`。

`tests/Fixture/docker` 中的一體式映像檔仍可透過 `composer test:docker:build` 與 `composer test:docker:run` 使用。

---

## 作者

由 **Terry Lin** 開發 — [terryl.in](https://terryl.in) · [Blog (繁體中文)](https://terryl.in/zh-tw/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

作者的其他作品：[PCDIY](https://pcdiy.com/zh-tw/) — 免費的線上工具與檔案轉換器，適用於影音媒體與程式碼。

## 授權條款

MIT
