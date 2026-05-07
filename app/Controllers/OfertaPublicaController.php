<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\OfertaModel;

class OfertaPublicaController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // GET /oferta/:id
    // Vista pública de una oferta. No requiere sesión.
    // ─────────────────────────────────────────────────────────────
    public function ver(int $id)
    {
        $oferta = (new OfertaModel())
            ->select('oferta.*, empresa.nombre_e, empresa.foto_perfil AS foto_empresa')
            ->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa')
            ->where('id_oferta', $id)
            ->first();

        if (!$oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $requisitos = !empty(trim($oferta['requisitos'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['requisitos']),
                fn($l) => trim($l) !== ''
            ))
            : [];

        $beneficios = !empty(trim($oferta['beneficios'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['beneficios']),
                fn($l) => trim($l) !== ''
            ))
            : [];

        // Detectar sesión activa para ajustar el CTA de la vista
        $sesionActiva  = session()->get('isLoggedIn') === true;
        $esEgresado    = session()->get('tipo_usuario') === 'Egresado';

        return view('oferta/publica', [
            'oferta'       => $oferta,
            'requisitos'   => $requisitos,
            'beneficios'   => $beneficios,
            'sesionActiva' => $sesionActiva,
            'esEgresado'   => $esEgresado,
        ]);
    }
}
