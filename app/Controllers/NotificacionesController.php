<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\NotificacionModel;

class NotificacionesController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // Devuelve el usuario_id de la sesión activa, o null si no hay sesión.
    // ─────────────────────────────────────────────────────────────
    private function getUsuarioId(): ?int
    {
        if (!session()->get('isLoggedIn')) {
            return null;
        }
        return (int) session()->get('id_usuario');
    }

    // ─────────────────────────────────────────────────────────────
    // GET /notificaciones/recientes
    // Retorna JSON con las últimas 15 notificaciones y el conteo no leído.
    // ─────────────────────────────────────────────────────────────
    public function recientes(): \CodeIgniter\HTTP\ResponseInterface
    {
        $uid = $this->getUsuarioId();
        if (!$uid) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        $model          = new NotificacionModel();
        $notificaciones = $model->getRecientes($uid, 15);
        $noLeidas       = $model->contarNoLeidas($uid);

        return $this->response->setJSON([
            'notificaciones' => $notificaciones,
            'no_leidas'      => $noLeidas,
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // POST /notificaciones/leer/:id
    // Marca una notificación como leída. Verifica que sea del usuario actual.
    // ─────────────────────────────────────────────────────────────
    public function leer(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $uid = $this->getUsuarioId();
        if (!$uid) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        (new NotificacionModel())->marcarLeida($id, $uid);

        return $this->response->setJSON(['success' => true]);
    }

    // ─────────────────────────────────────────────────────────────
    // POST /notificaciones/leer-todas
    // Marca todas las notificaciones del usuario activo como leídas.
    // ─────────────────────────────────────────────────────────────
    public function leerTodas(): \CodeIgniter\HTTP\ResponseInterface
    {
        $uid = $this->getUsuarioId();
        if (!$uid) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        (new NotificacionModel())->marcarTodasLeidas($uid);

        return $this->response->setJSON(['success' => true]);
    }
}
