<?php
declare(strict_types=1);
require dirname(__DIR__) . '/bootstrap.php';
use App\Core\Database;
use App\Controllers\{AuthController,DashboardController,TicketController,AgentController,ReportController};
$database=new Database($config['db']); $ruta=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '/'; $metodo=$_SERVER['REQUEST_METHOD'];
$auth=new AuthController($config,$database); $dashboard=new DashboardController($config,$database); $tickets=new TicketController($config,$database); $agentes=new AgentController($config,$database); $reportes=new ReportController($config,$database);
if($ruta==='/' ){ header('Location: /login'); exit; }
if($ruta==='/login'&&$metodo==='GET')$auth->login(); elseif($ruta==='/login'&&$metodo==='POST')$auth->autenticar(); elseif($ruta==='/salir'&&$metodo==='POST')$auth->salir(); elseif($ruta==='/dashboard')$dashboard->index(); elseif($ruta==='/tickets'&&$metodo==='GET')$tickets->index(); elseif($ruta==='/tickets/nuevo'&&$metodo==='GET')$tickets->nuevo(); elseif($ruta==='/tickets'&&$metodo==='POST')$tickets->guardar(); elseif(preg_match('#^/tickets/(\d+)$#',$ruta,$m))$tickets->ver((int)$m[1]); elseif($ruta==='/api/modulos')$tickets->modulos(); elseif($ruta==='/agentes'&&$metodo==='GET')$agentes->index(); elseif($ruta==='/agentes/asignar'&&$metodo==='POST')$agentes->asignar(); elseif($ruta==='/reportes')$reportes->index(); else {http_response_code(404);echo 'Página no encontrada.';}
