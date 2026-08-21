<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controlador, Seguridad};
use App\Models\{Ticket,Gerencia,Modulo};
final class TicketController extends Controlador
{
    public function index(): void { $usuario=$this->requiereLogin(); $tickets=(new Ticket($this->database->pdo()))->listar($usuario, ['estado'=>$_GET['estado']??'', 'q'=>trim($_GET['q']??'')]); $this->vista('tickets/index',compact('usuario','tickets')); }
    public function nuevo(): void { $usuario=$this->requiereLogin(); $gerencias=(new Gerencia($this->database->pdo()))->todas(); $this->vista('tickets/nuevo',compact('usuario','gerencias')); }
    public function guardar(): void { $usuario=$this->requiereLogin(); Seguridad::validarCsrf($_POST['_csrf']??null); $d=['titulo'=>trim($_POST['titulo']??''),'descripcion'=>trim($_POST['descripcion']??''),'prioridad'=>$_POST['prioridad']??'media','gerencia_id'=>$_POST['gerencia_id']??'','modulo_id'=>$_POST['modulo_id']??'']; if (mb_strlen($d['titulo'])<5 || mb_strlen($d['descripcion'])<10 || !in_array($d['prioridad'],['baja','media','alta','critica'],true) || !ctype_digit((string)$d['gerencia_id'])) { $_SESSION['error']='Revise los datos obligatorios del ticket.'; $this->redirigir('/tickets/nuevo'); } $id=(new Ticket($this->database->pdo()))->crear($d,(int)$usuario['id']); $_SESSION['exito']="Ticket #$id creado correctamente."; $this->redirigir('/tickets'); }
    public function ver(int $id): void { $usuario=$this->requiereLogin(); $ticket=(new Ticket($this->database->pdo()))->porId($id,$usuario); if (!$ticket) {http_response_code(404);exit('Ticket no encontrado.');} $this->vista('tickets/ver',compact('usuario','ticket')); }
    public function modulos(): void { $this->requiereLogin(); header('Content-Type: application/json'); echo json_encode((new Modulo($this->database->pdo()))->porGerencia((int)($_GET['gerencia']??0))); }
}
