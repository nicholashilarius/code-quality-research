# Instalasi

Panduan ini mengikuti lingkungan yang dipakai pada proyek, yaitu Debian 13 (trixie) yang dipasang langsung pada laptop.

## 1. Kebutuhan

| Komponen | Dipakai pada proyek |
|---|---|
| Sistem operasi | Debian 13.8, kernel 6.12.122 |
| Memori | 12 GB. Kontainer SonarQube memakai sekitar 2,8 GiB, dengan puncak 3,3 GiB |
| Docker Engine | 29.10.2 |
| Docker Compose | 5.8.1 |

## 2. Memasang Docker

Langkah berikut memakai repository resmi Docker untuk Debian. Rujukan: <https://docs.docker.com/engine/install/debian/>.

```bash
sudo apt update
sudo apt install ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/debian/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/debian trixie stable" | sudo tee /etc/apt/sources.list.d/docker.list
sudo apt update
sudo apt install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

Periksa hasilnya:

```bash
docker --version
docker compose version
systemctl is-active docker
```

## 3. Memeriksa parameter kernel

Panduan image SonarQube menyarankan `vm.max_map_count` minimal 524288 dan `fs.file-max` minimal 131072.

```bash
sysctl vm.max_map_count fs.file-max
```

Pada komputer proyek nilainya 1048576, sehingga tidak perlu diubah.

## 4. Menjalankan SonarQube dan PostgreSQL

```bash
git clone https://github.com/nicholashilarius/code-quality-research.git
cd code-quality-research
cp .env.example .env
chmod 600 .env
```

Isi `POSTGRES_PASSWORD` pada `.env`, lalu jalankan:

```bash
sudo docker compose up -d
sudo docker compose ps
curl -s http://localhost:9000/api/system/status
```

SonarQube siap dipakai ketika responsnya memuat `"status":"UP"`. Setelah itu buka <http://localhost:9000> pada komputer yang sama, masuk dengan akun administrator awal, dan ganti kata sandinya.

## 5. Memasang self-hosted runner

1. Buka **Settings > Actions > Runners > New self-hosted runner** pada repository GitHub.
2. Ikuti perintah unduh dan konfigurasi yang ditampilkan. Token pendaftarannya berlaku singkat dan tidak boleh dibagikan.
3. Jalankan runner:

```bash
cd ~/actions-runner
./run.sh
```

Pada proyek ini runner dijalankan dengan `run.sh`, sehingga harus dijalankan ulang setelah komputer dinyalakan kembali. Agar berjalan otomatis, runner dapat dipasang sebagai layanan:

```bash
sudo ./svc.sh install
sudo ./svc.sh start
```

Pemasangan sebagai layanan belum diterapkan pada proyek ini.
