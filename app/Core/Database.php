<?php
declare(strict_types=1);
namespace App\Core;
use PDO;
use PDOException;

final class Database
{
    private PDO $conexion;
    public function __construct(array $config)
    {
        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s;sslmode=%s', $config['host'], $config['port'], $config['name'], $config['sslmode']);
        try { $this->conexion = new PDO($dsn, $config['user'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]); }
        catch (PDOException $e) { throw new PDOException('No fue posible conectar a la base de datos. Revise el archivo .env.', 0, $e); }
    }
    public function pdo(): PDO { return $this->conexion; }
}
