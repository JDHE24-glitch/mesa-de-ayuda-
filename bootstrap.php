<?php
declare(strict_types=1);
session_name('mesa_ayuda');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>(($_SERVER['HTTPS'] ?? '') === 'on')]);
session_start();
spl_autoload_register(function(string $clase): void { if (str_starts_with($clase, 'App\\')) { $archivo=__DIR__ . '/' . str_replace('\\','/',$clase) . '.php'; if (is_file($archivo)) require $archivo; } });
$config = require __DIR__ . '/config/config.php';
set_exception_handler(function(Throwable $e): void { error_log((string)$e); http_response_code(500); echo '<h1>Error interno</h1><p>Revise la configuración de la aplicación.</p>'; });
