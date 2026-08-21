<?php
declare(strict_types=1);
namespace App\Core;
final class Seguridad
{
    public static function tokenCsrf(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
    public static function validarCsrf(?string $token): void { if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) { http_response_code(419); exit('Solicitud no válida (CSRF).'); } }
    public static function e(?string $texto): string { return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}
