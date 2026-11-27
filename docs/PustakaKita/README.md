# PustakaKita — Sistem Perpustakaan Mini

Aplikasi web dinamis untuk mengelola data buku, anggota, dan peminjaman. Dibuat untuk proyek UTS Pemrograman Web 1.

## Teknologi
- HTML5 semantik
- CSS3 (Flexbox, Grid, responsive mobile-first)
- JavaScript (validasi form dan konfirmasi aksi)
- PHP (GET dan POST)
- JSON sebagai penyimpanan data sederhana

## Cara menjalankan
1. Pastikan PHP 8.0 atau lebih baru sudah terpasang.
2. Ekstrak folder proyek.
3. Buka terminal pada folder `PustakaKita`.
4. Jalankan: `php -S localhost:8000`
5. Buka `http://localhost:8000` di browser.

Alternatif: letakkan folder di `htdocs` jika menggunakan XAMPP, lalu buka `http://localhost/PustakaKita`.

## Fitur
- Dashboard ringkasan koleksi, anggota, dan peminjaman.
- CRUD data buku dan anggota.
- Pencarian data menggunakan parameter GET.
- Pencatatan peminjaman dan pengembalian menggunakan POST.
- Stok buku otomatis berkurang saat dipinjam dan bertambah saat dikembalikan.
- Data tersimpan pada folder `data/`.

## Struktur folder
```text
PustakaKita/
├── assets/          # CSS dan JavaScript
├── data/            # Penyimpanan JSON
├── docs/            # Laporan proyek
├── includes/        # Fungsi dan layout bersama
├── books.php
├── index.php
├── loans.php
├── members.php
└── README.md
```

## Catatan
Data contoh dapat diubah atau dihapus melalui aplikasi. Untuk penggunaan produksi, tambahkan autentikasi, proteksi CSRF, validasi server yang lebih ketat, dan database relasional.
