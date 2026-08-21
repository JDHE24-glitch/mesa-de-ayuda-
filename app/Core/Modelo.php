<?php
declare(strict_types=1);
namespace App\Core;
use PDO;
abstract class Modelo
{
    public function __construct(protected PDO $db) {}
    protected function consultar(string $sql, array $parametros = []): array { $stmt = $this->db->prepare($sql); $stmt->execute($parametros); return $stmt->fetchAll(); }
    protected function ejecutar(string $sql, array $parametros = []): bool { $stmt = $this->db->prepare($sql); return $stmt->execute($parametros); }
}
