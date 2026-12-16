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
  <strong>Español</strong> ·
  <a href="README.pt.md">Português</a> ·
  <a href="README.it.md">Italiano</a> ·
  <a href="README.ru.md">Русский</a> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

El almacenamiento en caché es una técnica habitual para mejorar el rendimiento y una función básica de muchos frameworks y bibliotecas. Una interfaz común permite que las bibliotecas usen implementaciones de caché existentes en lugar de crear las suyas. PSR-6 resuelve esta necesidad, pero su carácter formal y detallado complica los casos de uso sencillos. PSR-16 es un enfoque más simple: una interfaz estándar simplificada para situaciones comunes, fácil de hacer compatible con PSR-6.

***Caso de uso***

Simple Cache se utiliza en [Cache Master](https://github.com/terrylinooo/cache-master), un [plugin de caché para WordPress](https://wordpress.org/plugins/cache-master/), con un rendimiento excelente. Pruébalo si gestionas sitios WordPress; no te defraudará.

#### Controladores integrados

Los parámetros obligatorios están marcados con un asterisco (*).

| Nombre del controlador | `($driver)` | Módulos PHP | `($config)`                                                           |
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

- **WinCache** queda excluido de las pruebas unitarias, ya que solo se usa en Windows y las pruebas se ejecutan en Linux.
- `unix_socket` está vacío de forma predeterminada y acepta la ruta absoluta de un archivo de socket de dominio Unix. Si se define, se ignoran `host` y `port`.

El siguiente comando muestra la lista de módulos PHP instalados.

```bash
php -m
```
Antes de usar un controlador, asegúrate de que los módulos PHP necesarios estén instalados en tu sistema.

---

## Índice

- Instalación
- Uso
    - Cache
        - Controladores integrados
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
- Crear el esquema de datos
    - MySQL
    - SQLite
- Recolección de basura
- Contribuir
- Autor
- Licencia

---

## Instalación

```bash
composer require shieldon/simple-cache
```

## Uso

### `Cache`

La clase `Cache` es un adaptador que acepta cualquier instancia de `Psr\SimpleCache\CacheInterface` y que además incluye controladores integrados.

####  __construct(`$driver = ''`, `$config = []`)

Crea un gestor de caché con el controlador de archivos.

Ejemplo:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

El nombre de un controlador integrado o un controlador PSR-16 que implemente `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Un array de parámetros que se pasa a un controlador integrado.

Ejemplo:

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

Estos métodos de la API están definidos en `Psr\SimpleCache\CacheInterface`. Consulta el [documento PSR-16](https://www.php-fig.org/psr/psr-16/) para una explicación detallada.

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

Ten en cuenta que **$ttl** acepta `null`, `int` y `DateInterval`. `null` significa que la clave no caduca nunca hasta que se elimina.

Ejemplo:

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

Ejemplo:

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

Ejemplo:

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

Ejemplo:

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

Ten en cuenta que **$ttl** acepta `null`, `int` y `DateInterval`. `null` significa que la clave no caduca nunca hasta que se elimina.

Ejemplo:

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

Ejemplo:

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

Ejemplo:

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

Ejemplo:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Nota*: Los controladores **Memcache** y **Memcached** solo borran sus propios elementos y no afectan a otras aplicaciones del mismo servidor.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Este método devuelve una lista de las claves de caché eliminadas.

*Nota*: Los controladores **Redis**, **Memcache** y **Memcached** siempre devuelven un array vacío. Consulta la sección *Recolección de basura* más abajo.

Ejemplo:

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

## Crear el esquema de datos

Es necesario crear el esquema de datos antes de usar por primera vez los controladores MySQL y SQLite.

Puedes usar esta API para ello.

```php
$cache->rebuild();
```

Si cambias el ajuste `table` del controlador MySQL, vuelve a llamarla para crear la nueva tabla.

También puedes crearlo manualmente.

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

## Recolección de basura

En los controladores integrados, activar la recolección de basura elimina automáticamente de tu sistema los elementos de caché caducados.

Usa los siguientes parámetros:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Esto supone una probabilidad del 1 % de ejecutar la recolección de basura. Evita fijarla en el 100 %, ya que se leerían y comprobarían innecesariamente todas las claves una a una.

Ejemplo:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Puedes activar la recolección de basura solo con `gc_enable`.

### Nota

Los controladores **Redis**, **Memcache** y **Memcached** no lo necesitan, ya que los elementos caducados se eliminan automáticamente.

---

## Contribuir

¡Gracias por tu interés en contribuir a nuestro proyecto! Agradecemos las contribuciones de todo el mundo. Antes de empezar, dedica un momento a leer las siguientes pautas:

### Pautas

- Haz un fork del repositorio y crea tu rama a partir de master.
- Asegúrate de que tu código siga nuestro estilo y nuestras convenciones.
- Mantén tu código conciso, bien documentado y modular.
- Escribe mensajes de commit claros que describan el propósito de tus cambios.
- Prueba a fondo tus cambios para asegurarte de que no introducen problemas nuevos.
- Asegúrate de que tu código se compile correctamente, sin errores ni advertencias.
- Actualiza la documentación correspondiente, incluidos los archivos README si es necesario.
- Envía una pull request (PR) a la rama master del repositorio original.

### Pruebas del código

El entorno de desarrollo está definido en `compose.yaml`. Ejecuta PHP con todas las extensiones necesarias, junto con MySQL, Redis (con un usuario ACL), Memcached y MongoDB. En tu equipo solo necesitas Docker con Compose v2.

Inicia el entorno e instala las dependencias:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Ejecuta todas las pruebas o solo algunas:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Genera el informe de cobertura de código en `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Usa otra versión de PHP (la predeterminada es 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Las pruebas del controlador APC se omiten en PHP 8, porque allí las funciones APC no están disponibles.

Detén el entorno y elimina sus datos:

```bash
docker compose down
```

- Si tu ID de usuario no es 1000, define `HOST_UID` y `HOST_GID`, por ejemplo en un archivo `.env`.
- No se publica ningún puerto en el host. Usa `docker compose exec` para acceder a un servicio, por ejemplo `docker compose exec redis redis-cli`.

La imagen todo en uno de `tests/Fixture/docker` sigue disponible mediante `composer test:docker:build` y `composer test:docker:run`.

---

## Autor

Creado por **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Español)](https://terryl.in/es/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Del mismo autor: [PCDIY](https://pcdiy.com) — herramientas en línea y conversores de archivos gratuitos para multimedia y código.

## Licencia

MIT
