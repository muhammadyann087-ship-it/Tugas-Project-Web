# Sistem Inventaris Barang
Proyek ini dibuat buat untuk memenuhi tugas mata kuliah Pemrograman Web Dasar. Isinya website sederhana buat nyatet barang-barang inventaris, mulai dari stok, kategori, sampai status barangnya tersedia atau habis.

## Fitur
- Login, register, sama logout (password di-hash biar aman)
- Tambah, lihat, edit, dan hapus data barang
- Kategori barang pakai relasi tabel
- Bisa cari barang dan filter berdasarkan kategori
- Upload foto barang (dicek ekstensi sama ukurannya)
- Tampilan responsif, jadi tetap rapi kalau dibuka di HP

## Teknologi
- HTML5 semantik
- CSS native (Flexbox, Grid, sama media queries)
- PHP native
- MySQL pakai MySQLi prepared statement

## Cara Install di XAMPP
1. Copy folder proyek ini ke `C:\xampp\htdocs\project-web`
2. Buka XAMPP Control Panel, terus start Apache sama MySQL
3. Buka `http://localhost/phpmyadmin`
4. Buat database baru namanya `db_inventaris`
5. Import file `database.sql` (bisa lewat tab Import atau paste di tab SQL)
6. Pastiin folder `assets/uploads/` udah ada
7. Buka browser, masuk ke `http://localhost/project-web/`

## Akun Demo
- Username: admin
- Password: admin123

## Catatan
Kalau mau coba daftar akun baru, tinggal klik menu "Daftar dulu" di halaman login. Password minimal 6 karakter.