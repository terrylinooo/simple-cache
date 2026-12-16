# PSR-16 Simple Cache

| GitHub Action | Scrutinizer CI | Code Coverage | Code Quality | Quality Gate | Security Rating |
| ------------- | --------------- | ------------- | ------------ | ------------ | --------------- |
| ![build](https://github.com/terrylinooo/simple-cache/workflows/build/badge.svg?branch=master) | [![Build Status](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/build.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/build-status/master) |  [![codecov](https://codecov.io/gh/terrylinooo/simple-cache/graph/badge.svg?branch=master)](https://codecov.io/gh/terrylinooo/simple-cache) |  [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/terrylinooo/simple-cache/?branch=master) | [![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) | [![Security Rating](https://sonarcloud.io/api/project_badges/measure?project=terrylinooo_simple-cache&metric=security_rating)](https://sonarcloud.io/summary/new_code?id=terrylinooo_simple-cache) |

<p>
  <a href="../README.md">English</a> ·
  <a href="README.zh-tw.md">繁體中文</a> ·
  <a href="README.zh-cn.md">简体中文</a> ·
  <a href="README.ja.md">日本語</a> ·
  <strong>한국어</strong> ·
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

캐싱은 성능을 높이는 일반적인 기법이며 많은 프레임워크와 라이브러리의 기본 기능입니다. 공통 인터페이스가 있으면 라이브러리는 직접 구현하지 않고 기존 캐시 구현을 사용할 수 있습니다. PSR-6가 이 문제를 다루지만, 형식적이고 장황해서 간단한 용도에는 오히려 복잡합니다. PSR-16은 더 단순한 접근 방식으로, 일반적인 상황을 위한 간결한 표준 인터페이스를 제공하며 PSR-6와도 쉽게 호환되게 할 수 있습니다.

***활용 사례***

Simple Cache는 [WordPress 캐시 플러그인](https://wordpress.org/plugins/cache-master/)인 [Cache Master](https://github.com/terrylinooo/cache-master)에 사용되고 있으며 성능이 매우 뛰어납니다. WordPress 사이트를 운영한다면 한번 사용해 보세요. 실망하지 않을 것입니다.

#### 내장 드라이버

필수 매개변수는 별표(*)로 표시되어 있습니다.

| 드라이버 이름 | `($driver)` | PHP 모듈    | `($config)`                                                           |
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

참고:

- **WinCache**는 Windows에서만 사용되고 테스트는 Linux 환경에서 실행되므로 단위 테스트에서 제외됩니다.
- `unix_socket`은 기본적으로 비어 있으며 Unix 도메인 소켓 파일의 절대 경로를 지정할 수 있습니다. 설정하면 `host`와 `port`는 무시됩니다.

다음 명령은 설치된 PHP 모듈 목록을 표시합니다.

```bash
php -m
```
드라이버를 사용하기 전에 필요한 PHP 모듈이 시스템에 설치되어 있는지 확인하세요.

---

## 목차

- 설치
- 사용법
    - Cache
        - 내장 드라이버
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
- 데이터 스키마 생성
    - MySQL
    - SQLite
- 가비지 컬렉션
- 기여하기
- 제작자
- 라이선스

---

## 설치

```bash
composer require shieldon/simple-cache
```

## 사용법

### `Cache`

`Cache` 클래스는 `Psr\SimpleCache\CacheInterface`의 모든 인스턴스를 받을 수 있는 어댑터이며 내장 드라이버도 제공합니다.

####  __construct(`$driver = ''`, `$config = []`)

파일 드라이버로 캐시 핸들러를 생성합니다.

예시:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

내장 드라이버의 이름 또는 `Psr\SimpleCache\CacheInterface`를 구현한 PSR-16 드라이버입니다.

#### `$config`

(array)

내장 드라이버에 전달되는 매개변수 배열입니다.

예시:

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

이 API 메서드들은 `Psr\SimpleCache\CacheInterface`에 정의되어 있습니다. 자세한 설명은 [PSR-16 문서](https://www.php-fig.org/psr/psr-16/)를 참고하세요.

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

**$ttl**에는 `null`, `int`, `DateInterval`을 사용할 수 있습니다. `null`은 키가 삭제될 때까지 만료되지 않음을 의미합니다.

예시:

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

예시:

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

예시:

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

예시:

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

**$ttl**에는 `null`, `int`, `DateInterval`을 사용할 수 있습니다. `null`은 키가 삭제될 때까지 만료되지 않음을 의미합니다.

예시:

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

예시:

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

예시:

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

예시:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*참고*: **Memcache** 및 **Memcached** 드라이버는 자신의 항목만 지우며 같은 서버의 다른 애플리케이션에는 영향을 주지 않습니다.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

이 메서드는 삭제된 캐시 키 목록을 반환합니다.

*참고*: **Redis**, **Memcache**, **Memcached** 드라이버는 항상 빈 배열을 반환합니다. 아래의 *가비지 컬렉션* 섹션을 참고하세요.

예시:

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

## 데이터 스키마 생성

MySQL 및 SQLite 드라이버를 처음 사용하기 전에 데이터 스키마를 생성해야 합니다.

이 API를 사용하여 생성할 수 있습니다.

```php
$cache->rebuild();
```

MySQL 드라이버의 `table` 설정을 변경한 경우 다시 호출하여 새 테이블을 생성하세요.

또는 직접 생성할 수도 있습니다.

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

## 가비지 컬렉션

내장 드라이버에서 가비지 컬렉션을 활성화하면 만료된 캐시 항목이 시스템에서 자동으로 삭제됩니다.

다음 매개변수를 사용하세요:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

이 설정은 1%의 확률로 가비지 컬렉션을 실행합니다. 100%로 설정하면 모든 키를 하나씩 불필요하게 가져와 검사하므로 피하세요.

예시:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

`gc_enable`만 설정해도 가비지 컬렉션을 활성화할 수 있습니다.

### 참고

**Redis**, **Memcache**, **Memcached** 드라이버는 만료된 항목이 자동으로 삭제되므로 이 기능이 필요하지 않습니다.

---

## 기여하기

프로젝트 기여에 관심을 가져 주셔서 감사합니다! 누구나 기여할 수 있습니다. 시작하기 전에 아래 가이드라인을 잠시 살펴봐 주세요:

### 가이드라인

- 저장소를 포크하고 master에서 브랜치를 생성하세요.
- 코드가 프로젝트의 코딩 스타일과 규칙을 따르는지 확인하세요.
- 코드를 간결하고 모듈화된 상태로 유지하고 충분히 문서화하세요.
- 변경 목적을 설명하는 명확한 커밋 메시지를 작성하세요.
- 변경 사항을 철저히 테스트하여 새로운 문제가 생기지 않았는지 확인하세요.
- 코드가 오류나 경고 없이 빌드되는지 확인하세요.
- 필요한 경우 README 파일을 포함한 관련 문서를 업데이트하세요.
- 원본 저장소의 master 브랜치로 풀 리퀘스트(PR)를 제출하세요.

### 코드 테스트

개발 환경은 `compose.yaml`에 정의되어 있습니다. 필요한 확장이 모두 포함된 PHP와 함께 MySQL, Redis(ACL 사용자 포함), Memcached, MongoDB를 실행합니다. 컴퓨터에는 Docker와 Compose v2만 있으면 됩니다.

환경을 시작하고 의존성을 설치합니다:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

전체 테스트 또는 일부 테스트만 실행합니다:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

`tests/report`에 코드 커버리지 보고서를 생성합니다:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

다른 PHP 버전을 사용합니다(기본값은 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

PHP 8에서는 APC 함수를 사용할 수 없으므로 APC 드라이버 테스트를 건너뜁니다.

환경을 중지하고 데이터를 삭제합니다:

```bash
docker compose down
```

- 사용자 ID가 1000이 아니면 `.env` 파일 등에서 `HOST_UID`와 `HOST_GID`를 설정하세요.
- 호스트에 공개되는 포트는 없습니다. 서비스에 접근하려면 `docker compose exec`를 사용하세요. 예: `docker compose exec redis redis-cli`.

`tests/Fixture/docker`의 올인원 이미지도 `composer test:docker:build`와 `composer test:docker:run`으로 계속 사용할 수 있습니다.

---

## 제작자

**Terry Lin** 제작 — [terryl.in](https://terryl.in) · [Blog (한국어)](https://terryl.in/ko/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

제작자의 다른 프로젝트: [PCDIY](https://pcdiy.com/ko/) — 미디어와 코드를 위한 무료 온라인 도구 및 파일 변환기.

## 라이선스

MIT
