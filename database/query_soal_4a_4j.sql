-- =============================================================
-- SI KLINIK - QUERY LATIHAN SOAL 4a s.d. 4j
-- Mata Kuliah: Basis Data Lanjut
-- Basis data : db_klinik
--
-- Gunakan database dan data awal dari dokumen Latihan Query SQL.
-- File ini hanya menjalankan SELECT; tidak mengubah data atau struktur.
-- Semua query ditulis tanpa subquery dan memakai SQL eksplisit.
-- Tanggal acuan demo mengikuti ketentuan dosen: 13 November 2026.
-- =============================================================

USE db_klinik;
SET @TANGGAL_ACUAN = '2026-11-13';

-- -------------------------------------------------------------
-- SOAL 4a
-- Tampilkan nama dokter yang memiliki spesialis 'Anak'.
-- Konsep: SELECT + WHERE
-- Hasil yang diharapkan:
-- nama_dokter
-- dr. Sinta Wulandari, Sp.A
-- -------------------------------------------------------------
SELECT nama_dokter
FROM dokter
WHERE spesialis = 'Anak';


-- -------------------------------------------------------------
-- SOAL 4b
-- Riwayat kunjungan Budi Santoso, tanggal terbaru lebih dahulu.
-- Konsep: INNER JOIN + ORDER BY DESC
-- Hasil yang diharapkan:
-- 2026-10-05 | dr. Arif Hidayat         | Demam      | 150000.00
-- 2026-08-22 | dr. Teguh Prakoso, Sp.PD | Hipertensi | 350000.00
-- 2026-05-18 | dr. Teguh Prakoso, Sp.PD | Hipertensi | 350000.00
-- 2026-02-10 | dr. Arif Hidayat         | ISPA       | 150000.00
-- -------------------------------------------------------------
SELECT k.tgl_kunjungan,
       d.nama_dokter,
       k.diagnosa,
       k.biaya
FROM pasien AS p
INNER JOIN kunjungan AS k
    ON k.id_pasien = p.id_pasien
INNER JOIN dokter AS d
    ON d.id_dokter = k.id_dokter
WHERE p.nama = 'Budi Santoso'
ORDER BY k.tgl_kunjungan DESC;


-- -------------------------------------------------------------
-- SOAL 4c
-- Kinerja dokter selama Oktober 2026.
-- Konsep: COUNT + SUM + GROUP BY + filter bulan
-- Hasil yang diharapkan:
-- dr. Arif Hidayat         | 2 | 300000.00
-- dr. Sinta Wulandari, Sp.A| 1 | 200000.00
-- dr. Teguh Prakoso, Sp.PD| 2 | 750000.00
-- -------------------------------------------------------------
SELECT d.nama_dokter,
       COUNT(k.id_kunjungan) AS jumlah_kunjungan,
       SUM(k.biaya) AS total_pendapatan
FROM dokter AS d
INNER JOIN kunjungan AS k
    ON k.id_dokter = d.id_dokter
WHERE k.tgl_kunjungan >= '2026-10-01'
  AND k.tgl_kunjungan <  '2026-11-01'
GROUP BY d.id_dokter, d.nama_dokter
ORDER BY d.nama_dokter;


-- -------------------------------------------------------------
-- SOAL 4d
-- Tampilkan pasien dengan usia lebih dari 60 tahun.
-- Usia dihitung dari tgl_lahir terhadap @TANGGAL_ACUAN.
-- Konsep: TIMESTAMPDIFF + tanggal acuan
-- Hasil yang diharapkan:
-- Ani Suryani   | 68
-- Sri Wahyuni   | 64
-- -------------------------------------------------------------
SELECT p.nama,
       TIMESTAMPDIFF(YEAR, p.tgl_lahir, @TANGGAL_ACUAN) AS usia
FROM pasien AS p
WHERE TIMESTAMPDIFF(YEAR, p.tgl_lahir, @TANGGAL_ACUAN) > 60;


