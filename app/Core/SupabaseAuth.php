<?php
declare(strict_types=1);
namespace App\Core;
final class SupabaseAuth
{
    public function __construct(private array $config) {}
    public function iniciarSesion(string $email, string $password): array
    {
        if (empty($this->config['url']) || empty($this->config['anon_key'])) throw new \RuntimeException('Configure SUPABASE_URL y SUPABASE_ANON_KEY en .env.');
        $curl = curl_init($this->config['url'] . '/auth/v1/token?grant_type=password');
        curl_setopt_array($curl, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode(['email' => $email, 'password' => $password]), CURLOPT_HTTPHEADER => ['apikey: ' . $this->config['anon_key'], 'Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
        $respuesta = curl_exec($curl); $codigo = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE); curl_close($curl);
        $datos = json_decode((string) $respuesta, true);
        if ($codigo >= 300 || empty($datos['user']['id'])) throw new \RuntimeException('Correo o contraseña incorrectos.');
        return $datos;
    }
}
