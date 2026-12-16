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
  <strong>Tiếng Việt</strong> ·
  <a href="README.id.md">Bahasa Indonesia</a> ·
  <a href="README.ar.md">العربية</a>
</p>

Lưu bộ nhớ đệm (cache) là kỹ thuật phổ biến để cải thiện hiệu năng và là tính năng cơ bản của nhiều framework và thư viện. Một giao diện chung cho phép các thư viện sử dụng những bản triển khai cache có sẵn thay vì tự viết. PSR-6 giải quyết vấn đề này, nhưng tính hình thức và dài dòng của nó làm phức tạp các trường hợp đơn giản. PSR-16 là cách tiếp cận đơn giản hơn: một giao diện chuẩn gọn nhẹ cho các tình huống thường gặp, dễ dàng tương thích với PSR-6.

***Ứng dụng thực tế***

Simple Cache được dùng trong [Cache Master](https://github.com/terrylinooo/cache-master), một [plugin cache cho WordPress](https://wordpress.org/plugins/cache-master/), với hiệu năng tuyệt vời. Hãy dùng thử nếu bạn đang vận hành trang WordPress; nó sẽ không làm bạn thất vọng.

#### Driver tích hợp sẵn

Các tham số bắt buộc được đánh dấu bằng dấu sao (*).

| Tên driver   | `($driver)` | Mô-đun PHP  | `($config)`                                                           |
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

Lưu ý:

- **WinCache** không nằm trong phạm vi kiểm thử đơn vị vì chỉ dùng trên Windows, còn các bài kiểm thử chạy trên Linux.
- `unix_socket` mặc định để trống và nhận đường dẫn tuyệt đối của tệp Unix domain socket. Nếu được đặt, `host` và `port` sẽ bị bỏ qua.

Lệnh sau hiển thị danh sách các mô-đun PHP đã cài đặt.

```bash
php -m
```
Trước khi dùng một driver, hãy đảm bảo các mô-đun PHP cần thiết đã được cài đặt trên hệ thống.

---

## Mục lục

- Cài đặt
- Cách sử dụng
    - Cache
        - Driver tích hợp sẵn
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
- Tạo lược đồ dữ liệu
    - MySQL
    - SQLite
- Thu gom rác
- Đóng góp
- Tác giả
- Giấy phép

---

## Cài đặt

```bash
composer require shieldon/simple-cache
```

## Cách sử dụng

### `Cache`

Lớp `Cache` là một adapter chấp nhận mọi thể hiện của `Psr\SimpleCache\CacheInterface`, đồng thời có sẵn các driver tích hợp.

####  __construct(`$driver = ''`, `$config = []`)

Tạo một trình xử lý cache bằng driver tệp.

Ví dụ:

```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage' => __DIR__ . '/../tmp'
]);
```

#### `$driver`

(string|CacheInterface)

Tên của một driver tích hợp sẵn, hoặc một driver PSR-16 triển khai `Psr\SimpleCache\CacheInterface`.

#### `$config`

(array)

Mảng tham số được truyền cho driver tích hợp sẵn.

Ví dụ:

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

Các phương thức API này được định nghĩa trong `Psr\SimpleCache\CacheInterface`. Vui lòng xem [tài liệu PSR-16](https://www.php-fig.org/psr/psr-16/) để biết giải thích chi tiết.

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

Lưu ý rằng **$ttl** chấp nhận `null`, `int` và `DateInterval`. `null` nghĩa là khóa không bao giờ hết hạn cho đến khi bị xóa.

Ví dụ:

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

Ví dụ:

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

Ví dụ:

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

Ví dụ:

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

Lưu ý rằng **$ttl** chấp nhận `null`, `int` và `DateInterval`. `null` nghĩa là khóa không bao giờ hết hạn cho đến khi bị xóa.

Ví dụ:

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

Ví dụ:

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

Ví dụ:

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

Ví dụ:

```php
if ($cache->clear()) {
    echo 'All cached data has been deleted successfully.';
} else {
    echo 'Failed to delete the cached data.';
}
// All cached data has been deleted successfully.
```

*Lưu ý*: Driver **Memcache** và **Memcached** chỉ xóa các mục của chính chúng, không ảnh hưởng đến các ứng dụng khác trên cùng máy chủ.

### clearExpiredItems `Non-PSR-16`

```php
public function clearExpiredItems(): array
```

Phương thức này trả về danh sách các khóa cache đã bị xóa.

*Lưu ý*: Driver **Redis**, **Memcache** và **Memcached** luôn trả về một mảng rỗng. Xem phần *Thu gom rác* bên dưới.

Ví dụ:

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

## Tạo lược đồ dữ liệu

Cần tạo lược đồ dữ liệu trước khi dùng driver MySQL và SQLite lần đầu tiên.

Có thể dùng API này để thực hiện việc đó.

```php
$cache->rebuild();
```

Nếu thay đổi thiết lập `table` của driver MySQL, hãy gọi lại để tạo bảng mới.

Hoặc tạo thủ công.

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

## Thu gom rác

Với các driver tích hợp sẵn, khi bật tính năng thu gom rác, các mục cache hết hạn sẽ tự động được xóa khỏi hệ thống.

Sử dụng các tham số sau:

```php
$config = [
    'gc_enable'      => true,
    'gc_divisor'     => 100, // default
    'gc_probability' => 1, // default
];
```

Điều này có nghĩa là xác suất chạy thu gom rác là 1%. Tránh đặt thành 100%, vì khi đó mọi khóa sẽ bị đọc và kiểm tra lần lượt một cách không cần thiết.

Ví dụ:
```php
$driver = new \Shieldon\SimpleCache\Cache('file', [
    'storage'   => __DIR__ . '/../tmp',
    'gc_enable' => true,
]);
```

Bạn có thể bật thu gom rác chỉ với `gc_enable`.

### Lưu ý

Driver **Redis**, **Memcache** và **Memcached** không cần tính năng này vì các mục hết hạn được xóa tự động.

---

## Đóng góp

Cảm ơn bạn đã quan tâm đến việc đóng góp cho dự án! Chúng tôi hoan nghênh đóng góp từ tất cả mọi người. Trước khi bắt đầu, vui lòng dành chút thời gian đọc các hướng dẫn dưới đây:

### Hướng dẫn

- Fork kho mã nguồn và tạo nhánh của bạn từ master.
- Đảm bảo mã của bạn tuân theo phong cách và quy ước viết mã của dự án.
- Giữ mã ngắn gọn, có tài liệu đầy đủ và được chia thành mô-đun.
- Viết thông điệp commit rõ ràng, mô tả mục đích của thay đổi.
- Kiểm thử kỹ các thay đổi để đảm bảo chúng không gây ra vấn đề mới.
- Đảm bảo mã được build thành công, không có lỗi hay cảnh báo.
- Cập nhật tài liệu liên quan, bao gồm cả các tệp README nếu cần.
- Gửi pull request (PR) đến nhánh master của kho mã nguồn gốc.

### Kiểm thử mã

Môi trường phát triển được định nghĩa trong `compose.yaml`. Môi trường này chạy PHP với đầy đủ các extension cần thiết, cùng với MySQL, Redis (có một người dùng ACL), Memcached và MongoDB. Máy của bạn chỉ cần có Docker với Compose v2.

Khởi động môi trường và cài đặt các gói phụ thuộc:

```bash
docker compose up -d --build --wait
docker compose exec app composer install
```

Chạy toàn bộ bài kiểm thử, hoặc chỉ một số bài:

```bash
docker compose exec app composer test
docker compose exec app vendor/bin/phpunit --filter FileTest
```

Tạo báo cáo độ bao phủ mã trong `tests/report`:

```bash
XDEBUG_MODE=coverage docker compose up -d --wait
docker compose exec app composer test
```

Sử dụng phiên bản PHP khác (mặc định là 7.4):

```bash
PHP_VERSION=8.4 docker compose up -d --build --wait
```

Các bài kiểm thử của driver APC được bỏ qua trên PHP 8, vì ở đó không có các hàm APC.

Dừng môi trường và xóa dữ liệu của nó:

```bash
docker compose down
```

- Nếu ID người dùng của bạn không phải là 1000, hãy đặt `HOST_UID` và `HOST_GID`, chẳng hạn trong tệp `.env`.
- Không có cổng nào được mở ra máy chủ (host). Hãy dùng `docker compose exec` để truy cập một dịch vụ, ví dụ `docker compose exec redis redis-cli`.

Image tất cả trong một tại `tests/Fixture/docker` vẫn có thể dùng qua `composer test:docker:build` và `composer test:docker:run`.

---

## Tác giả

Phát triển bởi **Terry Lin** — [terryl.in](https://terryl.in) · [Blog (Tiếng Việt)](https://terryl.in/vi/blog) · [X (@terrylinooo)](https://x.com/terrylinooo)

Dự án khác của tác giả: [PCDIY](https://pcdiy.com) — công cụ trực tuyến và trình chuyển đổi tệp miễn phí cho nội dung đa phương tiện và mã nguồn.

## Giấy phép

MIT
