<?php
declare(strict_types=1);

// Sesuaikan BASE_URL dengan nama folder aplikasi di htdocs/www.
const APP_NAME = 'SiKlinik';
const BASE_URL = '/siklinik';

// Mode demo mengikuti tanggal acuan pada modul latihan SQL.
// Ubah DEMO_MODE menjadi false saat aplikasi digunakan secara produksi.
const DEMO_MODE = true;
const TANGGAL_ACUAN = '2026-11-13';

const DB_HOST = '127.0.0.1';
const DB_NAME = 'db_klinik';
const DB_USER = 'root';
const DB_PASS = '';

date_default_timezone_set('Asia/Jakarta');
