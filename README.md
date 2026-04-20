# Tugas Pemograman Web - CRUD Bus sederhana
    Nama: Padil Agustianda Matondang
    Nim: 240180050
#  Sistem CRUD Bus - Laravel 12

Aplikasi Sistem CRUD Bus adalah aplikasi berbasis web yang dibangun menggunakan Laravel 12 untuk mengelola data bus. Aplikasi ini menyediakan fitur tambah, edit, hapus, dan menampilkan data bus.

---

##  Fitur Aplikasi

- Tambah Data Bus
- Tampilkan Data Bus
- Edit Data Bus
- Hapus Data Bus
- Notifikasi Berhasil

---

##  Teknologi Yang Digunakan

- Laravel 12
- PHP
- MySQL
- HTML & CSS

---

##  Database

Database yang digunakan:

- Nama Database : **db_bus**
- buka phpmyadmin 
- pilih tab import
- pilih file **db_bus.sql**
- klik go/kirim

---

##  Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/agustiandapadil-boop/Sistem-CRUD-bus.git

2. Masuk ke Folder Project
cd Sistem_CRUD_bus

3. Install Dependency
composer install

4. Copy File Environment
cp .env.example .env

5. Konfigurasi File .env
Edit file .env dan sesuaikan dengan konfigurasi berikut:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_bus
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync  

6. Generate Application Key
php artisan key:generate

7.  Menjalankan Project

Jalankan perintah berikut:

php artisan serve
8.  Akses Aplikasi

Buka browser dan akses:

http://127.0.0.1:8000/bus