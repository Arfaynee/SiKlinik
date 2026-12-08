# SiKlinik — Sistem Informasi Klinik

Aplikasi web administrasi klinik untuk Mini Project mata kuliah **Basis Data Lanjut**, Studi Kasus 4. SiKlinik membantu pengelolaan data pasien, dokter, kunjungan, serta penyajian dashboard dan laporan klinik menggunakan basis data relasional.

## Identitas Kelompok

| Nama Anggota | Nim |
|---|---|
| Izzatus Shofwa Ar Rafei | 25091397039 |
| Farhan Bagas Firmansyah | 25091397039 |
| Khayla Qutsy Mauliddina | 25091397060 |

**Program Studi:** Manajemen Informatika  
**Fakultas:** Vokasi, Universitas Negeri Surabaya  
**Kelas:** 2025B  
**Mata Kuliah:** Basis Data Lanjut  
**Tahun:** 2026

## Teknologi yang Digunakan

- **Backend:** PHP Native 8.1 atau lebih baru.
- **Database:** MySQL atau MariaDB.
- **Koneksi database:** PDO MySQL dengan prepared statement.
- **Frontend:** HTML, CSS, Bootstrap 5.3.3, dan JavaScript.
- **Grafik dashboard:** Chart.js.
- **Server lokal:** XAMPP (Apache dan MySQL).
- **Pengelolaan database:** phpMyAdmin atau MySQL Workbench.

Aplikasi menggunakan PHP Native modular berbasis router dan halaman. Proyek ini tidak menggunakan framework backend seperti Laravel dan tidak mengklaim menerapkan pola MVC secara penuh.

## Fitur Aplikasi

### Autentikasi dan Hak Akses

- Login menggunakan username dan password.
- Dua peran pengguna: Petugas Pendaftaran dan Kepala Klinik.
- Pembatasan akses halaman berdasarkan peran.

### Dashboard

- Ringkasan jumlah pasien, dokter, dan kunjungan.
- Kinerja dokter berdasarkan periode bulan dan tahun (Soal 4c).
- Komposisi pasien berdasarkan jenis kelamin (Soal 4f).
- Lima diagnosis terbanyak (Soal 4g).
- Informasi dokter yang belum pernah menangani kunjungan (Soal 4i).

### Pasien

- Menampilkan, mencari, menambah, mengubah, dan menghapus data pasien sesuai aturan relasi.
- Menghitung usia berdasarkan tanggal lahir dan tanggal acuan.
- Filter pasien lansia berusia lebih dari 60 tahun (Soal 4d).
- Menampilkan profil dan riwayat kunjungan pasien (Soal 4b).

### Dokter

- Menampilkan daftar dokter dan filter spesialisasi (Soal 4a).
- Pengelolaan data dokter oleh Kepala Klinik.
- Menampilkan dokter yang menangani lebih dari dua pasien berbeda (Soal 4e).
- Menampilkan dokter yang belum pernah menangani kunjungan (Soal 4i).

### Kunjungan

- Registrasi kunjungan dengan memilih pasien dan dokter.
- Pencatatan tanggal kunjungan, diagnosis, dan biaya.
- Menampilkan serta mencetak bukti kunjungan.
- Koreksi data kunjungan dengan pencatatan data lama, data baru, dan waktu koreksi.
- Kunjungan tidak menyediakan fitur hapus; perubahan dilakukan melalui koreksi.

### Laporan

- Rata-rata biaya kunjungan berdasarkan spesialisasi dokter (Soal 4h).
- Pasien dengan lebih dari tiga kunjungan dalam tahun yang dipilih (Soal 4j).

## Pemetaan Soal SQL

| Kode | Kebutuhan | Konsep SQL | Halaman |
|---|---|---|---|
| 4a | Filter dokter berdasarkan spesialisasi | `SELECT`, `WHERE` | Dokter |
| 4b | Profil dan riwayat kunjungan pasien | `JOIN`, `ORDER BY DESC` | Detail Pasien |
| 4c | Jumlah kunjungan dan pendapatan dokter per bulan | `COUNT`, `SUM`, `GROUP BY` | Dashboard |
| 4d | Menghitung usia dan memfilter pasien lansia | `TIMESTAMPDIFF`, `WHERE` | Pasien |
| 4e | Dokter yang menangani lebih dari dua pasien berbeda | `COUNT(DISTINCT)`, `HAVING` | Dokter |
| 4f | Komposisi pasien berdasarkan jenis kelamin | `COUNT`, `GROUP BY` | Dashboard |
| 4g | Lima diagnosis terbanyak | `COUNT`, `GROUP BY`, `ORDER BY`, `LIMIT` | Dashboard |
| 4h | Rata-rata biaya per spesialis | `AVG`, `ROUND`, `GROUP BY` | Laporan |
| 4i | Dokter yang belum pernah menangani kunjungan | `LEFT JOIN`, `IS NULL` | Dokter / Dashboard |
| 4j | Pasien dengan lebih dari tiga kunjungan per tahun | `COUNT`, `SUM`, `GROUP BY`, `HAVING` | Laporan |

Seluruh query laporan ditulis secara eksplisit (raw SQL) dan tidak menggunakan subquery. Input yang berasal dari pengguna diproses menggunakan prepared statement PDO.

## Struktur Folder

