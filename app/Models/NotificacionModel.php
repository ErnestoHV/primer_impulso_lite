<?php
namespace App\Models;

use CodeIgniter\Model;

class NotificacionModel extends Model
{
    protected $table         = 'notificaciones';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['usuario_id', 'tipo', 'mensaje', 'url_destino', 'leida'];

    // ─────────────────────────────────────────────────────────────
    // Inserta una nueva notificación para un usuario.
    // $url debe ser una ruta relativa, p.ej. "egresado/postulaciones"
    // ─────────────────────────────────────────────────────────────
    public function crear(int $usuarioId, string $tipo, string $mensaje, ?string $url = null): void
    {
        $this->insert([
            'usuario_id'  => $usuarioId,
            'tipo'        => $tipo,
            'mensaje'     => $mensaje,
            'url_destino' => $url,
            'leida'       => 0,
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // Retorna las últimas $limite notificaciones del usuario.
    // ─────────────────────────────────────────────────────────────
    public function getRecientes(int $usuarioId, int $limite = 15): array
    {
        return $this->where('usuario_id', $usuarioId)
                    ->orderBy('fecha_creacion', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }

    // ─────────────────────────────────────────────────────────────
    // Cuenta las notificaciones no leídas de un usuario.
    // ─────────────────────────────────────────────────────────────
    public function contarNoLeidas(int $usuarioId): int
    {
        return $this->where('usuario_id', $usuarioId)
                    ->where('leida', 0)
                    ->countAllResults();
    }

    // ─────────────────────────────────────────────────────────────
    // Marca una notificación específica como leída (verificando ownership).
    // ─────────────────────────────────────────────────────────────
    public function marcarLeida(int $id, int $usuarioId): void
    {
        $this->where('id', $id)
             ->where('usuario_id', $usuarioId)
             ->set(['leida' => 1])
             ->update();
    }

    // ─────────────────────────────────────────────────────────────
    // Marca todas las notificaciones del usuario como leídas.
    // ─────────────────────────────────────────────────────────────
    public function marcarTodasLeidas(int $usuarioId): void
    {
        $this->where('usuario_id', $usuarioId)
             ->where('leida', 0)
             ->set(['leida' => 1])
             ->update();
    }
}
