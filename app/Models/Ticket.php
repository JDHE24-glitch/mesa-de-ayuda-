<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Modelo;
final class Ticket extends Modelo
{
    public function listar(array $usuario, array $filtros = []): array
    {
        $sql = 'SELECT t.*, g.nombre gerencia, m.nombre modulo, creador.nombre creador, agente.nombre agente FROM tickets t JOIN gerencias g ON g.id=t.gerencia_id LEFT JOIN modulos m ON m.id=t.modulo_id JOIN usuarios creador ON creador.id=t.creado_por LEFT JOIN usuarios agente ON agente.id=t.asignado_a WHERE 1=1'; $p=[];
        if (!in_array($usuario['rol'], ['admin','agente'], true)) { $sql.=' AND t.creado_por=:usuario'; $p['usuario']=$usuario['id']; }
        if (!empty($filtros['estado'])) { $sql.=' AND t.estado=:estado'; $p['estado']=$filtros['estado']; }
        if (!empty($filtros['q'])) { $sql.=' AND (t.folio ILIKE :q OR t.titulo ILIKE :q)'; $p['q']='%'.$filtros['q'].'%'; }
        return $this->consultar($sql.' ORDER BY t.creado_en DESC', $p);
    }
    public function porId(int $id, array $usuario): ?array { $filas=$this->consultar('SELECT t.*, g.nombre gerencia, m.nombre modulo, u.nombre creador, a.nombre agente FROM tickets t JOIN gerencias g ON g.id=t.gerencia_id LEFT JOIN modulos m ON m.id=t.modulo_id JOIN usuarios u ON u.id=t.creado_por LEFT JOIN usuarios a ON a.id=t.asignado_a WHERE t.id=:id', ['id'=>$id]); $ticket=$filas[0]??null; if ($ticket && !in_array($usuario['rol'], ['admin','agente'],true) && (int)$ticket['creado_por'] !== (int)$usuario['id']) return null; return $ticket; }
    public function crear(array $d, int $usuarioId): int { $sql='INSERT INTO tickets (titulo, descripcion, prioridad, gerencia_id, modulo_id, creado_por) VALUES (:titulo,:descripcion,:prioridad,:gerencia,:modulo,:usuario) RETURNING id'; $stmt=$this->db->prepare($sql); $stmt->execute(['titulo'=>$d['titulo'],'descripcion'=>$d['descripcion'],'prioridad'=>$d['prioridad'],'gerencia'=>(int)$d['gerencia_id'],'modulo'=>$d['modulo_id']!==''?(int)$d['modulo_id']:null,'usuario'=>$usuarioId]); return (int)$stmt->fetchColumn(); }
    public function asignar(int $id, int $agenteId, int $actorId): bool { return $this->ejecutar("UPDATE tickets SET asignado_a=:agente, estado='en_proceso', actualizado_en=now() WHERE id=:id", ['agente'=>$agenteId,'id'=>$id]); }
    public function estadisticas(array $usuario): array { $p=[]; $where=''; if (!in_array($usuario['rol'],['admin','agente'],true)) {$where='WHERE creado_por=:id';$p=['id'=>$usuario['id']];} return $this->consultar("SELECT estado, COUNT(*) total FROM tickets $where GROUP BY estado", $p); }
}
