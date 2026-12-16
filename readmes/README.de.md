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
  <strong>Deutsch</strong> ·
  <a href="README.es.md">Español</a> ·
  <a href="README.pt.md">Português</a> ·
  <a href="README.it.md">Italiano</a> ·
  <a href="README.ru.md">Русский</a> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

Caching ist eine gängige Technik zur Leistungssteigerung und gehört bei vielen Frameworks und Bibliotheken zum Standard. Dank einer gemeinsamen Schnittstelle können Bibliotheken vorhandene Cache-Implementierungen nutzen, statt eigene zu entwickeln. PSR-6 leistet das, ist für einfache Anwendungsfälle aber recht formal und umständlich. PSR-16 ist ein einfacherer Ansatz: eine schlanke Standardschnittstelle für gängige Situationen, die sich leicht mit PSR-6 kompatibel machen lässt.

***Praxisbeispiel***

Simple Cache kommt in [Cache Master](https://github.com/terrylinooo/cache-master) zum Einsatz, einem [Cache-Plugin für WordPress](https://wordpress.org/plugins/cache-master/), und überzeugt dort mit hervorragender Leistung. Probieren Sie es aus, wenn Sie WordPress-Websites betreiben; es wird Sie nicht enttäuschen.

#### Integrierte Treiber

Pflichtparameter sind mit einem Sternchen (*) gekennzeichnet.

| Treibername  | `($driver)` | PHP-Module  | `($config)`                                                           |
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

Hinweis:

- **WinCache** ist von den Unit-Tests ausgenommen, da es nur unter Windows verwendet wird und die Tests unter Linux laufen.
- `unix_socket` ist standardmäßig leer und akzeptiert den absoluten Pfad einer Unix-Domain-Socket-Datei. Ist der Wert gesetzt, werden `host` und `port` ignoriert.

Der folgende Befehl zeigt eine Liste der installierten PHP-Module an.

```bash
php -m
```
Stellen Sie vor der Verwendung eines Treibers sicher, dass die erforderlichen PHP-Module auf Ihrem System installiert sind.

---

## Inhaltsverzeichnis

- Installation
- Verwendung
    - Cache
        - Integrierte Treiber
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
- Datenschema erstellen
    - MySQL
    - SQLite
- Garbage Collection
- Mitwirken
- Autor
- Lizenz

---

## Installation

```bash
composer require shieldon/simple-cache
```

## Verwendung

### `Cache`

Die Klasse `Cache` ist ein Adapter, der jede Instanz von `Psr\SimpleCache\CacheInterface` akzeptiert und zusätzlich integrierte Treiber mitbringt.

####  __construct(`$driver = ''`, `$config = []`)

Erstellen Sie einen Cache-Handler mit dem Dateitreiber.

Beispiel:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Der Name eines integrierten Treibers oder ein PSR-16-Treiber, der `Psr\SimpleCache\CacheInterface` implementiert.

#### `$config`

(array)

Ein Array mit Parametern, das an einen integrierten Treiber übergeben wird.

Beispiel:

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

Diese API-Methoden sind in `Psr\SimpleCache\CacheInterface` definiert. Eine ausführliche Erklärung finden Sie im [PSR-16-Dokument](https://www.php-fig.org/psr/psr-16/).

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

Beachten Sie, dass **$ttl** die Werte `null`, `int` und `DateInterval` akzeptiert. `null` bedeutet, dass der Schlüssel nie abläuft, bis er gelöscht wird.

Beispiel:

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

Beispiel:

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

Beispiel:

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

Beispiel:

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

Beachten Sie, dass **$ttl** die Werte `null`, `int` und `DateInterval` akzeptiert. `null` bedeutet, dass der Schlüssel nie abläuft, bis er gelöscht wird.

Beispiel:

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

Beispiel:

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

Beispiel:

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

Beispiel:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Hinweis*: Die Treiber **Memcache** und **Memcached** löschen nur ihre eigenen Einträge und beeinträchtigen keine anderen Anwendungen auf demselben Server.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Diese Methode gibt eine Liste der gelöschten Cache-Schlüssel zurück.

*Hinweis*: Die Treiber **Redis**, **Memcache** und **Memcached** geben immer ein leeres Array zurück. Siehe den Abschnitt *Garbage Collection* weiter unten.

Beispiel:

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

## Datenschema erstellen

Vor der ersten Verwendung der MySQL- und SQLite-Treiber muss das Datenschema erstellt werden.

Dafür können Sie diese API verwenden.

```php
$cache->rebuild();
```

Wenn Sie die Einstellung `table` des MySQL-Treibers ändern, rufen Sie sie erneut auf, um die neue Tabelle zu erstellen.

Oder erstellen Sie es manuell.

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

Wenn Sie bei den integrierten Treibern die Garbage Collection aktivieren, werden abgelaufene Cache-Einträge automatisch von Ihrem System entfernt.

Verwenden Sie die folgenden Parameter:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Damit wird die Garbage Collection mit einer Wahrscheinlichkeit von 1 % ausgeführt. Vermeiden Sie 100 %, da sonst unnötigerweise alle Schlüssel einzeln abgerufen und geprüft werden.

Beispiel:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Sie können die Garbage Collection auch allein mit `gc_enable` aktivieren.

### Hinweis

Die Treiber **Redis**, **Memcache** und **Memcached** benötigen dies nicht, da abgelaufene Einträge automatisch entfernt werden.

---

## Mitwirken

Vielen Dank für Ihr Interesse, zu unserem Projekt beizutragen! Beiträge von allen sind willkommen. Bitte nehmen Sie sich vorab einen Moment Zeit für die folgenden Richtlinien:

### Richtlinien

- Forken Sie das Repository und erstellen Sie Ihren Branch von master.
- Achten Sie darauf, dass Ihr Code unserem Programmierstil und unseren Konventionen entspricht.
- Halten Sie Ihren Code kompakt, gut dokumentiert und modular.
- Schreiben Sie klare Commit-Nachrichten, die den Zweck Ihrer Änderungen beschreiben.
- Testen Sie Ihre Änderungen gründlich, damit keine neuen Probleme entstehen.
- Stellen Sie sicher, dass Ihr Code ohne Fehler oder Warnungen gebaut wird.
- Aktualisieren Sie die zugehörige Dokumentation, bei Bedarf auch die README-Dateien.
- Reichen Sie einen Pull Request (PR) für den master-Branch des ursprünglichen Repositorys ein.

### Code testen

Die Entwicklungsumgebung ist in `compose.yaml` definiert. Sie umfasst PHP mit allen erforderlichen Erweiterungen sowie MySQL, Redis (mit einem ACL-Benutzer), Memcached und MongoDB. Auf Ihrem Rechner benötigen Sie nur Docker mit Compose v2.

Starten Sie die Umgebung und installieren Sie die Abhängigkeiten:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Führen Sie alle oder nur einzelne Tests aus:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Erzeugen Sie den Code-Coverage-Bericht in `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Verwenden Sie eine andere PHP-Version (Standard ist 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Die Tests des APC-Treibers werden unter PHP 8 übersprungen, da die APC-Funktionen dort nicht verfügbar sind.

Stoppen Sie die Umgebung und entfernen Sie ihre Daten:

```bash
docker compose down
```

- Wenn Ihre Benutzer-ID nicht 1000 ist, setzen Sie `HOST_UID` und `HOST_GID`, zum Beispiel in einer `.env`-Datei.
- Es werden keine Ports auf dem Host veröffentlicht. Greifen Sie mit `docker compose exec` auf einen Dienst zu, zum Beispiel `docker compose exec redis redis-cli`.

Das All-in-one-Image in `tests/Fixture/docker` ist weiterhin über `composer test:docker:build` und `composer test:docker:run` verfügbar.

---

## Autor

Erstellt von **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Deutsch)](https://terryl.in/de/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Ebenfalls vom Autor: [PCDIY](https://pcdiy.com) — kostenlose Online-Tools und Dateikonverter für Medien und Code.

## Lizenz

MIT
