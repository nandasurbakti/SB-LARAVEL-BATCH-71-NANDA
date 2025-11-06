🧾 README — Aplikasi Investory Management Sanberductions
📌 Deskripsi Singkat

Aplikasi Investory Management Sanberductions adalah sistem manajemen stok dan transaksi barang berbasis web yang dibangun menggunakan Laravel, Bootstrap, dan MySQL.
Aplikasi ini memiliki dua peran utama:

Admin — mengelola semua data (full CRUD + akses penuh transaksi).

Staff — hanya dapat melihat data produk dan menambah transaksi miliknya sendiri.

⚙️ Teknologi yang Digunakan

Framework: Laravel 12

Database: MySQL

Frontend: Bootstrap 5

ORM: Eloquent

🗄️ Struktur Database (Ringkasan)
Tabel Deskripsi Singkat
user Data akun (admin & staff)
profile Info tambahan user (umur, bio)
products Data produk (nama, harga, stok, kategori)
categories Kategori produk
transactions Catatan transaksi barang masuk/keluar

Relasi utama:

user ↔ profile → 1:1

user ↔ transactions → 1:N

products ↔ transactions → 1:N

categories ↔ products → 1:N

👥 Role dan Hak Akses
🔹 Admin

CRUD penuh untuk semua entitas:

User

Profil

Produk

Kategori

Transaksi

Melihat semua transaksi (baik miliknya maupun buatan staff).

🔹 Staff

Produk

Bisa read-only (lihat daftar & detail produk).

Tidak bisa menambah, mengedit, atau menghapus produk.

Transaksi

Bisa create transaksi (barang masuk/keluar).

Bisa lihat hanya transaksi miliknya sendiri.

Tidak punya akses ke menu Kategori.
