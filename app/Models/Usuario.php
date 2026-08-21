<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Modelo;
final class Usuario extends Modelo
{
    public function porAuthId(string $authId): ?array { return $this->consultar('SELECT u.*, g.nombre AS gerencia_nombre FROM usuarios u LEFT JOIN gerencias g ON g.id=u.gerencia_id WHERE u.auth_id = :id AND u.activo = true', ['id'=>$authId])[0] ?? null; }
    public function agentes(): array { return $this->consultar("SELECT id, nombre, email FROM usuarios WHERE rol IN ('admin','agente') AND activo=true ORDER BY nombre"); }
}
