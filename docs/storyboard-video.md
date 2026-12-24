# Storyboard Video Demonstrasi

Adegan terminal, GitHub, dan SonarQube direkam dari sistem yang berjalan pada 24 Desember 2026.

| Waktu | Scene | Tampilan | Pokok narasi |
|---|---|---|---|
| 0.00 sampai 0.10 | 1. Pembukaan | Kartu judul dan identitas penyusun | Video ini mendemonstrasikan implementasi sistem terdistribusi menggunakan SonarQube, Docker, dan GitHub Actions. |
| 0.10 sampai 0.34 | 1. Pembukaan | Diagram arsitektur | Tujuannya adalah memeriksa kualitas kode JavaScript, Python, dan PHP secara otomatis setiap kali kode dikirim ke GitHub. |
| 0.34 sampai 0.59 | 2. Infrastruktur Server | Rekaman terminal: versi Debian, GNOME, Docker, status layanan | Server yang digunakan adalah Debian 13 dengan desktop GNOME, dipasang langsung pada laptop tanpa mesin virtual. |
| 0.59 sampai 1.21 | 2. Infrastruktur Server | Rekaman terminal: isi penting Compose dan alamat port | Berkas Compose mendefinisikan dua layanan, yaitu basis data PostgreSQL dan server SonarQube. |
| 1.21 sampai 1.39 | 2. Infrastruktur Server | Rekaman terminal: proses kontainer, koneksi PostgreSQL, API status | Kedua kontainer sedang berjalan. |
| 1.39 sampai 1.51 | 3. Dashboard SonarQube | Rekaman layar: halaman SonarQube | Ini adalah antarmuka SonarQube. |
| 1.51 sampai 2.06 | 3. Dashboard SonarQube | Rekaman layar: dashboard, tab Overall Code | Dashboard proyek merangkum keamanan, keandalan, kemudahan perawatan, cakupan pengujian, dan duplikasi kode. |
| 2.06 sampai 2.29 | 4. Integrasi GitHub | Rekaman GitHub: halaman repositori, lalu folder src | Kode sumber disimpan pada repositori GitHub yang bersifat publik. |
| 2.29 sampai 2.42 | 4. Integrasi GitHub | Rekaman GitHub: app.js sampai fungsi eval | Berkas contoh sengaja memuat masalah kualitas. |
| 2.42 sampai 2.59 | 4. Integrasi GitHub | Rekaman GitHub: main.yml | Berkas workflow mengatur proses otomatis. |
| 2.59 sampai 3.18 | 5. GitHub Actions | Rekaman GitHub: daftar workflow run | Halaman GitHub Actions mencatat 21 eksekusi. |
| 3.18 sampai 3.36 | 5. GitHub Actions | Rekaman GitHub: ringkasan run #19 | Eksekusi nomor 19 dipicu langsung oleh push. |
| 3.36 sampai 3.54 | 5. GitHub Actions | Rekaman GitHub: langkah job pada run #19 | Langkahnya adalah mengambil kode, memeriksa secret, lalu menjalankan analisis SonarQube. |
| 3.54 sampai 4.17 | 5. GitHub Actions | Rekaman terminal: proses runner dan catatan hasil pekerjaan | Pada sisi server, runner bernama debian-log terhubung ke GitHub dan menunggu pekerjaan. |
| 4.17 sampai 4.31 | 6. Hasil Analisis Kode | Rekaman layar: baris kode per bahasa | Hasil analisis mencakup 110 baris kode dalam tiga berkas. |
| 4.31 sampai 4.46 | 6. Hasil Analisis Kode | Rekaman layar: halaman Issues | SonarQube menemukan dua masalah keamanan tingkat tinggi. |
| 4.46 sampai 5.04 | 6. Hasil Analisis Kode | Rekaman layar: Quality Profile Python | Berkas Python juga memakai eval, tetapi tidak menghasilkan temuan, karena aturan yang memeriksanya tidak tersedia atau tidak aktif pada profil yang dipakai. |
| 5.04 sampai 5.21 | 6. Hasil Analisis Kode | Rekaman layar: Quality Gate, tab New Code dan Overall Code | Quality Gate berstatus Passed. |
| 5.21 sampai 5.48 | 7. Penutup | Kartu ringkasan dan alamat repositori | Kesimpulannya, analisis kualitas kode untuk tiga bahasa sudah berjalan otomatis, dari push di GitHub sampai hasilnya tampil di SonarQube. |
