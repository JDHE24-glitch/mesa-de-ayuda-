<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Modelo;
final class Area extends Modelo { public function todas(): array { return $this->consultar('SELECT * FROM areas WHERE activo=true ORDER BY nombre'); } }
