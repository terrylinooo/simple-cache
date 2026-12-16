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
  <a href="README.ru.md">Русский</a> ·
  <strong>Türkçe</strong> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

Önbellekleme, performansı artırmak için yaygın kullanılan bir tekniktir ve birçok framework ile kütüphanenin temel özelliklerindendir. Ortak bir arayüz, kütüphanelerin kendi çözümlerini geliştirmek yerine mevcut önbellek uygulamalarını kullanmasını sağlar. PSR-6 bu ihtiyacı karşılar, ancak resmî ve ayrıntılı yapısı basit kullanım durumlarını karmaşıklaştırır. PSR-16 daha basit bir yaklaşımdır: yaygın durumlar için, PSR-6 ile kolayca uyumlu hâle getirilebilen sade bir standart arayüz.

***Örnek Kullanım***

Simple Cache, bir [WordPress önbellek eklentisi](https://wordpress.org/plugins/cache-master/) olan [Cache Master](https://github.com/terrylinooo/cache-master) içinde kullanılır ve mükemmel performans gösterir. WordPress siteleri yönetiyorsanız göz atın; sizi hayal kırıklığına uğratmaz.

#### Yerleşik sürücüler

Zorunlu parametreler yıldız (*) ile işaretlenmiştir.

| Sürücü adı   | `($driver)` | PHP modülleri | `($config)`                                                           |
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

Not:

- **WinCache** yalnızca Windows'ta kullanıldığı ve testler Linux'ta çalıştığı için birim testlerine dahil değildir.
- `unix_socket` varsayılan olarak boştur ve bir Unix alan soketi dosyasının mutlak yolunu kabul eder. Ayarlanırsa `host` ve `port` yok sayılır.

Aşağıdaki komut, yüklü PHP modüllerinin listesini gösterir.

```bash
php -m
```
Bir sürücüyü kullanmadan önce gerekli PHP modüllerinin sisteminizde yüklü olduğundan emin olun.

---

## İçindekiler

- Kurulum
- Kullanım
    - Cache
        - Yerleşik sürücüler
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
- Veri Şemasını Oluşturma
    - MySQL
    - SQLite
- Çöp Toplama
- Katkıda Bulunma
- Yazar
- Lisans

---

## Kurulum

```bash
composer require shieldon/simple-cache
```

## Kullanım

### `Cache`

`Cache` sınıfı, her `Psr\SimpleCache\CacheInterface` örneğini kabul eden ve ayrıca yerleşik sürücülerle gelen bir adaptördür.

####  __construct(`$driver = ''`, `$config = []`)

Dosya sürücüsünü kullanarak bir önbellek işleyicisi oluşturun.

Örnek:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Yerleşik bir sürücünün adı veya `Psr\SimpleCache\CacheInterface` arayüzünü uygulayan bir PSR-16 sürücüsü.

#### `$config`

(array)

Yerleşik bir sürücüye aktarılan parametre dizisi.

Örnek:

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

Bu API metotları `Psr\SimpleCache\CacheInterface` içinde tanımlanmıştır. Ayrıntılı açıklama için [PSR-16 belgesine](https://www.php-fig.org/psr/psr-16/) bakın.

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

**$ttl** değerinin `null`, `int` ve `DateInterval` kabul ettiğini unutmayın. `null`, anahtarın silinene kadar süresinin dolmayacağı anlamına gelir.

Örnek:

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

Örnek:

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

Örnek:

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

Örnek:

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

**$ttl** değerinin `null`, `int` ve `DateInterval` kabul ettiğini unutmayın. `null`, anahtarın silinene kadar süresinin dolmayacağı anlamına gelir.

Örnek:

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

Örnek:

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

Örnek:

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

Örnek:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Not*: **Memcache** ve **Memcached** sürücüleri yalnızca kendi öğelerini temizler ve aynı sunucudaki diğer uygulamaları etkilemez.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Bu metot, silinen önbellek anahtarlarının listesini döndürür.

*Not*: **Redis**, **Memcache** ve **Memcached** sürücüleri her zaman boş bir dizi döndürür. Aşağıdaki *Çöp Toplama* bölümüne bakın.

Örnek:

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

## Veri Şemasını Oluşturma

MySQL ve SQLite sürücülerini ilk kez kullanmadan önce veri şemasının oluşturulması gerekir.

Bunun için bu API kullanılabilir.

```php
$cache->rebuild();
```

MySQL sürücüsünün `table` ayarı değiştirilirse yeni tabloyu oluşturmak için tekrar çağırın.

Ya da elle oluşturun.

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

## Çöp Toplama

Yerleşik sürücülerde çöp toplamayı etkinleştirmek, süresi dolan önbellek öğelerini sisteminizden otomatik olarak temizler.

Aşağıdaki parametreleri kullanın:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Bu, çöp toplamanın %1 olasılıkla çalışması demektir. %100 olarak ayarlamaktan kaçının; aksi hâlde tüm anahtarlar gereksiz yere tek tek okunup denetlenir.

Örnek:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Çöp toplamayı yalnızca `gc_enable` ile de etkinleştirebilirsiniz.

### Not

Süresi dolan öğeler otomatik olarak temizlendiği için **Redis**, **Memcache** ve **Memcached** sürücülerinin buna ihtiyacı yoktur.

---

## Katkıda Bulunma

Projemize katkıda bulunmaya gösterdiğiniz ilgi için teşekkür ederiz! Herkesin katkısına açığız. Başlamadan önce lütfen aşağıdaki kurallara göz atın:

### Kurallar

- Depoyu fork edin ve dalınızı master üzerinden oluşturun.
- Kodunuzun kodlama stilimize ve kurallarımıza uyduğundan emin olun.
- Kodunuzu kısa, iyi belgelenmiş ve modüler tutun.
- Değişikliklerinizin amacını açıklayan net commit mesajları yazın.
- Yeni sorunlara yol açmadığından emin olmak için değişikliklerinizi kapsamlı biçimde test edin.
- Kodunuzun hata veya uyarı olmadan derlendiğinden emin olun.
- Gerekirse README dosyaları da dahil olmak üzere ilgili belgeleri güncelleyin.
- Özgün deponun master dalına bir pull request (PR) gönderin.

### Kod Testi

Geliştirme ortamı `compose.yaml` içinde tanımlanmıştır. Gerekli tüm eklentileri içeren PHP'yi MySQL, Redis (bir ACL kullanıcısıyla), Memcached ve MongoDB ile birlikte çalıştırır. Bilgisayarınızda yalnızca Compose v2 içeren Docker bulunması yeterlidir.

Ortamı başlatın ve bağımlılıkları yükleyin:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Tüm testleri veya yalnızca bazılarını çalıştırın:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Kod kapsamı raporunu `tests/report` içinde oluşturun:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Başka bir PHP sürümü kullanın (varsayılan 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

APC fonksiyonları PHP 8'de bulunmadığından APC sürücüsünün testleri bu sürümde atlanır.

Ortamı durdurun ve verilerini kaldırın:

```bash
docker compose down
```

- Kullanıcı kimliğiniz 1000 değilse `HOST_UID` ve `HOST_GID` değerlerini örneğin bir `.env` dosyasında ayarlayın.
- Ana makineye hiçbir port açılmaz. Bir servise erişmek için `docker compose exec` kullanın; örneğin `docker compose exec redis redis-cli`.

`tests/Fixture/docker` içindeki hepsi bir arada imaj, `composer test:docker:build` ve `composer test:docker:run` ile kullanılmaya devam edebilir.

---

## Yazar

**Terry Lin** tarafından oluşturuldu — [terryl.in](https://terryl.in) · [Blog (Türkçe)](https://terryl.in/tr/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Yazarın diğer projesi: [PCDIY](https://pcdiy.com) — medya ve kod için ücretsiz çevrimiçi araçlar ve dosya dönüştürücüler.

## Lisans

MIT
