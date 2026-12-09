# Lembar Pengujian SiKlinik

**Tanggal acuan demo:** 13 November 2026  
**Database:** `db_klinik` dari skrip latihan SQL Kasus 4

| No. | Soal | Halaman / Fitur | Hasil yang diharapkan pada data awal | Sesuai? |
|---:|---|---|---|---|
| 1 | 4a | Dokter – filter spesialis | Spesialis Anak menampilkan dr. Sinta Wulandari, Sp.A | ☑ Ya ☐ Tidak |
| 2 | 4b | Profil pasien – riwayat | Budi Santoso: 4 kunjungan, urut 05/10, 22/08, 18/05, 10/02/2026 | ☑ Ya ☐ Tidak |
| 3 | 4c | Dashboard – kinerja dokter Oktober 2026 | Arif: 2 / Rp300.000; Sinta: 1 / Rp200.000; Teguh: 2 / Rp750.000 | ☑ Ya ☐ Tidak |
| 4 | 4d | Pasien – usia/lansia | Ani Suryani 68 tahun; Sri Wahyuni 64 tahun | ☑ Ya ☐ Tidak |
| 5 | 4e | Dokter – pasien berbeda | dr. Teguh Prakoso, Sp.PD: 3 pasien berbeda | ☑ Ya ☐ Tidak |
| 6 | 4f | Dashboard – komposisi pasien | L = 3 dan P = 3 | ☑ Ya ☐ Tidak |
| 7 | 4g | Dashboard – diagnosis teratas | ISPA 3; Hipertensi 3; Demam 2; Diabetes Melitus 2; baris ke-5 Gastritis atau Diare 1 | ☑ Ya ☐ Tidak |
| 8 | 4h | Laporan – rata-rata biaya spesialis | Penyakit Dalam Rp370.000; Anak Rp200.000; Umum Rp150.000 | ☑ Ya ☐ Tidak |
| 9 | 4i | Dokter – belum menangani | dr. Laras Ayu, Sp.KK – Kulit | ☑ Ya ☐ Tidak |
| 10 | 4j | Laporan – pasien rutin 2026 | Budi Santoso: 4 kunjungan, total Rp1.000.000 | ☑ Ya ☐ Tidak |

## Uji validasi dan keamanan

| No. | Skenario | Hasil yang diharapkan | Sesuai? |
|---:|---|---|---|
| 11 | Biaya kunjungan 0 atau negatif | Ditolak dengan pesan validasi | ☑ Ya ☐ Tidak |
| 12 | Tanggal kunjungan melewati tanggal acuan | Ditolak | ☐ Ya ☐ Tidak |
| 13 | Menghapus pasien yang sudah memiliki kunjungan | Ditolak; data riwayat tetap ada | ☐ Ya ☐ Tidak |
| 14 | Menghapus dokter yang sudah menangani kunjungan | Ditolak; relasi tetap terjaga | ☐ Ya ☐ Tidak |
| 15 | Mengoreksi data kunjungan | UPDATE berhasil dan waktu koreksi tercatat pada `log_perubahan_kunjungan` | ☐ Ya ☐ Tidak |
| 16 | Membuka menu laporan menggunakan akun petugas | Akses ditolak | ☐ Ya ☐ Tidak |

