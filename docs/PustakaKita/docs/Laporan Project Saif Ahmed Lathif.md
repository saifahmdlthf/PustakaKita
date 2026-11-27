# LAPORAN PROJECT PEMROGRAMAN WEB 1
## PUSTAKAKITA — SISTEM PERPUSTAKAAN MINI

**Nama:** Saif Ahmed Lathif  
**NIM:** 17241013  
**Kelas:** [Isi kelas]  
**Mata Kuliah:** Pemrograman Web 1  

---

## 1. Analisis Kebutuhan Sistem

### 1.1 Deskripsi Singkat
PustakaKita merupakan aplikasi web sederhana untuk membantu pengelolaan data perpustakaan. Sistem menyediakan pengelolaan koleksi buku, data anggota, serta transaksi peminjaman dan pengembalian buku.

### 1.2 Tujuan
1. Mempermudah pencatatan koleksi buku.
2. Mempermudah pengelolaan data anggota perpustakaan.
3. Mencatat transaksi peminjaman dan pengembalian.
4. Menampilkan ringkasan data perpustakaan melalui dashboard.

### 1.3 Alur Pengguna
1. Pengelola membuka halaman dashboard.
2. Pengelola menambahkan data buku pada menu Data Buku.
3. Pengelola mendaftarkan anggota pada menu Data Anggota.
4. Pengelola memilih buku dan anggota untuk mencatat peminjaman.
5. Ketika buku dikembalikan, pengelola menekan tombol Kembalikan.
6. Sistem memperbarui status transaksi dan jumlah stok buku.

## 2. Dokumentasi Visual

Masukkan screenshot aplikasi pada bagian berikut setelah aplikasi dijalankan.

### 2.1 Tampilan Desktop
[Masukkan screenshot dashboard desktop di sini]

### 2.2 Tampilan Mobile
[Masukkan screenshot dashboard pada ukuran smartphone di sini]

### 2.3 Tampilan Data Buku
[Masukkan screenshot halaman Data Buku di sini]

### 2.4 Tampilan Peminjaman
[Masukkan screenshot halaman Peminjaman di sini]

## 3. Penjelasan Struktur Kode dan Alur Data

### 3.1 HTML
HTML5 digunakan untuk menyusun struktur halaman. Elemen semantik seperti `header`, `nav`, `main`, `section`, dan `footer` digunakan agar struktur dokumen lebih jelas.

### 3.2 CSS
CSS digunakan untuk mengatur warna, tipografi, jarak, tabel, formulir, dan tata letak. Flexbox dan CSS Grid digunakan untuk menyusun komponen. Media query digunakan agar tampilan menyesuaikan ukuran layar.

### 3.3 JavaScript
JavaScript digunakan untuk memeriksa validitas formulir pada sisi browser dan menampilkan konfirmasi sebelum data dihapus atau transaksi diproses.

### 3.4 PHP
PHP memproses data formulir menggunakan metode POST. Parameter GET digunakan untuk pencarian dan memilih data yang akan diedit. PHP juga membaca serta menyimpan data pada berkas JSON.

### 3.5 Penyimpanan Data
Data buku, anggota, dan peminjaman disimpan dalam berkas JSON di folder `data/`. Ketika peminjaman dibuat, stok buku berkurang. Ketika pengembalian dicatat, stok buku bertambah kembali.

## 4. URL GitHub
[Tempel URL repositori GitHub setelah proyek diunggah]

## 5. Kesimpulan
PustakaKita telah dirancang sebagai aplikasi web dinamis untuk mengelola buku, anggota, dan peminjaman. Aplikasi menggabungkan HTML5, CSS, JavaScript, dan PHP sesuai kebutuhan proyek UTS Pemrograman Web 1.
