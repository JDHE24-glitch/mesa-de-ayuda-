<?php
declare(strict_types=1);

function cargarEntorno(string $archivo): void
{
    if (!is_file($archivo)) return;
    foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        if (str_starts_with(trim($linea), '#') || !str_contains($linea, '=')) continue;
        [$clave, $valor] = explode('=', $linea, 2);
        $_ENV[trim($clave)] = trim($valor, " \t\n\r\0\x0B\"");
    }
}

cargarEntorno(dirname(__DIR__) . '/.env');
function env(string $clave, ?string $defecto = null): ?string { return $_ENV[$clave] ?? getenv($clave) ?: $defecto; }

return [
    'app' => ['url' => env('APP_URL', 'http://localhost:8000'), 'key' => env('APP_KEY', '')],
    'db' => ['host' => env('DB_HOST'), 'port' => env('DB_PORT', '6543'), 'name' => env('DB_NAME', 'postgres'), 'user' => env('DB_USER'), 'password' => env('DB_PASSWORD'), 'sslmode' => env('DB_SSLMODE', 'require')],
    'supabase' => ['url' => rtrim((string) env('SUPABASE_URL'), '/'), 'anon_key' => env('SUPABASE_ANON_KEY'), 'service_key' => env('SUPABASE_SERVICE_ROLE_KEY')],
    'mail' => ['host' => env('MAIL_HOST'), 'port' => env('MAIL_PORT', '587'), 'username' => env('MAIL_USERNAME'), 'password' => env('MAIL_PASSWORD'), 'from' => env('MAIL_FROM'), 'from_name' => env('MAIL_FROM_NAME', 'Mesa de Ayuda')],
];
