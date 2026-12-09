# SiKlinik – Sistem Informasi Klinik

Aplikasi web skala kecil untuk Mini Project Basis Data Lanjut, Studi Kasus 4.

**Kelompok 8 – Kelas 2025B**
Program Studi Manajemen Informatika, Fakultas Vokasi, Universitas Negeri Surabaya (2026)

## Anggota dan Pembagian Tugas

| Nama | NIM | Peran / Tugas utama |
|---|---|---|
| Farhan Bagas Firmansyah | 25091397039 | Pengembangan aplikasi (PHP, query SQL Soal 4a–4j, antarmuka), skema basis data, pengelolaan repositori |
| Izzatus Shofwa Ar Rafei (Awa) | 25091397038 | Pengujian fitur Soal 4a–4j, pengisian lembar pengujian, pengumpulan screenshot bukti |
| Khayla Qutsy Mauliddina | 25091397060 | Pengujian validasi dan keamanan, dokumentasi (README dan laporan), pembagian tugas |

> Pembagian tugas di atas dapat disesuaikan dengan kontribusi sebenarnya. Riwayat kontribusi tiap anggota dapat dilihat pada tab **Insights → Contributors** dan riwayat commit repositori ini.

## Tautan

- Video demo: https://youtu.be/Q5sRI7xU90A
- Lembar pengujian: [`docs/lembar_pengujian.md`](docs/lembar_pengujian.md)
- Template laporan: [`docs/template_laporan.md`](docs/template_laporan.md)

## Teknologi

- PHP Native 8.1+ (PDO)
- MySQL/MariaDB (ekstensi PHP `pdo_mysql` harus aktif)
- HTML, CSS, Bootstrap 5
- Chart.js untuk grafik dashboard

## Fitur

- Login dua peran: Petugas Pendaftaran dan Kepala Klinik.
- Dashboard: ringkasan, kinerja dokter per bulan (Soal 4c), komposisi pasien (4f), lima diagnosis terbanyak (4g), dokter tanpa kunjungan (4i).
- Pasien: CRUD, pencarian, paginasi, usia dinamis dan filter lansia (4d).
- Profil pasien: riwayat kunjungan terbaru (4b), ringkasan kunjungan dan biaya tahunan.
- Dokter: CRUD, filter spesialis (4a), dokter dengan lebih dari dua pasien berbeda (4e), dokter belum pernah menangani kunjungan (4i).
- Kunjungan: registrasi, pencarian, koreksi data dengan log waktu, dan cetak bukti kunjungan; kunjungan tidak menyediakan tombol hapus.
- Laporan: rata-rata biaya per spesialis (4h) dan pasien rutin lebih dari tiga kunjungan per tahun (4j).

## Persiapan dan instalasi (Laragon / XAMPP)

1. Salin folder `siklinik` ke `C:\laragon\www\` (Laragon) atau `C:\xampp\htdocs\` (XAMPP).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin atau MySQL Workbench.
4. Import `database/01_db_klinik_latihan.sql` terlebih dahulu. File ini membuat `db_klinik`, tiga tabel inti, dan data awal sesuai dokumen Latihan Query SQL Kasus 4.
   - **Perhatian:** skrip ini menjalankan `DROP DATABASE IF EXISTS db_klinik`. Ekspor/backup database lama terlebih dahulu jika sudah memiliki database `db_klinik` yang ingin dipertahankan.
5. Setelah itu, import `database/02_tambahan.sql`. Skrip ini hanya menambahkan tabel `users` dan `log_perubahan_kunjungan`; struktur tabel `pasien`, `dokter`, dan `kunjungan` tidak diubah.
6. Periksa `config/app.php`:
   - `BASE_URL` default `/siklinik`.
   - `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` disesuaikan dengan server lokal.
   - `DEMO_MODE = true` menggunakan tanggal acuan `2026-11-13`, sesuai instruksi latihan. Untuk penggunaan produksi, ubah menjadi `false` agar aplikasi memakai tanggal hari ini.
7. Buka `http://localhost/siklinik/login.php`.

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Petugas Pendaftaran | `petugas` | `petugas123` |
| Kepala Klinik | `kepala` | `kepala123` |

Akun di atas hanya untuk demo lokal. Ganti akun dan password sebelum digunakan di luar lingkungan demo, dan jangan menyimpan kredensial asli di repositori.

## Pembagian akses

- **Petugas:** melihat dashboard, mengelola pasien, melihat dokter, mengelola registrasi/koreksi kunjungan.
- **Kepala Klinik:** melihat dashboard, pasien, dokter, kunjungan, mengelola master dokter, dan membuka laporan.

