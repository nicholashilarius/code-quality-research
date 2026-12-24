# Konfigurasi

## 1. Docker Compose

Berkas [`docker-compose.yml`](../docker-compose.yml) berisi konfigurasi yang sama dengan `compose.yaml` pada server.

| Aspek | Layanan `db` | Layanan `sonarqube` |
|---|---|---|
| Nama kontainer | `sonarqube-db` | `sonarqube` |
| Image | `postgres:17-alpine` | `sonarqube:26.12.0.136340-community` |
| Port ke host | Tidak dibuka | `127.0.0.1:9000` |
| Volume | `postgresql_data` | `sonarqube_data`, `sonarqube_extensions`, `sonarqube_logs` |
| Dependensi | Tidak ada | `db` dengan kondisi `service_healthy` |
| Restart policy | `unless-stopped` | `unless-stopped` |

Port 9000 diikat ke `127.0.0.1`, sehingga dashboard hanya dapat dibuka dari komputer server.

## 2. PostgreSQL

SonarQube terhubung ke PostgreSQL melalui jaringan internal Docker dengan alamat `jdbc:postgresql://db:5432/sonar`. Nama pengguna dan basis datanya adalah `sonar`. Kata sandi dibaca dari variabel `POSTGRES_PASSWORD` pada berkas `.env`, yang tidak disimpan di Git.

## 3. SonarQube

1. Buat proyek dengan *project key* `Sistem-Terdistribusi---Analisis-Kualitas-Kode`. Nilainya harus sama persis dengan yang tertulis pada workflow.
2. Buat token analisis melalui **My Account > Security**.
3. Simpan token tersebut sebagai GitHub Secret.

Proyek memakai Quality Profile *Sonar way core* dan Quality Gate *Sonar way* bawaan.

## 4. GitHub Secrets

Atur melalui **Settings > Secrets and variables > Actions**.

| Secret | Isi |
|---|---|
| `SONAR_TOKEN` | Token analisis dari SonarQube |
| `SONAR_HOST_URL` | Alamat SonarQube dari sudut pandang runner, yaitu `http://localhost:9000` |

`localhost` dapat dipakai di sini karena runner berada pada komputer yang sama dengan SonarQube.

## 5. GitHub Actions

Workflow aktif berada pada [`.github/workflows/main.yml`](../.github/workflows/main.yml).

| Pengaturan | Nilai |
|---|---|
| Pemicu | *push* ke `main` dan `workflow_dispatch` |
| Runner | `self-hosted`, `Linux`, `X64` |
| Izin token | `contents: read` |
| Batas waktu | 20 menit |
| Folder yang dianalisis | `src` |

Tahapannya adalah checkout, validasi secret, lalu analisis. Workflow selesai setelah laporan terkirim dan tidak menunggu hasil Quality Gate.

Berkas `runner-test.yml` di folder utama merupakan sisa uji coba runner. Berkas ini tidak dijalankan karena berada di luar `.github/workflows`.
