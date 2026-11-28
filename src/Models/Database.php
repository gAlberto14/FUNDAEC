<?php
namespace App\Models;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private string $host;
    private int $port;
    private string $db_name;
    private string $username;
    private string $password;
    private bool $ssl;
    private ?string $sslCa;
    private bool $sslVerify;

    public ?PDO $conn = null;

    public function __construct()
    {
        \App\Core\Env::load(dirname(__DIR__, 2) . '/.env');

        $this->host = self::env('DB_HOST', 'db');
        $this->port = (int) self::env('DB_PORT', '3306');
        $this->db_name = self::env('DB_NAME', 'inventario_db');
        $this->username = self::env('DB_USER');
        $this->password = self::env('DB_PASSWORD');
        $this->ssl = self::envBool('DB_SSL', false);
        $this->sslCa = self::env('DB_SSL_CA') ?: null;
        $this->sslVerify = self::envBool('DB_SSL_VERIFY', false);
    }

    public function getConnection(): PDO
    {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        if ($this->username === '' || $this->password === '') {
            throw new RuntimeException(
                'Configuracion de base de datos incompleta: defina las variables de entorno DB_USER y DB_PASSWORD (vea .env.example).'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->port,
            $this->db_name
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => max(1, (int) self::env('DB_TIMEOUT', '8')),
        ];

        if ($this->ssl) {
            // Aiven y TiDB Cloud usan TLS en su conexion publica.
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $this->sslVerify;
            $ca = $this->sslCa;
            if ($ca === null && is_file('/etc/ssl/certs/ca-certificates.crt')) {
                $ca = '/etc/ssl/certs/ca-certificates.crt';
            }
            if ($ca !== null) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
            }
        }

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

            $timezone = self::env('DB_TIMEZONE', '-05:00');
            if ($timezone !== '') {
                $this->conn->exec('SET time_zone = ' . $this->conn->quote($timezone));
            }
        } catch (PDOException $exception) {
            error_log('[DB] Error de conexion: ' . $exception->getMessage());
            throw new RuntimeException(
                'No se pudo conectar con la base de datos. Verifique DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD.',
                0,
                $exception
            );
        }

        return $this->conn;
    }

    private static function env(string $key, string $default = ''): string
    {
        $value = getenv($key);
        if ($value === false) {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? null;
        }

        return $value === null ? $default : (string) $value;
    }

    private static function envBool(string $key, bool $default = false): bool
    {
        $value = self::env($key);
        if ($value === '') {
            return $default;
        }

        return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on', 'si', 'sí'], true);
    }
}
