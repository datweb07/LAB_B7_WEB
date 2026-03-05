# Hướng dẫn thiết lập cơ sở dữ liệu

Mở file `config.php` và thay đổi các thông số `HOST`, `DB`, `USER`, và `PASSWORD` cho phù hợp với môi trường local của bạn:

```php
<?php
    define("HOST", "localhost");
    define("DB", "db_hanghoa"); 
    define("USER", "root");
    define("PASSWORD", "");
?>
```
Chuyển qua tab SQL và dán đoạn mã SQL sau để tạo `db_hanghoa`:

```sql
CREATE DATABASE IF NOT EXISTS db_hanghoa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_hanghoa;

CREATE TABLE tbl_danhmuc (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(100) NOT NULL
);

CREATE TABLE tbl_sanpham (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(100) NOT NULL,
    mota TEXT,
    gia INT(11),
    id_dm INT(11),
    FOREIGN KEY (id_dm) REFERENCES tbl_danhmuc(id)
);
```