<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Controlador,Seguridad};
use App\Models\{Ticket,Usuario};
final class AgentController extends Controlador
{
    public function index(): void { $usuario=$this->requiereRol(['admin','agente']); $tickets=(new Ticket($this->database->pdo()))->listar($usuario); $agentes=(new Usuario($this->database->pdo()))->agentes(); $this->vista('agentes/index',compact('usuario','tickets','agentes')); }
    public function asignar(): void { $usuario=$this->requiereRol(['admin','agente']); Seguridad::validarCsrf($_POST['_csrf']??null); $id=(int)($_POST['ticket_id']??0); $agente=(int)($_POST['agente_id']??$usuario['id']); if(!$id||!$agente){http_response_code(422);exit('Datos inválidos.');} (new Ticket($this->database->pdo()))->asignar($id,$agente,(int)$usuario['id']); $_SESSION['exito']='Ticket asignado correctamente.'; $this->redirigir('/agentes'); }
}
