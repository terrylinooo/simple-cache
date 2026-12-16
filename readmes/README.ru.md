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
  <strong>Русский</strong> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

Кэширование — распространённый способ повысить производительность и базовая возможность многих фреймворков и библиотек. Общий интерфейс позволяет библиотекам использовать готовые реализации кэша вместо создания собственных. PSR-6 решает эту задачу, но из-за формальности и многословности усложняет простые сценарии. PSR-16 предлагает более простой подход: лаконичный стандартный интерфейс для типичных ситуаций, который легко сделать совместимым с PSR-6.

***Пример использования***

Simple Cache используется в [Cache Master](https://github.com/terrylinooo/cache-master) — [плагине кэширования для WordPress](https://wordpress.org/plugins/cache-master/) — и показывает отличную производительность. Попробуйте его, если у вас есть сайты на WordPress: он вас не подведёт.

#### Встроенные драйверы

Обязательные параметры отмечены звёздочкой (*).

| Название драйвера | `($driver)` | Модули PHP  | `($config)`                                                           |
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

Примечание:

- **WinCache** исключён из модульного тестирования, так как используется только в Windows, а тесты выполняются в Linux.
- `unix_socket` по умолчанию пуст и принимает абсолютный путь к файлу доменного сокета Unix. Если он задан, `host` и `port` игнорируются.

Следующая команда выводит список установленных модулей PHP.

```bash
php -m
```
Перед использованием драйвера убедитесь, что в системе установлены необходимые модули PHP.

---

## Содержание

- Установка
- Использование
    - Cache
        - Встроенные драйверы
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
- Создание схемы данных
    - MySQL
    - SQLite
- Сборка мусора
- Участие в разработке
- Автор
- Лицензия

---

## Установка

```bash
composer require shieldon/simple-cache
```

## Использование

### `Cache`

Класс `Cache` — это адаптер, который принимает любой экземпляр `Psr\SimpleCache\CacheInterface`, а также содержит встроенные драйверы.

####  __construct(`$driver = ''`, `$config = []`)

Создайте обработчик кэша с файловым драйвером.

Пример:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Название встроенного драйвера или драйвер PSR-16, реализующий `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Массив параметров, передаваемый встроенному драйверу.

Пример:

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

Эти методы API определены в `Psr\SimpleCache\CacheInterface`. Подробное описание см. в [документе PSR-16](https://www.php-fig.org/psr/psr-16/).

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

Обратите внимание: **$ttl** принимает `null`, `int` и `DateInterval`. `null` означает, что срок действия ключа не истекает, пока он не будет удалён.

Пример:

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

Пример:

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

Пример:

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

Пример:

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

Обратите внимание: **$ttl** принимает `null`, `int` и `DateInterval`. `null` означает, что срок действия ключа не истекает, пока он не будет удалён.

Пример:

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

Пример:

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

Пример:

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

Пример:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Примечание*: Драйверы **Memcache** и **Memcached** очищают только собственные записи и не затрагивают другие приложения на том же сервере.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Этот метод возвращает список удалённых ключей кэша.

*Примечание*: Драйверы **Redis**, **Memcache** и **Memcached** всегда возвращают пустой массив. См. раздел *Сборка мусора* ниже.

Пример:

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

## Создание схемы данных

Перед первым использованием драйверов MySQL и SQLite необходимо создать схему данных.

Для этого можно использовать этот API.

```php
$cache->rebuild();
```

Если вы изменили параметр `table` драйвера MySQL, вызовите его ещё раз, чтобы создать новую таблицу.

Или создайте схему вручную.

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

## Сборка мусора

Если включить сборку мусора для встроенных драйверов, просроченные записи кэша будут автоматически удаляться из системы.

Используйте следующие параметры:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

При таких значениях сборка мусора запускается с вероятностью 1 %. Не устанавливайте 100 %, иначе все ключи будут без необходимости считываться и проверяться по одному.

Пример:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Чтобы включить сборку мусора, достаточно указать только `gc_enable`.

### Примечание

Драйверам **Redis**, **Memcache** и **Memcached** это не нужно, так как просроченные записи удаляются автоматически.

---

## Участие в разработке

Спасибо за интерес к участию в нашем проекте! Мы рады любому вкладу. Прежде чем начать, ознакомьтесь, пожалуйста, с рекомендациями ниже:

### Рекомендации

- Сделайте форк репозитория и создайте свою ветку от master.
- Убедитесь, что ваш код соответствует нашему стилю и соглашениям.
- Пишите лаконичный, хорошо документированный и модульный код.
- Пишите понятные сообщения к коммитам, описывающие цель изменений.
- Тщательно тестируйте изменения, чтобы они не создавали новых проблем.
- Убедитесь, что код собирается без ошибок и предупреждений.
- Обновите соответствующую документацию, при необходимости включая файлы README.
- Отправьте pull request (PR) в ветку master исходного репозитория.

### Тестирование кода

Среда разработки описана в `compose.yaml`. В ней запускаются PHP со всеми необходимыми расширениями, а также MySQL, Redis (с пользователем ACL), Memcached и MongoDB. На вашем компьютере нужен только Docker с Compose v2.

Запустите среду и установите зависимости:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Запустите все тесты или только часть из них:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Создайте отчёт о покрытии кода в `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Используйте другую версию PHP (по умолчанию 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

В PHP 8 тесты драйвера APC пропускаются, так как функции APC там недоступны.

Остановите среду и удалите её данные:

```bash
docker compose down
```

- Если ваш идентификатор пользователя не 1000, задайте `HOST_UID` и `HOST_GID`, например в файле `.env`.
- Порты на хосте не публикуются. Для доступа к сервису используйте `docker compose exec`, например `docker compose exec redis redis-cli`.

Универсальный образ из `tests/Fixture/docker` по-прежнему доступен через `composer test:docker:build` и `composer test:docker:run`.

---

## Автор

Создано **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Русский)](https://terryl.in/ru/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Другой проект автора: [PCDIY](https://pcdiy.com) — бесплатные онлайн-инструменты и конвертеры файлов для медиа и кода.

## Лицензия

MIT
