# Analisis Kualitas Kode Multi-Bahasa dengan SonarQube, Docker, dan GitHub Actions

Proyek mata kuliah Sistem Terdistribusi. Setiap *push* ke cabang `main` memicu analisis kualitas kode JavaScript, Python, dan PHP pada server SonarQube yang berjalan di laptop Debian 13.

[![SonarQube Code Analysis](https://github.com/nicholashilarius/code-quality-research/actions/workflows/main.yml/badge.svg)](https://github.com/nicholashilarius/code-quality-research/actions/workflows/main.yml)

## Latar belakang

Pemeriksaan kode secara manual bergantung pada ketelitian pemeriksa dan sulit dilakukan secara konsisten pada setiap perubahan. Masalah ini bertambah ketika satu repository memuat beberapa bahasa. Proyek ini memindahkan pemeriksaan tersebut ke proses otomatis.

## Tujuan

1. Membangun server SonarQube dan PostgreSQL dengan Docker Compose.
2. Menghubungkan GitHub dengan server lokal melalui *self-hosted runner*.
3. Menganalisis kode JavaScript, Python, dan PHP dalam satu eksekusi otomatis.

## Ruang lingkup

Proyek mencakup tiga berkas contoh dengan total 110 baris kode, satu server, dan satu workflow. Dashboard hanya dapat dibuka dari komputer server. Pengujian unit, pencadangan basis data, dan penerapan pada banyak server tidak termasuk.

## Teknologi

| Komponen | Versi | Peran |
|---|---|---|
| Debian GNU/Linux | 13.8 (trixie) | Sistem operasi server |
| Docker Engine | 29.10.2 | Menjalankan kontainer |
| Docker Compose | 5.8.1 | Mengatur kedua layanan |
| SonarQube Community Build | 26.12.0.136340 | Analisis kualitas kode |
| PostgreSQL | 17 | Basis data SonarQube |
| GitHub Actions Runner | 2.338.2 | Menjalankan workflow di server |

## Arsitektur

![Arsitektur sistem](docs/arsitektur-sistem.png)

GitHub menyimpan kode dan mengatur workflow. Runner pada laptop mengambil pekerjaan melalui koneksi keluar, menjalankan SonarScanner, lalu mengirim laporan ke SonarQube. Hasilnya disimpan di PostgreSQL. Dengan cara ini server tidak perlu dibuka ke internet.

## Struktur direktori

```
code-quality-research/
├── .github/workflows/main.yml   Workflow analisis
├── docker-compose.yml           SonarQube dan PostgreSQL
├── .env.example                 Contoh variabel lingkungan
├── src/
│   ├── javascript/app.js
│   ├── php/app.php
│   └── python/app.py
├── docs/                        Panduan, diagram, naskah video
├── screenshots/                 Bukti implementasi
├── video/                       Tautan video demonstrasi
└── runner-test.yml              Sisa uji coba runner, tidak dijalankan
```

## Kebutuhan

- Linux 64-bit dengan Docker Engine dan plugin Docker Compose.
- Memori yang cukup untuk SonarQube. Pada proyek ini SonarQube memakai sekitar 2,8 GiB, dengan puncak 3,3 GiB. Laptop yang dipakai memiliki 12 GB.
- Akun GitHub dengan akses pengaturan pada repository.

## Instalasi

```bash
cp .env.example .env
chmod 600 .env
sudo docker compose up -d
```

Isi `POSTGRES_PASSWORD` pada `.env` sebelum menjalankan perintah terakhir. Pemasangan Docker dan runner dijelaskan pada [docs/instalasi.md](docs/instalasi.md).

## Konfigurasi

- **SonarQube** berjalan pada `127.0.0.1:9000` dan menunggu basis data dinyatakan sehat.
- **PostgreSQL** hanya dapat dijangkau dari jaringan internal Docker.
- **GitHub** memerlukan dua secret, yaitu `SONAR_TOKEN` dan `SONAR_HOST_URL`.
- **GitHub Actions** berjalan ketika ada *push* ke `main` atau dijalankan secara manual.

Rinciannya ada pada [docs/konfigurasi.md](docs/konfigurasi.md).

## Proses analisis

![Alur dari push sampai hasil analisis](docs/alur-cicd.png)

## Hasil pengujian

Data per 24 Desember 2026:

| Bahasa | Baris kode | Issue |
|---|---|---|
| JavaScript | 38 | 1 |
| PHP | 38 | 1 |
| Python | 34 | 0 |

- Tujuh run terakhir (#15 sampai #21) berhasil, dengan durasi job 26 sampai 34 detik. Secara keseluruhan, 8 dari 19 run analisis berhasil. Kegagalan sebelumnya berasal dari konfigurasi.
- Quality Gate berstatus *Passed* untuk kode baru.
- Peringkat *Security* adalah D karena dua pemakaian `eval` yang sengaja ditulis pada kode contoh.
- Nol issue pada Python tidak berarti kodenya aman. Aturan yang relevan tidak tersedia atau tidak aktif pada profil yang dipakai.

Hasil lengkap ada pada [docs/pengujian.md](docs/pengujian.md).

## Tangkapan layar

| | |
|---|---|
| ![Kontainer](screenshots/docker-containers.png) Kontainer berjalan | ![Dashboard](screenshots/sonar-dashboard.png) Dashboard SonarQube |
| ![Quality Gate](screenshots/quality-gate.png) Quality Gate | ![Issues](screenshots/hasil-analisis.png) Issue yang ditemukan |
| ![Workflow](screenshots/github-actions.png) Riwayat workflow | ![Hasil workflow](screenshots/hasil-workflow.png) Hasil run #19 |

Daftar lengkap ada pada folder [screenshots](screenshots/).

## Tautan proyek

| Tautan | Alamat |
|---|---|
| Repository | <https://github.com/nicholashilarius/code-quality-research> |
| GitHub Actions | <https://github.com/nicholashilarius/code-quality-research/actions> |
| Video demonstrasi | <https://drive.google.com/file/d/1xVqw9vCJjrK92Lla4wibcFjtkg9mpbsn/view?usp=sharing> |

Dashboard SonarQube tidak memiliki alamat publik. Buktinya tersedia pada tangkapan layar dan video.

## Kesimpulan

Analisis kualitas kode untuk tiga bahasa berjalan otomatis dari *push* di GitHub sampai hasilnya tersimpan di SonarQube. Seluruh komponen lokal berada pada satu laptop, sehingga laptop tersebut menjadi titik kegagalan tunggal. Pengembangan berikutnya adalah menjalankan runner sebagai layanan systemd, memperluas aturan analisis, dan menambahkan pengujian unit.
