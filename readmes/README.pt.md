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
  <strong>Português</strong> ·
  <a href="README.it.md">Italiano</a> ·
  <a href="README.ru.md">Русский</a> ·
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

O cache é uma técnica comum para melhorar o desempenho e um recurso básico de muitos frameworks e bibliotecas. Uma interface comum permite que as bibliotecas usem implementações de cache existentes em vez de criar as suas próprias. A PSR-6 atende a essa necessidade, mas seu caráter formal e detalhado complica os casos de uso simples. A PSR-16 é uma abordagem mais simples: uma interface padrão enxuta para situações comuns, fácil de tornar compatível com a PSR-6.

***Caso de uso***

O Simple Cache é usado no [Cache Master](https://github.com/terrylinooo/cache-master), um [plugin de cache para WordPress](https://wordpress.org/plugins/cache-master/), com excelente desempenho. Experimente se você administra sites WordPress; ele não vai decepcionar.

#### Drivers integrados

Os parâmetros obrigatórios são marcados com um asterisco (*).

| Nome do driver | `($driver)` | Módulos PHP | `($config)`                                                           |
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

Observação:

- O **WinCache** não faz parte dos testes unitários, pois só é usado no Windows e os testes são executados no Linux.
- `unix_socket` é vazio por padrão e aceita o caminho absoluto de um arquivo de socket de domínio Unix. Se for definido, `host` e `port` serão ignorados.

O comando a seguir exibe a lista dos módulos PHP instalados.

```bash
php -m
```
Antes de usar um driver, verifique se os módulos PHP necessários estão instalados no seu sistema.

---

## Índice

- Instalação
- Uso
    - Cache
        - Drivers integrados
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
- Criar o esquema de dados
    - MySQL
    - SQLite
- Coleta de lixo
- Contribuição
- Autor
- Licença

---

## Instalação

```bash
composer require shieldon/simple-cache
```

## Uso

### `Cache`

A classe `Cache` é um adaptador que aceita qualquer instância de `Psr\SimpleCache\CacheInterface` e também inclui drivers integrados.

####  __construct(`$driver = ''`, `$config = []`)

Crie um gerenciador de cache usando o driver de arquivos.

Exemplo:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

O nome de um driver integrado ou um driver PSR-16 que implemente `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Um array de parâmetros passado para um driver integrado.

Exemplo:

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

Esses métodos da API são definidos em `Psr\SimpleCache\CacheInterface`. Consulte o [documento da PSR-16](https://www.php-fig.org/psr/psr-16/) para uma explicação detalhada.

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

Observe que **$ttl** aceita `null`, `int` e `DateInterval`. `null` significa que a chave nunca expira até ser excluída.

Exemplo:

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

Exemplo:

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

Exemplo:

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

Exemplo:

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

Observe que **$ttl** aceita `null`, `int` e `DateInterval`. `null` significa que a chave nunca expira até ser excluída.

Exemplo:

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

Exemplo:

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

Exemplo:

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

Exemplo:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Observação*: Os drivers **Memcache** e **Memcached** limpam apenas os próprios itens e não afetam outras aplicações no mesmo servidor.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Este método retorna uma lista das chaves de cache excluídas.

*Observação*: Os drivers **Redis**, **Memcache** e **Memcached** sempre retornam um array vazio. Consulte a seção *Coleta de lixo* abaixo.

Exemplo:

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

## Criar o esquema de dados

O esquema de dados precisa ser criado antes do primeiro uso dos drivers MySQL e SQLite.

Esta API pode ser usada para isso.

```php
$cache->rebuild();
```

Se a configuração `table` do driver MySQL for alterada, chame-a novamente para criar a nova tabela.

Ou crie-o manualmente.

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

## Coleta de lixo

Nos drivers integrados, ativar a coleta de lixo remove automaticamente do seu sistema os itens de cache expirados.

Use os seguintes parâmetros:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Isso representa 1% de probabilidade de executar a coleta de lixo. Evite definir 100%, pois todas as chaves seriam lidas e verificadas uma a uma sem necessidade.

Exemplo:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Você pode ativar a coleta de lixo usando apenas `gc_enable`.

### Observação

Os drivers **Redis**, **Memcache** e **Memcached** não precisam disso, pois os itens expirados são removidos automaticamente.

---

## Contribuição

Obrigado pelo interesse em contribuir com o nosso projeto! Contribuições de todos são bem-vindas. Antes de começar, reserve um momento para ler as diretrizes abaixo:

### Diretrizes

- Faça um fork do repositório e crie sua branch a partir da master.
- Verifique se o seu código segue nosso estilo e nossas convenções.
- Mantenha o código conciso, bem documentado e modular.
- Escreva mensagens de commit claras que descrevam o objetivo das suas alterações.
- Teste bem as suas alterações para garantir que elas não introduzam novos problemas.
- Verifique se o seu código é compilado com sucesso, sem erros nem avisos.
- Atualize a documentação relevante, incluindo os arquivos README, se necessário.
- Envie um pull request (PR) para a branch master do repositório original.

### Testes do código

O ambiente de desenvolvimento é definido em `compose.yaml`. Ele executa o PHP com todas as extensões necessárias, além de MySQL, Redis (com um usuário ACL), Memcached e MongoDB. Na sua máquina, você só precisa do Docker com o Compose v2.

Inicie o ambiente e instale as dependências:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Execute todos os testes ou apenas alguns deles:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Gere o relatório de cobertura de código em `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Use outra versão do PHP (o padrão é 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Os testes do driver APC são ignorados no PHP 8, pois as funções APC não estão disponíveis nele.

Pare o ambiente e remova os dados dele:

```bash
docker compose down
```

- Se o seu ID de usuário não for 1000, defina `HOST_UID` e `HOST_GID`, por exemplo em um arquivo `.env`.
- Nenhuma porta é publicada no host. Use `docker compose exec` para acessar um serviço, por exemplo `docker compose exec redis redis-cli`.

A imagem completa em `tests/Fixture/docker` continua disponível por meio de `composer test:docker:build` e `composer test:docker:run`.

---

## Autor

Criado por **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Português)](https://terryl.in/pt/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Do mesmo autor: [PCDIY](https://pcdiy.com) — ferramentas online e conversores de arquivos gratuitos para mídia e código.

## Licença

MIT
