<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controlador, Seguridad, SupabaseAuth};
use App\Models\Usuario;
final class AuthController extends Controlador
{
    public function login(): void { if ($this->usuario()) $this->redirigir('/dashboard'); $this->vista('auth/login'); }
    public function autenticar(): void
    {
        Seguridad::validarCsrf($_POST['_csrf'] ?? null); $email=filter_var(trim($_POST['email']??''), FILTER_VALIDATE_EMAIL); $password=(string)($_POST['password']??'');
        if (!$email || $password==='') { $_SESSION['error']='Capture correo y contraseña.'; $this->redirigir('/login'); }
        try { $sesion=(new SupabaseAuth($this->config['supabase']))->iniciarSesion($email,$password); $perfil=(new Usuario($this->database->pdo()))->porAuthId($sesion['user']['id']); if (!$perfil) throw new \RuntimeException('Su cuenta no tiene perfil activo en Mesa de Ayuda.'); $_SESSION['usuario']=$perfil; $_SESSION['supabase_token']=$sesion['access_token']; session_regenerate_id(true); $this->redirigir('/dashboard'); }
        catch (\Throwable $e) { $_SESSION['error']=$e->getMessage(); $this->redirigir('/login'); }
    }
    public function salir(): void { Seguridad::validarCsrf($_POST['_csrf']??null); $_SESSION=[]; session_destroy(); $this->redirigir('/login'); }
}
