# Naskah Video Demonstrasi

**Judul:** Demonstrasi Implementasi Sistem Terdistribusi Menggunakan SonarQube, Docker, dan GitHub Actions

**Durasi:** 5.48 menit. Waktu ditulis dalam format menit.detik.

## Scene 1: Pembukaan

**0.00 sampai 0.10.** Kartu judul dan identitas penyusun.

Video ini mendemonstrasikan implementasi sistem terdistribusi menggunakan SonarQube, Docker, dan GitHub Actions.

**0.10 sampai 0.34.** Diagram arsitektur.

Tujuannya adalah memeriksa kualitas kode JavaScript, Python, dan PHP secara otomatis setiap kali kode dikirim ke GitHub. Repositori dan pengatur workflow berada di layanan awan GitHub. Runner, SonarQube, dan PostgreSQL berjalan pada satu laptop Debian 13.

## Scene 2: Infrastruktur Server

**0.34 sampai 0.59.** Rekaman terminal: versi Debian, GNOME, Docker, status layanan.

Server yang digunakan adalah Debian 13 dengan desktop GNOME, dipasang langsung pada laptop tanpa mesin virtual. Docker dan Docker Compose sudah terpasang, dan layanan Docker berstatus aktif. Dengan kontainer, SonarQube dan basis datanya berjalan terpisah tetapi saling terhubung melalui jaringan internal.

**0.59 sampai 1.21.** Rekaman terminal: isi penting Compose dan alamat port.

Berkas Compose mendefinisikan dua layanan, yaitu basis data PostgreSQL dan server SonarQube. SonarQube menunggu sampai basis data dinyatakan sehat. Port 9000 hanya dibuka untuk komputer ini, sehingga dashboard tidak dapat diakses dari internet.

**1.21 sampai 1.39.** Rekaman terminal: proses kontainer, koneksi PostgreSQL, API status.

Kedua kontainer sedang berjalan. Proses pertama adalah PostgreSQL, dan proses kedua adalah SonarQube. Terlihat pula koneksi dari SonarQube ke basis data. Status server SonarQube adalah UP.

## Scene 3: Dashboard SonarQube

**1.39 sampai 1.51.** Rekaman layar: halaman SonarQube.

Ini adalah antarmuka SonarQube. Halaman ini menampilkan proyek yang dianalisis, status Quality Gate, dan ringkasan metriknya.

**1.51 sampai 2.06.** Rekaman layar: dashboard, tab Overall Code.

Dashboard proyek merangkum keamanan, keandalan, kemudahan perawatan, cakupan pengujian, dan duplikasi kode. SonarQube menyimpan seluruh hasil ini di PostgreSQL.

## Scene 4: Integrasi GitHub

**2.06 sampai 2.29.** Rekaman GitHub: halaman repositori, lalu folder src.

Kode sumber disimpan pada repositori GitHub yang bersifat publik. Folder src memuat tiga berkas contoh, masing-masing untuk JavaScript, PHP, dan Python. Ketiganya memiliki logika yang sama, sehingga hasil analisis antarbahasa dapat dibandingkan.

**2.29 sampai 2.42.** Rekaman GitHub: app.js sampai fungsi eval.

Berkas contoh sengaja memuat masalah kualitas. Salah satunya adalah fungsi eval, yang menjalankan teks sebagai kode program dan berisiko bagi keamanan.

**2.42 sampai 2.59.** Rekaman GitHub: main.yml.

Berkas workflow mengatur proses otomatis. Pemicunya adalah push ke cabang main. Pekerjaan dijalankan oleh self-hosted runner, dan token SonarQube disimpan sebagai GitHub Secrets.

## Scene 5: GitHub Actions

**2.59 sampai 3.18.** Rekaman GitHub: daftar workflow run.

Halaman GitHub Actions mencatat 21 eksekusi. Tujuh eksekusi terakhir berhasil. Eksekusi sebelumnya ada yang gagal karena kesalahan argumen, autentikasi, dan kunci proyek, lalu konfigurasinya diperbaiki.

**3.18 sampai 3.36.** Rekaman GitHub: ringkasan run #19.

Eksekusi nomor 19 dipicu langsung oleh push. Statusnya berhasil, dan pekerjaan analisisnya selesai dalam 26 detik. Artinya, pengembang tidak perlu menjalankan analisis secara manual.

**3.36 sampai 3.54.** Rekaman GitHub: langkah job pada run #19.

Langkahnya adalah mengambil kode, memeriksa secret, lalu menjalankan analisis SonarQube. Semua langkah selesai tanpa kesalahan. Laporan analisis kemudian dikirim ke server SonarQube dan diproses di sana.

**3.54 sampai 4.17.** Rekaman terminal: proses runner dan catatan hasil pekerjaan.

Pada sisi server, runner bernama debian-log terhubung ke GitHub dan menunggu pekerjaan. Catatan runner menunjukkan pekerjaan yang diterima beserta hasilnya. Runner membuka koneksi keluar ke GitHub, sehingga server tidak perlu menerima koneksi masuk dari internet.

## Scene 6: Hasil Analisis Kode

**4.17 sampai 4.31.** Rekaman layar: baris kode per bahasa.

Hasil analisis mencakup 110 baris kode dalam tiga berkas. JavaScript dan PHP masing-masing 38 baris, sedangkan Python 34 baris.

**4.31 sampai 4.46.** Rekaman layar: halaman Issues.

SonarQube menemukan dua masalah keamanan tingkat tinggi. Satu pada berkas JavaScript dan satu pada berkas PHP. Keduanya disebabkan oleh pemakaian eval.

**4.46 sampai 5.04.** Rekaman layar: Quality Profile Python.

Berkas Python juga memakai eval, tetapi tidak menghasilkan temuan, karena aturan yang memeriksanya tidak tersedia atau tidak aktif pada profil yang dipakai. Jadi, nol temuan bukan berarti kodenya bersih.

**5.04 sampai 5.21.** Rekaman layar: Quality Gate, tab New Code dan Overall Code.

Quality Gate berstatus Passed. Penilaian ini hanya berlaku untuk kode baru, yang tidak menambah masalah. Secara keseluruhan, peringkat keamanan proyek masih D karena dua masalah tadi.

## Scene 7: Penutup

**5.21 sampai 5.48.** Kartu ringkasan dan alamat repositori.

Kesimpulannya, analisis kualitas kode untuk tiga bahasa sudah berjalan otomatis, dari push di GitHub sampai hasilnya tampil di SonarQube. Pengembangan berikutnya adalah menjalankan runner sebagai layanan sistem dan memperluas aturan analisis. Kode dan dokumentasi tersedia pada repositori GitHub. Terima kasih.