## Struktur folder

```text
siklinik/
├── assets/
│   ├── css/style.css
│   └── js/app.js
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
│   ├── template_laporan.md
│   └── screenshots/          (bukti pengujian)
├── includes/
├── pages/
├── index.php
├── login.php
├── logout.php
└── README.md
```

## Prinsip implementasi

- Database inti mengikuti skrip latihan SQL Kasus 4: `pasien`, `dokter`, dan `kunjungan`.
- Usia dihitung dengan `TIMESTAMPDIFF` berdasarkan tanggal acuan; kolom usia tidak ditambahkan ke tabel.
- Biaya kunjungan harus lebih dari 0 dan tanggal kunjungan tidak boleh melewati tanggal acuan.
- Kunjungan tidak dihapus. Koreksi menggunakan `UPDATE` dan mencatat data lama, data baru, pengguna, serta waktu koreksi di tabel tambahan.
- Laporan menggunakan pemilih bulan/tahun.
- Query soal ditulis sebagai SQL eksplisit (raw query), tidak menggunakan subquery. Input pengguna memakai prepared statement PDO.
- Operasi koreksi kunjungan dan pencatatan log dilakukan dalam satu transaksi.
- Daftar memakai pencarian dan paginasi 10 baris per halaman.
- Penghapusan pasien/dokter yang masih direferensikan akan ditolak dengan pesan yang ramah.

## Catatan pengumpulan

Sesuai dokumen Mini Project Basis Data Lanjut, luaran yang perlu disiapkan kelompok:

1. Tautan repositori Git berisi kode sumber dan README.
2. Berkas SQL untuk skema/data awal dan objek tambahan.
3. Laporan PDF berisi deskripsi sistem, daftar query per fitur beserta kode soal, screenshot setiap halaman, dan lembar pengujian.
4. Video demo 5–10 menit yang memperlihatkan seluruh fitur.

Setiap anggota kelompok perlu memiliki commit di repositori (minimal satu commit per anggota per minggu sesuai ketentuan umum).

## Pembaruan UI/UX Burgundy

Antarmuka menggunakan layout dashboard baru: sidebar navigasi vertikal, topbar informasi pengguna, panel ringkasan klinik, kartu metrik, panel analitik, dan akses cepat. Tampilan responsif untuk layar desktop dan ponsel. Pembaruan ini hanya mengubah lapisan presentasi; struktur database, query Soal 4a–4j, dan aturan bisnis tetap dipertahankan.

## Catatan UI/UX

Versi desain terbaru menggunakan layout dashboard terinspirasi healthcare CRM: sidebar burgundy/mauve, topbar pencarian dan profil, hero pelayanan, kartu statistik ringkas, tiga kolom analitik, tabel kinerja dokter, daftar diagnosis, kunjungan terbaru, panel dokter belum menangani, akses cepat, dan ringkasan tahunan. Lihat `docs/CATATAN_REDESIGN_UI.md`.

## Perubahan filter daftar (versi 3 Desember 2026)

- Filter spesialis dokter diterapkan otomatis saat dropdown berubah.
- Daftar kunjungan menerapkan pencarian otomatis setelah pengguna berhenti mengetik sejenak.
- Filter bulan kunjungan diterapkan langsung saat bulan dipilih.
- Tombol Cari dan Reset pada daftar kunjungan dihilangkan.
- Posisi scroll dipertahankan tanpa animasi smooth saat halaman memuat ulang setelah filter.
- Filter bulan menggunakan rentang tanggal awal bulan hingga awal bulan berikutnya.

Catatan data demo: data awal latihan tidak memiliki transaksi pada Januari 2026. Karena itu, memilih Januari 2026 seharusnya menampilkan 0 kunjungan (bukan semua transaksi). Oktober 2026 memiliki 5 kunjungan dan November 2026 memiliki 4 kunjungan.
Filter bulan pada halaman Kunjungan menggunakan dropdown Bulan dan Tahun. Tahun awal mengikuti TANGGAL_ACUAN; setelah bulan dipilih, daftar diperbarui otomatis.

## Daftar periksa sebelum pengumpulan

- [x] Kode sumber dan README di repositori
- [x] Berkas SQL (`database/`)
- [ ] Lembar pengujian terisi lengkap beserta screenshot
- [ ] Laporan PDF final
- [x] Video demo diunggah
- [ ] Setiap anggota memiliki commit di repositori
