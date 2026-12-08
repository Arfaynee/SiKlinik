# Panduan Menjalankan Query SQL SiKlinik (Soal 4a–4j)

## Prasyarat
1. Jalankan skrip database dan data awal Kasus 4 dari dokumen Latihan Query SQL.
2. Pastikan database yang aktif bernama `db_klinik` dan memiliki tabel `pasien`, `dokter`, serta `kunjungan`.
3. Untuk mencocokkan hasil yang diharapkan, gunakan data awal latihan (6 pasien, 4 dokter, 12 kunjungan) tanpa tambahan transaksi.
4. Tanggal acuan demo ditetapkan `2026-11-13`.

## Cara menjalankan di phpMyAdmin
1. Buka phpMyAdmin dan pilih database `db_klinik`.
2. Buka tab **SQL**.
3. Buka file `query_soal_4a_4j.sql`, salin seluruh isinya, lalu tempel ke editor SQL.
4. Klik **Kirim/Go**. Jika phpMyAdmin hanya menampilkan hasil query terakhir, jalankan tiap blok `SELECT` secara terpisah agar hasil setiap soal dapat diambil screenshot-nya.
5. Simpan screenshot hasil 4a sampai 4j untuk laporan dan lembar pengujian.

## Ringkasan hasil yang diharapkan pada data awal

| Soal | Hasil utama |
|---|---|
| 4a | dr. Sinta Wulandari, Sp.A |
| 4b | Empat riwayat kunjungan Budi Santoso, terbaru di atas |
| 4c | Oktober: Arif 2/Rp300.000; Sinta 1/Rp200.000; Teguh 2/Rp750.000 |
| 4d | Ani Suryani 68 tahun; Sri Wahyuni 64 tahun |
| 4e | dr. Teguh Prakoso, Sp.PD menangani 3 pasien berbeda |
| 4f | L = 3; P = 3 |
| 4g | ISPA 3; Hipertensi 3; Demam 2; Diabetes Melitus 2; Gastritis atau Diare 1 |
| 4h | Penyakit Dalam Rp370.000; Anak Rp200.000; Umum Rp150.000 |
| 4i | dr. Laras Ayu, Sp.KK — Kulit |
| 4j | Budi Santoso — 4 kunjungan — Rp1.000.000 |

**Penting:** file SQL ini hanya berisi `USE`, `SET`, dan perintah `SELECT`. File tidak membuat, menghapus, atau mengubah data/tabel. Jangan jalankan skrip setup database yang berisi `DROP DATABASE` hanya untuk menjalankan latihan query.
