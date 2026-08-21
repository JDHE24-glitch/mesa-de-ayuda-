<?php
declare(strict_types=1);
namespace App\Core;
abstract class Controlador
{
    public function __construct(protected array $config, protected Database $database) {}
    protected function vista(string $nombre, array $datos = []): void { extract($datos, EXTR_SKIP); $config = $this->config; require dirname(__DIR__) . '/Views/' . $nombre . '.php'; }
    protected function redirigir(string $ruta): never { header('Location: ' . $ruta); exit; }
    protected function usuario(): ?array { return $_SESSION['usuario'] ?? null; }
    protected function requiereLogin(): array { if (!$this->usuario()) $this->redirigir('/login'); return $this->usuario(); }
    protected function requiereRol(array $roles): array { $usuario = $this->requiereLogin(); if (!in_array($usuario['rol'], $roles, true)) { http_response_code(403); exit('No tiene permiso para esta acción.'); } return $usuario; }
}
