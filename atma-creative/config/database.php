<?php
/**
 * Konfigurasi Aplikasi & Koneksi Database PDO (Atma Creative)
 * ------------------------------------------------------------------
 * File ini membaca konfigurasi sensitif dari berkas `.env` di root
 * proyek agar tidak ada kredensial sensitif yang di-hardcode.
 */

if (!function_exists('atma_load_env')) {
    function atma_load_env(string $envPath): void
    {
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            if ($val !== '' && (($val[0] === '"' && str_ends_with($val, '"')) || ($val[0] === "'" && str_ends_with($val, "'")))) {
                $val = substr($val, 1, -1);
            }
            if ($key !== '' && getenv($key) === false && !array_key_exists($key, $_ENV)) {
                putenv("$key=$val");
                $_ENV[$key] = $val;
            }
        }
    }
}

atma_load_env(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

if (!function_exists('atma_env')) {
    function atma_env(string $key, string $default = ''): string
    {
        $val = $_ENV[$key] ?? getenv($key);
        return ($val === false || $val === null) ? $default : (string) $val;
    }
}

/**
 * Mengembalikan instance PDO singleton dengan charset utf8mb4 dan prepared statements asli.
 */
function getDB(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $localConfigFile = __DIR__ . DIRECTORY_SEPARATOR . 'local.php';
    $localConfig = (is_file($localConfigFile) && is_readable($localConfigFile))
        ? (require $localConfigFile)
        : [];
    if (!is_array($localConfig)) {
        $localConfig = [];
    }

    $host = atma_env('DB_HOST', (string) ($localConfig['host'] ?? '127.0.0.1'));
    $port = atma_env('DB_PORT', (string) ($localConfig['port'] ?? '3306'));
    $name = atma_env('DB_NAME', (string) ($localConfig['database'] ?? 'atma_creative_db'));
    $user = atma_env('DB_USER', (string) ($localConfig['username'] ?? 'root'));
    $pass = atma_env('DB_PASSWORD', (string) ($localConfig['password'] ?? ''));
    $rawCharset = atma_env('DB_CHARSET', (string) ($localConfig['charset'] ?? 'utf8mb4'));
    $charset = in_array($rawCharset, ['utf8mb4', 'utf8'], true) ? $rawCharset : 'utf8mb4';

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $name, $charset);

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci",
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log('[Atma Creative DB Error] ' . $e->getMessage());
        throw new RuntimeException('Koneksi ke database gagal. Pastikan MySQL/MariaDB aktif dan konfigurasi .env sesuai.');
    }
}
