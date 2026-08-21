<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controlador;
use App\Models\Ticket;
final class DashboardController extends Controlador
{
    public function index(): void { $usuario=$this->requiereLogin(); $ticket=new Ticket($this->database->pdo()); $estadisticas=$ticket->estadisticas($usuario); $this->vista('dashboard/index', compact('usuario','estadisticas')); }
}
