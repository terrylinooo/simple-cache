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
  <strong>Italiano</strong> ·
  <a href="README.ru.md">Русский</a> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

La cache è una tecnica comune per migliorare le prestazioni e una funzionalità di base di molti framework e librerie. Un'interfaccia comune consente alle librerie di usare implementazioni di cache esistenti invece di crearne di proprie. PSR-6 risponde a questa esigenza, ma la sua natura formale e prolissa complica i casi d'uso semplici. PSR-16 è un approccio più semplice: un'interfaccia standard snella per le situazioni comuni, facile da rendere compatibile con PSR-6.

***Caso d'uso***

Simple Cache è utilizzato in [Cache Master](https://github.com/terrylinooo/cache-master), un [plugin di cache per WordPress](https://wordpress.org/plugins/cache-master/), con prestazioni eccellenti. Provalo se gestisci siti WordPress: non ti deluderà.

#### Driver integrati

I parametri obbligatori sono contrassegnati da un asterisco (*).

| Nome del driver | `($driver)` | Moduli PHP  | `($config)`                                                           |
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

Nota:

- **WinCache** è escluso dai test unitari, poiché si usa solo su Windows e i test vengono eseguiti su Linux.
- `unix_socket` è vuoto per impostazione predefinita e accetta il percorso assoluto di un file socket di dominio Unix. Se è impostato, `host` e `port` vengono ignorati.

Il comando seguente mostra l'elenco dei moduli PHP installati.

```bash
php -m
```
Prima di usare un driver, assicurati che i moduli PHP richiesti siano installati nel sistema.

---

## Indice

- Installazione
- Utilizzo
    - Cache
        - Driver integrati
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
- Creare lo schema dei dati
    - MySQL
    - SQLite
- Garbage collection
- Contribuire
- Autore
- Licenza

---

## Installazione

```bash
composer require shieldon/simple-cache
```

## Utilizzo

### `Cache`

La classe `Cache` è un adattatore che accetta qualsiasi istanza di `Psr\SimpleCache\CacheInterface` e offre anche driver integrati.

####  __construct(`$driver = ''`, `$config = []`)

Crea un gestore di cache usando il driver per file.

Esempio:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Il nome di un driver integrato oppure un driver PSR-16 che implementa `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Un array di parametri passato a un driver integrato.

Esempio:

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

Questi metodi dell'API sono definiti in `Psr\SimpleCache\CacheInterface`. Per una spiegazione dettagliata, consulta il [documento PSR-16](https://www.php-fig.org/psr/psr-16/).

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

Nota che **$ttl** accetta `null`, `int` e `DateInterval`. `null` significa che la chiave non scade mai finché non viene eliminata.

Esempio:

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

Esempio:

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

Esempio:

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

Esempio:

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

Nota che **$ttl** accetta `null`, `int` e `DateInterval`. `null` significa che la chiave non scade mai finché non viene eliminata.

Esempio:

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

Esempio:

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

Esempio:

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

Esempio:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Nota*: I driver **Memcache** e **Memcached** cancellano solo i propri elementi e non influiscono sulle altre applicazioni dello stesso server.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Questo metodo restituisce un elenco delle chiavi di cache eliminate.

*Nota*: I driver **Redis**, **Memcache** e **Memcached** restituiscono sempre un array vuoto. Consulta la sezione *Garbage collection* più avanti.

Esempio:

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

## Creare lo schema dei dati

Lo schema dei dati deve essere creato prima di usare per la prima volta i driver MySQL e SQLite.

A questo scopo puoi usare questa API.

```php
$cache->rebuild();
```

Se modifichi l'impostazione `table` del driver MySQL, chiamala di nuovo per creare la nuova tabella.

Oppure crealo manualmente.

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

## Garbage collection

Per i driver integrati, attivando la garbage collection gli elementi di cache scaduti vengono rimossi automaticamente dal sistema.

Usa i seguenti parametri:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

In questo modo la garbage collection ha l'1% di probabilità di essere eseguita. Evita di impostarla al 100%, perché tutte le chiavi verrebbero lette e controllate una per una inutilmente.

Esempio:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Puoi attivare la garbage collection anche solo con `gc_enable`.

### Nota

I driver **Redis**, **Memcache** e **Memcached** non ne hanno bisogno, perché gli elementi scaduti vengono rimossi automaticamente.

---

## Contribuire

Grazie per il tuo interesse a contribuire al nostro progetto! I contributi di tutti sono benvenuti. Prima di iniziare, dedica un momento alla lettura delle linee guida seguenti:

### Linee guida

- Fai un fork del repository e crea il tuo branch da master.
- Assicurati che il codice segua il nostro stile e le nostre convenzioni.
- Mantieni il codice conciso, ben documentato e modulare.
- Scrivi messaggi di commit chiari che descrivano lo scopo delle modifiche.
- Testa a fondo le modifiche per assicurarti che non introducano nuovi problemi.
- Assicurati che la build del codice riesca senza errori né avvisi.
- Aggiorna la documentazione pertinente, inclusi i file README se necessario.
- Invia una pull request (PR) al branch master del repository originale.

### Test del codice

L'ambiente di sviluppo è definito in `compose.yaml`. Esegue PHP con tutte le estensioni richieste, insieme a MySQL, Redis (con un utente ACL), Memcached e MongoDB. Sul tuo computer serve solo Docker con Compose v2.

Avvia l'ambiente e installa le dipendenze:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Esegui tutti i test o solo alcuni:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Genera il report di copertura del codice in `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Usa un'altra versione di PHP (quella predefinita è 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

I test del driver APC vengono saltati su PHP 8, perché lì le funzioni APC non sono disponibili.

Arresta l'ambiente e rimuovi i suoi dati:

```bash
docker compose down
```

- Se il tuo ID utente non è 1000, imposta `HOST_UID` e `HOST_GID`, ad esempio in un file `.env`.
- Nessuna porta viene pubblicata sull'host. Usa `docker compose exec` per accedere a un servizio, ad esempio `docker compose exec redis redis-cli`.

L'immagine all-in-one in `tests/Fixture/docker` è ancora disponibile tramite `composer test:docker:build` e `composer test:docker:run`.

---

## Autore

Creato da **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Italiano)](https://terryl.in/it/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Dello stesso autore: [PCDIY](https://pcdiy.com) — strumenti online e convertitori di file gratuiti per contenuti multimediali e codice.

## Licenza

MIT
