# Inventaris

## Deskripsi
Aplikasi web sederhana untuk mencatat barang, kategori, supplier, serta stok masuk dan keluar.

## Fitur Utama
- Login dan logout
- CRUD Kategori, Supplier, Barang, Transaksi
- Perhitungan stok otomatis dan peringatan stok menipis
- Validasi input dan CSRF protection

## Teknologi
Laravel, PHP 8.2+, SQLite, Eloquent ORM, Blade, Bootstrap 5

## Anggota Kelompok
- [Nama - NIM]
- [Nama - NIM]

## Cara Menjalankan (setelah clone repository)
    composer install
    cp .env.example .env          # Windows CMD: copy .env.example .env
    php artisan key:generate
    php artisan migrate --seed    # jawab "yes" jika diminta membuat database SQLite
    php artisan serve

Buka http://127.0.0.1:8000. Akun demo (lokal): admin@example.com / password
