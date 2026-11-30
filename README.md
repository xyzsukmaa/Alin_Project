# Project_Alin

# Kalkulator Matriks Aljabar Linear

**Nama:** Sri Sukmawati  
**NPM:** 140810250059

## 1. Deskripsi Project

**Kalkulator Matriks Aljabar Linear** merupakan aplikasi web yang dibuat untuk membantu pengguna melakukan berbagai operasi perhitungan matriks secara lebih mudah dan praktis. Aplikasi ini dikembangkan sebagai implementasi konsep Aljabar Linier dalam bidang Teknik Informatika.

Melalui aplikasi ini, pengguna mengisi elemen-elemen matriks pada kotak-kotak yang tersedia, memilih operasi, lalu hasil dihitung secara otomatis. Selain hasil akhir, aplikasi menampilkan langkah-langkah pengerjaannya sehingga pengguna dapat memahami penerapan konsep matriks dalam perhitungan matematika.

Project ini dibuat sebagai bentuk penerapan materi mata kuliah Aljabar Linier, khususnya pada konsep matriks, determinan, invers, dan sistem persamaan linear. Seluruh algoritma ditulis manual tanpa library matriks.

## 2. Tujuan Project

- Mengimplementasikan konsep Aljabar Linier ke dalam sebuah aplikasi.
- Mempermudah proses perhitungan menggunakan matriks.
- Membantu pengguna memahami operasi matriks lewat langkah pengerjaan yang ditampilkan.
- Menerapkan konsep matematika ke dalam pemrograman sebagai salah satu bidang penerapan Teknik Informatika.

## 3. Konsep Aljabar Linier yang Digunakan

| Kelompok | Konsep |
|---|---|
| Operasi dasar | **Penjumlahan**, **pengurangan**, dan **perkalian** matriks (dengan pengecekan ordo), perkalian skalar k·A, **transpose**, **trace**, dan pangkat Aᵏ (k bulat, boleh negatif) |
| Determinan | **Ekspansi kofaktor** sepanjang baris atau kolom pilihan, dan **aturan Sarrus** (3×3) |
| Invers | **Matriks kofaktor**, **adjoin**, dan **invers** dengan rumus A⁻¹ = adj(A) / det(A), hanya untuk matriks persegi dengan det ≠ 0 |
| Sistem persamaan linear | **Aturan Cramer** untuk Ax = b |

## 4. Fitur Aplikasi

- Input elemen matriks lewat kotak-kotak (ukuran 2×2 dan 3×3). Entri boleh bilangan bulat, pecahan (1/2), atau desimal (0.5).
- Pemilihan operasi matriks yang ingin dilakukan.
- Perhitungan otomatis dengan pecahan eksak, jadi 1/3 tidak berubah menjadi 0,333.
- Menampilkan hasil beserta langkah-langkah pengerjaan.
- Validasi input dan ketentuan operasi (misalnya ordo harus sama, matriks harus persegi, det ≠ 0 untuk invers).

## 5. Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP
- **Framework:** Laravel (pola MVC), tanpa database
- **Platform:** Web (diakses lewat browser)
- **Tampilan:** Blade, HTML, CSS, dan sedikit JavaScript untuk kotak matriks

## 6. Cara Menjalankan Program

1. Pastikan PHP dan Composer sudah terpasang.
2. Download atau clone repository project, atau buat proyek Laravel baru dengan `composer create-project laravel/laravel aljabar-linear`, lalu salin folder `app/`, `resources/`, dan `routes/` dari project ini ke dalamnya.
3. Di folder proyek, jalankan `composer install` (jika folder `vendor/` belum ada).
4. Siapkan konfigurasi: `cp .env.example .env` (Windows: `copy .env.example .env`), lalu `php artisan key:generate`.
5. Karena aplikasi tidak memakai database, ubah di `.env`: `SESSION_DRIVER=file` dan `CACHE_STORE=file`.
6. Jalankan `php artisan serve`, lalu buka http://127.0.0.1:8000.
7. Isi kotak matriks, pilih operasi, klik **Hitung**, dan lihat hasil serta langkahnya.

## 7. Arsitektur Program

- `routes/web.php`: GET `/` (halaman utama) dan POST `/hitung` (proses perhitungan).
- `app/Http/Controllers/AljabarController.php`: memvalidasi input, memanggil service, dan mengirim hasil ke tampilan.
- `app/Services/LinearAlgebra.php`: seluruh algoritma aljabar linear beserta pencatatan langkah.
- `app/Support/Fraction.php`: aritmetika pecahan eksak.
- `resources/views/aljabar/`: tampilan (form kotak matriks, hasil, dan langkah pengerjaan).

Alur kerja: pengguna mengisi matriks dan memilih operasi → form dikirim ke `/hitung` → controller memanggil `LinearAlgebra::jalankan()` → hasil dan langkah ditampilkan kembali di halaman.

## 8. Penerapan Aljabar Linier dalam Program

Konsep matriks diterapkan melalui proses perhitungan yang dilakukan berdasarkan operasi yang dipilih pengguna. Setiap operasi memiliki aturan perhitungan yang berbeda.

Pada penjumlahan dan pengurangan, program menghitung elemen-elemen yang berada pada posisi sama (`tambahKurang()`). Pada perkalian, program mengalikan elemen baris dari matriks pertama dengan elemen kolom dari matriks kedua, kemudian menjumlahkan hasilnya, cᵢⱼ = Σₖ aᵢₖ·bₖⱼ (`kali()`).

Transpose dilakukan dengan menukar posisi baris dan kolom (`hasilTranspos()`), dan trace adalah jumlah diagonal utama (`trace()`). Pangkat Aᵏ dihitung dengan perkalian berulang, dan untuk k negatif dipakai A⁻ᵏ = (A⁻¹)ᵏ (`pangkat()`).

| Konsep | Rumus | Fungsi |
|---|---|---|
| Determinan kofaktor | det(A) = Σ aᵢⱼ·Cᵢⱼ, Cᵢⱼ = (−1)^(i+j)·det(Mᵢⱼ) | `detKofaktor()`, `detRek()` |
| Sarrus (3×3) | jumlah diagonal turun − jumlah diagonal naik | `detSarrus()` |
| Kofaktor dan adjoin | adj(A) = Cᵀ | `matKofaktor()`, `hasilAdjoin()` |
| Invers | A⁻¹ = (1/det(A))·adj(A), syarat det(A) ≠ 0 | `invAdjoin()` |
| Cramer | xⱼ = det(Aⱼ) / det(A) | `splCramer()` |

Untuk invers, program lebih dulu menghitung determinan. Jika det(A) = 0, program menyatakan matriks tidak memiliki invers.

## 9. Contoh Pengujian

- det [[1, 2, 3], [4, 5, 6], [7, 8, 9]] = 0 (kofaktor maupun Sarrus), sehingga tidak punya invers.
- Invers [[2, 3], [1, 2]] = [[2, −3], [−1, 2]].
- Sistem 2x + 3y = 8 dan x + 2y = 5 menghasilkan x = 1, y = 2 dengan Cramer.

## 10. Keterbatasan

- Ukuran matriks dibatasi sampai 3×3.
- Aturan Cramer hanya berlaku untuk matriks persegi dengan det ≠ 0.
