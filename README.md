# PPDB SMK PGRI 2 Ponorogo

Website Penerimaan Peserta Didik Baru berbasis PHP Native, HTML, CSS, JavaScript, dan MySQL.

## Fitur

- Tampilan responsive untuk desktop dan mobile.
- Navbar navigasi ke beranda, profil, jurusan, dan formulir.
- Informasi jurusan RPL dan TKJ.
- Formulir 9 field sesuai spesifikasi asesmen.
- Validasi NIS 10 digit di sisi klien dan server.
- Pengecekan NIS duplikat.
- Modal ringkasan sebelum pengiriman.
- Penyimpanan data ke MySQL.
- Pesan sukses dan kesalahan.

## Menjalankan

1. Tempatkan folder proyek di `C:\xampp\htdocs\ppdb-smk`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Impor `setup.sql` melalui phpMyAdmin, atau buka halaman website agar tabel dibuat otomatis.
4. Akses `http://localhost/ppdb-smk/`.

## Struktur

- `index.php` - halaman utama.
- `process.php` - pemrosesan dan penyimpanan pendaftaran.
- `config.php` - koneksi serta inisialisasi database.
- `setup.sql` - SQL manual database dan tabel.
- `assets/style.css` - seluruh gaya tampilan.
- `assets/app.js` - interaksi dan validasi.
- `assets/img/` - aset gambar dan logo sekolah.
