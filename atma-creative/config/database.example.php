<?php
/**
 * Contoh Konfigurasi Koneksi Database PDO — Atma Creative
 * ------------------------------------------------------------------
 * Salin pengaturan di `.env.example` menjadi `.env` di root proyek,
 * lalu sesuaikan DB_HOST, DB_PORT, DB_NAME, DB_USER, dan DB_PASSWORD.
 * Jangan menuliskan password produksi secara langsung di repositori Git.
 */

return [
    'driver'    => 'mysql',
    'host'      => getenv('DB_HOST') ?: '127.0.0.1',
    'port'      => getenv('DB_PORT') ?: '3306',
    'database'  => getenv('DB_NAME') ?: 'atma_creative_db',
    'username'  => getenv('DB_USER') ?: 'root',
    'password'  => getenv('DB_PASSWORD') ?: '',
    'charset'   => getenv('DB_CHARSET') ?: 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'options'   => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ],
];
