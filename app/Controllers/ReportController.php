<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controlador;
final class ReportController extends Controlador
{
    public function index(): void { $usuario=$this->requiereRol(['admin','agente']); $sql='SELECT g.nombre, COUNT(t.id) total, COUNT(t.id) FILTER (WHERE t.estado=\'resuelto\') resueltos FROM gerencias g LEFT JOIN tickets t ON t.gerencia_id=g.id GROUP BY g.id,g.nombre ORDER BY total DESC'; $reporte=$this->database->pdo()->query($sql)->fetchAll(); $this->vista('reportes/index',compact('usuario','reporte')); }
}
