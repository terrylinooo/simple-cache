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
  <a href="README.tr.md">Türkçe</a> ·
  <a href="README.vi.md">Tiếng Việt</a> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <strong>العربية</strong>
</p>

التخزين المؤقت تقنية شائعة لتحسين الأداء، وميزة أساسية في كثير من أطر العمل والمكتبات. تتيح الواجهة المشتركة للمكتبات استخدام تطبيقات التخزين المؤقت الموجودة بدلًا من إنشاء تطبيقات خاصة بها. يعالج PSR-6 هذه المسألة، لكن طابعه الرسمي والمطوّل يعقّد حالات الاستخدام البسيطة. أما PSR-16 فهو نهج أبسط: واجهة قياسية مختصرة للحالات الشائعة يسهل جعلها متوافقة مع PSR-6.

***مثال من الواقع***

يُستخدم Simple Cache في [Cache Master](https://github.com/terrylinooo/cache-master)، وهي [إضافة تخزين مؤقت لـ WordPress](https://wordpress.org/plugins/cache-master/)، ويقدّم أداءً ممتازًا. جرّبها إذا كنت تدير مواقع WordPress؛ فلن تخيّب ظنك.

#### برامج التشغيل المدمجة

المعاملات المطلوبة مميّزة بعلامة النجمة (*).

| اسم برنامج التشغيل | `($driver)` | وحدات PHP   | `($config)`                                                           |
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

ملاحظة:

- **WinCache** مستثنى من اختبارات الوحدة، لأنه يُستخدم على Windows فقط بينما تعمل الاختبارات على Linux.
- قيمة `unix_socket` فارغة افتراضيًا، وتقبل المسار المطلق لملف مقبس نطاق Unix. عند تعيينها يتم تجاهل `host` و`port`.

يعرض الأمر التالي قائمة بوحدات PHP المثبّتة.

```bash
php -m
```
قبل استخدام أي برنامج تشغيل، تأكد من تثبيت وحدات PHP المطلوبة على نظامك.

---

## جدول المحتويات

- التثبيت
- الاستخدام
    - Cache
        - برامج التشغيل المدمجة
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
- إنشاء مخطط البيانات
    - MySQL
    - SQLite
- جمع البيانات المهملة
- المساهمة
- المؤلف
- الرخصة

---

## التثبيت

```bash
composer require shieldon/simple-cache
```

## الاستخدام

### `Cache`

الفئة `Cache` هي محوّل يقبل أي كائن من `Psr\SimpleCache\CacheInterface`، كما تتضمن برامج تشغيل مدمجة.

####  __construct(`$driver = ''`, `$config = []`)

أنشئ معالج تخزين مؤقت باستخدام برنامج تشغيل الملفات.

مثال:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

اسم برنامج تشغيل مدمج، أو برنامج تشغيل PSR-16 ينفّذ الواجهة `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

مصفوفة من المعاملات تُمرَّر إلى برنامج تشغيل مدمج.

مثال:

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

دوال API هذه معرّفة في `Psr\SimpleCache\CacheInterface`. يُرجى الاطلاع على [وثيقة PSR-16](https://www.php-fig.org/psr/psr-16/) للحصول على شرح مفصّل.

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

لاحظ أن **$ttl** يقبل `null` و`int` و`DateInterval`. وتعني القيمة `null` أن صلاحية المفتاح لا تنتهي أبدًا إلى أن يُحذف.

مثال:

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

مثال:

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

مثال:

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

مثال:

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

لاحظ أن **$ttl** يقبل `null` و`int` و`DateInterval`. وتعني القيمة `null` أن صلاحية المفتاح لا تنتهي أبدًا إلى أن يُحذف.

مثال:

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

مثال:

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

مثال:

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

مثال:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*ملاحظة*: لا يمسح برنامجا التشغيل **Memcache** و**Memcached** سوى عناصرهما الخاصة، ولا يؤثران في التطبيقات الأخرى على الخادم نفسه.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

تُرجع هذه الدالة قائمة بمفاتيح التخزين المؤقت المحذوفة.

*ملاحظة*: تُرجع برامج التشغيل **Redis** و**Memcache** و**Memcached** دائمًا مصفوفة فارغة. راجع قسم *جمع البيانات المهملة* أدناه.

مثال:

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

## إنشاء مخطط البيانات

يجب إنشاء مخطط البيانات قبل استخدام برنامجي التشغيل MySQL وSQLite للمرة الأولى.

يمكن استخدام هذه الدالة لهذا الغرض.

```php
$cache->rebuild();
```

إذا تغيّر الإعداد `table` لبرنامج تشغيل MySQL، فاستدعِها مرة أخرى لإنشاء الجدول الجديد.

أو أنشئه يدويًا.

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

## جمع البيانات المهملة

عند تفعيل جمع البيانات المهملة لبرامج التشغيل المدمجة، تُمسح عناصر التخزين المؤقت المنتهية الصلاحية من نظامك تلقائيًا.

استخدم المعاملات التالية:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

يعني ذلك أن احتمال تشغيل جمع البيانات المهملة هو 1%. تجنّب ضبطه على 100%، لأن ذلك يؤدي إلى جلب جميع المفاتيح وفحصها واحدًا تلو الآخر دون داعٍ.

مثال:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

يمكنك تفعيل جمع البيانات المهملة باستخدام `gc_enable` وحده.

### ملاحظة

لا تحتاج برامج التشغيل **Redis** و**Memcache** و**Memcached** إلى ذلك، لأن العناصر المنتهية الصلاحية تُمسح تلقائيًا.

---

## المساهمة

شكرًا لاهتمامك بالمساهمة في مشروعنا! نرحّب بمساهمات الجميع. قبل البدء، يُرجى تخصيص لحظة للاطلاع على الإرشادات أدناه:

### الإرشادات

- أنشئ نسخة (fork) من المستودع، ثم أنشئ فرعك انطلاقًا من master.
- تأكد من أن الكود الخاص بك يتبع أسلوب البرمجة والأعراف المعتمدة لدينا.
- اجعل الكود موجزًا وموثّقًا جيدًا ومقسّمًا إلى وحدات.
- اكتب رسائل commit واضحة تصف الغرض من تغييراتك.
- اختبر تغييراتك جيدًا للتأكد من أنها لا تسبب مشكلات جديدة.
- تأكد من بناء الكود بنجاح دون أي أخطاء أو تحذيرات.
- حدّث الوثائق ذات الصلة، بما في ذلك ملفات README عند الضرورة.
- أرسل طلب سحب (PR) إلى الفرع master في المستودع الأصلي.

### اختبار الكود

بيئة التطوير معرّفة في `compose.yaml`. وهي تشغّل PHP مع جميع الامتدادات المطلوبة، إلى جانب MySQL وRedis (مع مستخدم ACL) وMemcached وMongoDB. كل ما تحتاجه على جهازك هو Docker مع Compose v2.

شغّل البيئة وثبّت الاعتماديات:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

شغّل جميع الاختبارات، أو بعضها فقط:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

أنشئ تقرير تغطية الكود في `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

استخدم إصدارًا آخر من PHP (الافتراضي هو 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

يتم تخطي اختبارات برنامج تشغيل APC على PHP 8، لأن دوال APC غير متوفرة فيه.

أوقف البيئة واحذف بياناتها:

```bash
docker compose down
```

- إذا لم يكن معرّف المستخدم لديك 1000، فاضبط `HOST_UID` و`HOST_GID`، في ملف `.env` مثلًا.
- لا تُنشر أي منافذ على الجهاز المضيف. استخدم `docker compose exec` للوصول إلى أي خدمة، مثل `docker compose exec redis redis-cli`.

لا تزال الصورة الشاملة في `tests/Fixture/docker` متاحة عبر `composer test:docker:build` و`composer test:docker:run`.

---

## المؤلف

من تطوير **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (العربية)](https://terryl.in/ar/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

من أعمال المؤلف أيضًا: [PCDIY](https://pcdiy.com) — أدوات مجانية عبر الإنترنت ومحوّلات ملفات للوسائط والأكواد.

## الرخصة

MIT
