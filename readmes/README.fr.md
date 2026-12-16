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
  <strong>Français</strong> ·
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

La mise en cache est une technique courante pour améliorer les performances et une fonctionnalité de base de nombreux frameworks et bibliothèques. Une interface commune permet aux bibliothèques d'utiliser des implémentations de cache existantes au lieu de créer la leur. PSR-6 répond à ce besoin, mais son caractère formel et verbeux complique les cas d'usage simples. PSR-16 propose une approche plus simple : une interface standard allégée pour les situations courantes, facile à rendre compatible avec PSR-6.

***Exemple d'utilisation***

Simple Cache est utilisé dans [Cache Master](https://github.com/terrylinooo/cache-master), une [extension de cache pour WordPress](https://wordpress.org/plugins/cache-master/), avec d'excellentes performances. Essayez-la si vous gérez des sites WordPress ; vous ne serez pas déçu.

#### Pilotes intégrés

Les paramètres obligatoires sont signalés par un astérisque (*).

| Nom du pilote | `($driver)` | Modules PHP | `($config)`                                                           |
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

Remarque :

- **WinCache** est exclu des tests unitaires, car il n'est utilisé que sous Windows et les tests s'exécutent sous Linux.
- `unix_socket` est vide par défaut et accepte le chemin absolu d'un fichier de socket de domaine Unix. S'il est défini, `host` et `port` sont ignorés.

La commande suivante affiche la liste des modules PHP installés.

```bash
php -m
```
Avant d'utiliser un pilote, assurez-vous que les modules PHP requis sont installés sur votre système.

---

## Table des matières

- Installation
- Utilisation
    - Cache
        - Pilotes intégrés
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
- Créer le schéma de données
    - MySQL
    - SQLite
- Ramasse-miettes
- Contribuer
- Auteur
- Licence

---

## Installation

```bash
composer require shieldon/simple-cache
```

## Utilisation

### `Cache`

La classe `Cache` est un adaptateur qui accepte toute instance de `Psr\SimpleCache\CacheInterface` et fournit également des pilotes intégrés.

####  __construct(`$driver = ''`, `$config = []`)

Créez un gestionnaire de cache avec le pilote de fichiers.

Exemple :

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Le nom d'un pilote intégré, ou un pilote PSR-16 qui implémente `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Un tableau de paramètres transmis à un pilote intégré.

Exemple :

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

Ces méthodes de l'API sont définies dans `Psr\SimpleCache\CacheInterface`. Consultez le [document PSR-16](https://www.php-fig.org/psr/psr-16/) pour une explication détaillée.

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

Notez que **$ttl** accepte `null`, `int` et `DateInterval`. `null` signifie que la clé n'expire jamais, jusqu'à sa suppression.

Exemple :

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

Exemple :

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

Exemple :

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

Exemple :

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

Notez que **$ttl** accepte `null`, `int` et `DateInterval`. `null` signifie que la clé n'expire jamais, jusqu'à sa suppression.

Exemple :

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

Exemple :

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

Exemple :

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

Exemple :

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Remarque* : Les pilotes **Memcache** et **Memcached** n'effacent que leurs propres éléments et n'affectent pas les autres applications du même serveur.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Cette méthode renvoie la liste des clés de cache supprimées.

*Remarque* : Les pilotes **Redis**, **Memcache** et **Memcached** renvoient toujours un tableau vide. Voir la section *Ramasse-miettes* ci-dessous.

Exemple :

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

## Créer le schéma de données

Le schéma de données doit être créé avant la première utilisation des pilotes MySQL et SQLite.

Cette API permet de le faire.

```php
$cache->rebuild();
```

Si le paramètre `table` du pilote MySQL est modifié, appelez-la à nouveau pour créer la nouvelle table.

Vous pouvez aussi le créer manuellement.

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

## Ramasse-miettes

Pour les pilotes intégrés, l'activation du ramasse-miettes supprime automatiquement les éléments de cache expirés de votre système.

Utilisez les paramètres suivants :

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Le ramasse-miettes a ainsi 1 % de probabilité de s'exécuter. Évitez de la fixer à 100 %, car toutes les clés seraient inutilement lues et vérifiées une par une.

Exemple :
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Vous pouvez activer le ramasse-miettes avec le seul paramètre `gc_enable`.

### Remarque

Les pilotes **Redis**, **Memcache** et **Memcached** n'en ont pas besoin, car les éléments expirés sont supprimés automatiquement.

---

## Contribuer

Merci de l'intérêt que vous portez à notre projet ! Toutes les contributions sont les bienvenues. Avant de commencer, veuillez prendre un moment pour lire les consignes ci-dessous :

### Consignes

- Forkez le dépôt et créez votre branche à partir de master.
- Assurez-vous que votre code respecte notre style et nos conventions.
- Gardez un code concis, bien documenté et modulaire.
- Rédigez des messages de commit clairs qui décrivent l'objectif de vos modifications.
- Testez soigneusement vos modifications afin de ne pas introduire de nouveaux problèmes.
- Assurez-vous que votre code se construit sans erreur ni avertissement.
- Mettez à jour la documentation concernée, y compris les fichiers README si nécessaire.
- Soumettez une pull request (PR) vers la branche master du dépôt d'origine.

### Tests du code

L'environnement de développement est défini dans `compose.yaml`. Il exécute PHP avec toutes les extensions requises, ainsi que MySQL, Redis (avec un utilisateur ACL), Memcached et MongoDB. Votre machine n'a besoin que de Docker avec Compose v2.

Démarrez l'environnement et installez les dépendances :

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Exécutez tous les tests, ou seulement certains :

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Générez le rapport de couverture du code dans `tests/report` :

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Utilisez une autre version de PHP (7.4 par défaut) :

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Les tests du pilote APC sont ignorés sous PHP 8, car les fonctions APC n'y sont pas disponibles.

Arrêtez l'environnement et supprimez ses données :

```bash
docker compose down
```

- Si votre identifiant utilisateur n'est pas 1000, définissez `HOST_UID` et `HOST_GID`, par exemple dans un fichier `.env`.
- Aucun port n'est publié sur l'hôte. Utilisez `docker compose exec` pour accéder à un service, par exemple `docker compose exec redis redis-cli`.

L'image tout-en-un de `tests/Fixture/docker` reste disponible via `composer test:docker:build` et `composer test:docker:run`.

---

## Auteur

Créé par **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Français)](https://terryl.in/fr/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Du même auteur : [PCDIY](https://pcdiy.com) — outils en ligne et convertisseurs de fichiers gratuits pour les médias et le code.

## Licence

MIT
