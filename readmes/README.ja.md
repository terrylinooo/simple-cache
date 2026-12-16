# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <a href="../README.md">English</a> ·
  <a href="README.zh-tw.md">繁體中文</a> ·
  <a href="README.zh-cn.md">简体中文</a> ·
  <strong>日本語</strong> ·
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

キャッシュはパフォーマンスを向上させる一般的な手法で、多くのフレームワークやライブラリに欠かせない機能です。共通のインターフェースがあれば、ライブラリは独自の実装を作らずに既存のキャッシュ実装を利用できます。PSR-6 はこの課題に対応しましたが、形式的で冗長なため、単純な用途では複雑になりがちです。PSR-16 はよりシンプルなアプローチで、一般的な用途向けの簡潔な標準インターフェースを提供し、PSR-6 との互換性も容易に確保できます。

***採用例***

Simple Cache は [WordPress のキャッシュプラグイン](https://wordpress.org/plugins/cache-master/)である [Cache Master](https://github.com/terrylinooo/cache-master) で使われており、優れたパフォーマンスを発揮しています。WordPress サイトを運営している方は、ぜひお試しください。期待を裏切りません。

#### 組み込みドライバー

必須パラメーターにはアスタリスク (*) が付いています。

| ドライバー名 | `($driver)` | PHP モジュール | `($config)`                                                           |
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

- **WinCache** は Windows でのみ使用され、テストは Linux 環境で実行されるため、単体テストの対象外です。
- `unix_socket` はデフォルトでは空で、Unix ドメインソケットファイルの絶対パスを指定できます。設定すると `host` と `port` は無視されます。

次のコマンドで、インストール済みの PHP モジュールを一覧表示できます。

```bash
php -m
```
ドライバーを使用する前に、必要な PHP モジュールがシステムにインストールされていることを確認してください。

---

## 目次

- インストール
- 使い方
    - Cache
        - 組み込みドライバー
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
- データスキーマの作成
    - MySQL
    - SQLite
- ガベージコレクション
- コントリビューション
- 作者
- ライセンス

---

## インストール

```bash
composer require shieldon/simple-cache
```

## 使い方

### `Cache`

`Cache` クラスは、`Psr\SimpleCache\CacheInterface` の任意のインスタンスを受け取れるアダプターで、組み込みドライバーも備えています。

####  __construct(`$driver = ''`, `$config = []`)

ファイルドライバーを使ってキャッシュハンドラーを作成します。

例：

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

組み込みドライバーの名前、または `Psr\SimpleCache\CacheInterface` を実装した PSR-16 ドライバー。

#### `$config`

(array)

組み込みドライバーに渡されるパラメーターの配列。

例：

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

これらの API メソッドは `Psr\SimpleCache\CacheInterface` で定義されています。詳しくは [PSR-16 のドキュメント](https://www.php-fig.org/psr/psr-16/)を参照してください。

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

**$ttl** には `null`、`int`、`DateInterval` を指定できます。`null` の場合、キーは削除されるまで期限切れになりません。

例：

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

例：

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

例：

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

例：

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

**$ttl** には `null`、`int`、`DateInterval` を指定できます。`null` の場合、キーは削除されるまで期限切れになりません。

例：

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

例：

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

例：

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

例：

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*注意*：**Memcache** と **Memcached** ドライバーは自身の項目だけを消去し、同じサーバー上の他のアプリケーションには影響しません。

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

このメソッドは、削除されたキャッシュキーのリストを返します。

*注意*：**Redis**、**Memcache**、**Memcached** ドライバーは常に空の配列を返します。後述の「*ガベージコレクション*」を参照してください。

例：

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

## データスキーマの作成

MySQL と SQLite ドライバーを初めて使用する前に、データスキーマを作成する必要があります。

この API で作成できます。

```php
$cache->rebuild();
```

MySQL ドライバーの `table` 設定を変更した場合は、もう一度呼び出して新しいテーブルを作成してください。

手動で作成することもできます。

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

## ガベージコレクション

組み込みドライバーでガベージコレクションを有効にすると、期限切れのキャッシュ項目がシステムから自動的に削除されます。

次のパラメーターを使用します：

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

この設定では、1% の確率でガベージコレクションが実行されます。100% にすると、すべてのキーを 1 つずつ取得して確認する無駄な処理が発生するため、避けてください。

例：
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

`gc_enable` を指定するだけでもガベージコレクションを有効にできます。

### 注意

**Redis**、**Memcache**、**Memcached** ドライバーでは、期限切れの項目が自動的に削除されるため、この機能は必要ありません。

---

## コントリビューション

このプロジェクトへの貢献に関心をお寄せいただき、ありがとうございます！どなたからの貢献も歓迎します。始める前に、以下のガイドラインをご確認ください：

### ガイドライン

- リポジトリをフォークし、master からブランチを作成してください。
- コードがこのプロジェクトのコーディングスタイルと規約に従っていることを確認してください。
- コードは簡潔でモジュール化され、十分に文書化された状態を保ってください。
- 変更の目的がわかる明確なコミットメッセージを書いてください。
- 変更を十分にテストし、新たな問題が生じていないことを確認してください。
- エラーや警告なしでビルドできることを確認してください。
- 必要に応じて、README を含む関連ドキュメントを更新してください。
- 元のリポジトリの master ブランチにプルリクエスト (PR) を送ってください。

### コードのテスト

開発環境は `compose.yaml` で定義されています。必要な拡張機能をすべて備えた PHP のほか、MySQL、Redis（ACL ユーザー付き）、Memcached、MongoDB が動作します。お使いのマシンに必要なのは Docker と Compose v2 だけです。

環境を起動し、依存パッケージをインストールします：

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

すべてのテスト、または一部のテストだけを実行します：

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

コードカバレッジレポートを `tests/report` に生成します：

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

別の PHP バージョンを使用します（デフォルトは 7.4）：

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

PHP 8 では APC 関数を利用できないため、APC ドライバーのテストはスキップされます。

環境を停止し、データを削除します：

```bash
docker compose down
```

- ユーザー ID が 1000 でない場合は、`.env` ファイルなどで `HOST_UID` と `HOST_GID` を設定してください。
- ホストにはポートを公開しません。サービスへのアクセスには `docker compose exec` を使用してください。例：`docker compose exec redis redis-cli`。

`tests/Fixture/docker` のオールインワンイメージも、引き続き `composer test:docker:build` と `composer test:docker:run` で利用できます。

---

## 作者

**Terry Lin** によって開発されました — [terryl.in](https://terryl.in) · [Blog (日本語)](https://terryl.in/ja/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

作者のその他のプロジェクト：[PCDIY](https://pcdiy.com/ja/) — メディアとコードのための無料オンラインツールとファイル変換。

## ライセンス

MIT