-- -------------------------------------------------------------
-- SOAL 4e
-- Dokter yang pernah menangani lebih dari 2 pasien berbeda.
-- Konsep: COUNT(DISTINCT) + GROUP BY + HAVING
-- Hasil yang diharapkan:
-- dr. Teguh Prakoso, Sp.PD | 3
-- -------------------------------------------------------------
SELECT d.nama_dokter,
       COUNT(DISTINCT k.id_pasien) AS jumlah_pasien
FROM dokter AS d
INNER JOIN kunjungan AS k
    ON k.id_dokter = d.id_dokter
GROUP BY d.id_dokter, d.nama_dokter
HAVING COUNT(DISTINCT k.id_pasien) > 2;


-- -------------------------------------------------------------
-- SOAL 4f
-- Jumlah pasien berdasarkan jenis kelamin.
-- Konsep: COUNT + GROUP BY
-- Hasil yang diharapkan:
-- L | 3
-- P | 3
-- -------------------------------------------------------------
SELECT p.jenis_kelamin,
       COUNT(*) AS jumlah_pasien
FROM pasien AS p
GROUP BY p.jenis_kelamin;


-- -------------------------------------------------------------
-- SOAL 4g
-- Lima diagnosis yang paling sering muncul.
-- Konsep: COUNT + GROUP BY + ORDER BY + LIMIT
-- Hasil yang diharapkan:
-- ISPA             | 3
-- Hipertensi       | 3
-- Demam            | 2
-- Diabetes Melitus | 2
-- Gastritis atau Diare | 1
-- Catatan latihan: baris kelima boleh Gastritis atau Diare karena
-- masing-masing muncul satu kali.
-- -------------------------------------------------------------
SELECT k.diagnosa,
       COUNT(*) AS jumlah
FROM kunjungan AS k
GROUP BY k.diagnosa
ORDER BY jumlah DESC
LIMIT 5;


-- -------------------------------------------------------------
-- SOAL 4h
-- Rata-rata biaya kunjungan per spesialis, dibulatkan tanpa desimal.
-- Konsep: INNER JOIN + AVG + ROUND + GROUP BY + ORDER BY
-- Hasil yang diharapkan:
-- Penyakit Dalam | 370000
-- Anak           | 200000
-- Umum           | 150000
-- -------------------------------------------------------------
SELECT d.spesialis,
       ROUND(AVG(k.biaya), 0) AS rata_biaya
FROM dokter AS d
INNER JOIN kunjungan AS k
    ON k.id_dokter = d.id_dokter
GROUP BY d.spesialis
ORDER BY rata_biaya DESC;


-- -------------------------------------------------------------
-- SOAL 4i
-- Dokter yang belum pernah menangani kunjungan.
-- Konsep: LEFT JOIN + IS NULL
-- Hasil yang diharapkan:
-- dr. Laras Ayu, Sp.KK | Kulit
-- -------------------------------------------------------------
SELECT d.nama_dokter,
       d.spesialis
FROM dokter AS d
LEFT JOIN kunjungan AS k
    ON k.id_dokter = d.id_dokter
WHERE k.id_kunjungan IS NULL;


-- -------------------------------------------------------------
-- SOAL 4j
-- Pasien dengan lebih dari 3 kunjungan selama tahun 2026.
-- Konsep: INNER JOIN + COUNT + SUM + GROUP BY + HAVING
-- Hasil yang diharapkan:
-- Budi Santoso | 4 | 1000000.00
-- -------------------------------------------------------------
SELECT p.nama,
       COUNT(k.id_kunjungan) AS jumlah_kunjungan,
       SUM(k.biaya) AS total_biaya
FROM pasien AS p
INNER JOIN kunjungan AS k
    ON k.id_pasien = p.id_pasien
WHERE k.tgl_kunjungan >= '2026-01-01'
  AND k.tgl_kunjungan <  '2027-01-01'
GROUP BY p.id_pasien, p.nama
HAVING COUNT(k.id_kunjungan) > 3;

-- =============================================================
-- SELESAI: QUERY SOAL 4a-4j
-- Jalankan pada data awal latihan untuk memperoleh hasil di atas.
-- Jika data telah ditambah/dikoreksi, hasil agregat dapat berbeda.
-- =============================================================
