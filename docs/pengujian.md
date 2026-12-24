# Pengujian

Hasil berikut diambil dari sistem pada 24 Desember 2026.

## 1. Hasil setiap skenario

| Kode | Skenario | Hasil teramati | Status |
|---|---|---|---|
| T1 | Deployment SonarQube | API status `UP`, versi 26.12.0.136340 | Berhasil |
| T2 | Koneksi ke PostgreSQL | 20 koneksi pengguna `sonar` dari kontainer SonarQube | Berhasil |
| T3 | Self-hosted runner | Job diterima dan dijalankan `debian-log` | Berhasil setelah perbaikan konfigurasi |
| T4 | Pemicu otomatis | Run #15 sampai #19 dipicu *push* dan berhasil | Berhasil |
| T5 | Analisis JavaScript | 38 baris kode, 1 issue | Berhasil |
| T6 | Analisis Python | 34 baris kode, 0 issue | Berhasil dianalisis, deteksi terbatas |
| T7 | Analisis PHP | 38 baris kode, 1 issue | Berhasil |
| T8 | Quality Gate | *Passed* | Berhasil |

## 2. Riwayat workflow

Terdapat 21 run. Dua run pertama menguji runner. Dari 19 run analisis, 8 berhasil, 9 gagal, dan 2 dibatalkan. Tujuh run terakhir (#15 sampai #21) seluruhnya berhasil, dengan durasi job 26 sampai 34 detik.

| Run | Penyebab kegagalan |
|---|---|
| #3, #9 | Nama proyek mengandung spasi tanpa tanda kutip |
| #5, #6 | Tidak ada runner yang aktif selama 24 jam |
| #7 | Autentikasi ditolak (HTTP 401) |
| #8, #10 sampai #14 | *Project key* tidak cocok atau token tidak berwenang |

## 3. Metrik kualitas kode

| Metrik | JavaScript | PHP | Python | Total |
|---|---|---|---|---|
| Baris kode | 38 | 38 | 34 | 110 |
| Fungsi | 3 | 3 | 4 | 10 |
| Cyclomatic complexity | 9 | 9 | 11 | 29 |
| Issue | 1 | 1 | 0 | 2 |

Peringkat proyek: *Security* D, *Reliability* A, *Maintainability* A. *Coverage* 0,0% karena belum ada pengujian unit. Duplikasi 0,0%.

## 4. Issue yang ditemukan

| Aturan | Lokasi | Dampak |
|---|---|---|
| `javascript:S1523` | `src/javascript/app.js` baris 48 | *Security High* |
| `php:S1523` | `src/php/app.php` baris 49 | *Security High* |

Keduanya disebabkan oleh pemakaian `eval` yang sengaja ditulis pada kode contoh.

## 5. Cara membaca hasil

- Quality Gate *Passed* hanya menilai kode baru. Dua issue lama tetap terbuka, sehingga peringkat *Security* masih D.
- Nol issue pada Python bukan bukti bahwa kodenya aman. Berkas itu juga memakai `eval` dan `except` tanpa tipe, tetapi aturan yang relevan tidak tersedia atau tidak aktif pada profil *Sonar way core*.
- Quality Gate belum pernah diuji pada kondisi gagal.

## 6. Mengulang pengujian

Kirim perubahan ke cabang `main`, atau buka **Actions > SonarQube Code Analysis > Run workflow**. Setelah run selesai, lihat hasilnya pada <http://localhost:9000> dari komputer server.
