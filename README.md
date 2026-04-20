# Sistem CRUD Bus - Laravel 12

Aplikasi Sistem CRUD Bus adalah aplikasi berbasis web yang dibangun menggunakan Laravel 12 untuk mengelola data bus. Aplikasi ini menyediakan fitur tambah, edit, hapus, dan menampilkan data bus.

## Fitur Aplikasi

- Tambah Data Bus
- Tampilkan Data Bus
- Edit Data Bus
- Hapus Data Bus
- Notifikasi Berhasil


## Teknologi Yang Digunakan

- Laravel 12
- PHP
- MySQL
- HTML & CSS


## Database

Database yang digunakan:

- Nama Database : **db_bus**
- Nama Tabel : **bus**

Struktur tabel:

| Field | Keterangan |
|-------|------------|
| id | Primary Key |
| nomor_bus | Nomor Bus |
| pabrikan | Pabrikan Bus |
| rute | Rute Bus |
| nomor_plat | Nomor Plat |
| nama_pengemudi | Nama Pengemudi |
| created_at | Timestamp |
| updated_at | Timestamp |


## Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/agustiandapadil-boop/Sistem_CRUD_bus.git
2. Masuk ke Folder Project
cd Sistem_CRUD_bus

3. Install Dependency
composer install


4. Generate Application Key
php artisan key:generate


▶️ Menjalankan Project

Jalankan perintah berikut:

php artisan serve
🌐 Akses Aplikasi
Buka browser dan akses:
http://127.0.0.1:8000/bus

## Author
Padil Agustianda Matondang
Project Laravel CRUD Bus