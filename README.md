# BLOCK

Trang tin viết bằng PHP và MySQL, có đăng ký, đăng nhập, gửi bài và duyệt bài viết.

## Chạy trên máy

1. Chuẩn bị PHP có extension `pdo_mysql` và `mbstring`, cùng MySQL 8. Có thể dùng ServBay.
2. Nhập cấu trúc cơ sở dữ liệu cho lần cài mới bằng phpMyAdmin hoặc lệnh `mysql -u root -p < database/schema.sql`.
3. Tạo file `block-local-db.php` **cạnh thư mục chứa dự án**. Sửa thông tin theo máy của bạn.

   ```php
   <?php
   return [
       'dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=news;charset=utf8mb4',
       'username' => 'ten_tai_khoan_mysql',
       'password' => 'mat_khau_mysql',
   ];
   ```

   Với ServBay, DSN có thể dùng socket `mysql:unix_socket=/Applications/ServBay/tmp/mysql.sock;dbname=news;charset=utf8mb4`.

4. Chạy `php -S 127.0.0.1:8000` từ thư mục dự án và mở `http://127.0.0.1:8000`.

## Tài khoản quản trị

Đăng ký một tài khoản qua trang web. Sau đó, trong MySQL, cấp quyền Admin cho tài khoản vừa tạo bằng lệnh sau và đăng nhập lại.

```sql
UPDATE news.users SET role = 'admin' WHERE username = 'ten_dang_nhap';
```

`database/schema.sql` tạo các bảng trống. Nếu đã nhận file sao lưu SQL có dữ liệu, nhập file sao lưu vào MySQL khi cơ sở dữ liệu `news` chưa có bảng.
