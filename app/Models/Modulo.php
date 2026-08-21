<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Modelo;
final class Modulo extends Modelo { public function porGerencia(int $gerencia): array { return $this->consultar('SELECT * FROM modulos WHERE gerencia_id=:id AND activo=true ORDER BY nombre',['id'=>$gerencia]); } }
