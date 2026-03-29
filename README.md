# MVC Skeleton - PHP 7+ (Group Project)

Bo khung MVC co san de nhom trien khai bai tap lon website cong ty/doanh nghiep.

## 1) Yeu cau

- PHP 7.0+
- MySQL 5.7+ hoac MariaDB tuong duong

## 2) Cau truc thu muc

- public/: diem vao ung dung (front controller)
- app/Core/: Router, Request, Controller, Model, View, Database
- app/Controllers/: noi xu ly use-case
- app/Models/: truy cap du lieu
- app/Views/: giao dien
- app/routes/web.php: khai bao route
- config/: cau hinh app va database
- database/schema.sql: script tao CSDL mau

## 3) Chay project local

1. Tao file .env tu .env.example
2. Tao CSDL va bang bang script trong database/schema.sql
3. Chay server:

   php -S localhost:8000 -t public

4. Mo trinh duyet: http://localhost:8000

## 4) Tai khoan mau

- admin@example.com
- Mat khau: 123456

## 5) Goi y chia viec tren GitHub

- Nguoi 1: Module Auth + User
- Nguoi 2: Module San pham + Danh muc
- Nguoi 3: Module Gio hang + Don hang
- Nguoi 4: Module Lien he + Trang noi dung + SEO

Moi module tao theo dung cau truc MVC (Controller, Model, View, route, SQL migration tay).