```text
siklinik/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── 01_db_klinik_latihan.sql
│   ├── 02_tambahan.sql
│   └── query_soal_4a_4j.sql
├── docs/
│   ├── CATATAN_REDESIGN_UI.md
│   ├── PANDUAN_QUERY_SQL_4A_4J.md
│   ├── lembar_pengujian.md
│   └── template_laporan.md
├── includes/
│   ├── bootstrap.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── pages/
│   ├── dashboard.php
│   ├── dokter.php
│   ├── dokter-form.php
│   ├── kunjungan.php
│   ├── kunjungan-bukti.php
│   ├── kunjungan-form.php
│   ├── laporan.php
│   ├── pasien.php
│   ├── pasien-detail.php
│   └── pasien-form.php
├── index.php
├── login.php
├── logout.php
└── README.md
```

## Persiapan dan Instalasi (XAMPP)

1. Pastikan XAMPP sudah terpasang.
2. Salin folder proyek `siklinik` ke direktori `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Import file `database/01_db_klinik_latihan.sql` terlebih dahulu. Skrip ini membuat database `db_klinik`, tiga tabel inti (`pasien`, `dokter`, dan `kunjungan`), serta data awal latihan.
6. Setelah skrip pertama selesai, import `database/02_tambahan.sql`. Skrip ini membuat tabel pendukung `users` dan `log_perubahan_kunjungan`.
7. Periksa pengaturan koneksi pada `config/app.php`, terutama `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `BASE_URL`. Sesuaikan dengan konfigurasi MySQL lokal.
8. Pastikan ekstensi PHP `pdo_mysql` aktif.
9. Buka aplikasi melalui `http://localhost/siklinik/login.php`.

> **Peringatan:** file `01_db_klinik_latihan.sql` menjalankan `DROP DATABASE IF EXISTS db_klinik` sebelum membuat ulang database. Jika database `db_klinik` sudah berisi data yang ingin dipertahankan, lakukan ekspor/backup terlebih dahulu sebelum mengimpor skrip tersebut.

## Konfigurasi Tanggal Acuan

Mode demo menggunakan tanggal acuan **13 November 2026** (`2026-11-13`) agar hasil query sesuai dengan data latihan. Pengaturan berada di `config/app.php` melalui konstanta `DEMO_MODE` dan `TANGGAL_ACUAN`.

## Akun Demo

| Peran | Username | Password |
|---|---|---|
| Petugas Pendaftaran | `petugas` | `petugas123` |
| Kepala Klinik | `kepala` | `kepala123` |

Akun tersebut hanya untuk demonstrasi lokal. Ganti password dan konfigurasi database sebelum aplikasi digunakan di lingkungan selain demo.

## Pembagian Hak Akses

- **Petugas Pendaftaran:** mengakses dashboard, mengelola data pasien, melihat data dokter, melakukan registrasi dan koreksi kunjungan, serta melihat bukti kunjungan.
- **Kepala Klinik:** mengakses dashboard, melihat data pasien dan kunjungan, mengelola data dokter, serta membuka halaman laporan.

## Aturan Bisnis dan Keamanan

- Usia pasien dihitung dari `tgl_lahir` berdasarkan tanggal acuan, bukan disimpan sebagai kolom usia.
- Biaya kunjungan wajib lebih besar dari nol.
- Tanggal kunjungan tidak boleh melewati tanggal acuan.
- Data kunjungan tidak dihapus. Koreksi dilakukan dengan `UPDATE` dan dicatat pada `log_perubahan_kunjungan`.
- Pembaruan kunjungan dan penyimpanan log koreksi dilakukan dalam satu transaksi.
- Penghapusan pasien atau dokter yang masih memiliki data kunjungan terkait ditangani melalui pemeriksaan relasi/foreign key dan pesan kesalahan yang ramah.
- Query dengan input pengguna menggunakan prepared statement PDO.
- Password disimpan dalam bentuk hash dan diverifikasi saat login.
- Akses halaman dan aksi tertentu dibatasi berdasarkan peran pengguna.
- Formulir POST menggunakan token CSRF dan keluaran teks di-encode untuk mengurangi risiko XSS.

## Pengujian

Berdasarkan pengujian pada data awal latihan, fitur query **Soal 4a sampai 4j** telah diperiksa melalui aplikasi dan hasilnya sesuai dengan hasil acuan. Pengujian tambahan mencakup validasi biaya, batas tanggal, koreksi kunjungan dan log perubahan, serta fungsi pengelolaan data pasien dan dokter.

Untuk hasil rinci, lihat `docs/lembar_pengujian.md` dan laporan Mini Project SiKlinik.

## Berkas Pendukung

- `database/01_db_klinik_latihan.sql` — skema dan data awal tiga tabel inti.
- `database/02_tambahan.sql` — tabel tambahan untuk akun pengguna dan log koreksi.
- `database/query_soal_4a_4j.sql` — query untuk Soal 4a–4j.
- `docs/PANDUAN_QUERY_SQL_4A_4J.md` — panduan query SQL.
- `docs/lembar_pengujian.md` — lembar pengujian fitur.
- `docs/template_laporan.md` — kerangka dokumentasi laporan.

## Batasan

SiKlinik merupakan prototipe pembelajaran yang dijalankan pada lingkungan lokal. Aplikasi ini bukan sistem rekam medis siap produksi. Integrasi pembayaran, BPJS, laboratorium, resep elektronik, deployment HTTPS, dan audit keamanan menyeluruh berada di luar ruang lingkup mini proyek.

---

**SiKlinik — Mini Project Basis Data Lanjut, Kelas 2025B**  
Program Studi Manajemen Informatika, Fakultas Vokasi, Universitas Negeri Surabaya · 2026
