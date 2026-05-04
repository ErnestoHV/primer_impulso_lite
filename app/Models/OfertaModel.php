<?php
namespace App\Models;

use CodeIgniter\Model;

class OfertaModel extends Model
{
    protected $table      = 'oferta';
    protected $primaryKey = 'id_oferta';

    protected $allowedFields = [
    'titulo',
    'descripcion',
    'salario',
    'ubicacion',
    'fecha_publicacion',
    'estado_oferta',
    'jornada',
    'modalidad',
    'requisitos',   // NUEVO
    'beneficios',   // NUEVO
    'empresa_id_empresa'
    ];

    protected $returnType = 'array';

    public function getFeedOfertas(int $limite = 5, ?string $cursorFecha = null, ?int $cursorId = null): array
    {
        $builder = $this->db->table('oferta o')
            ->select('o.id_oferta, o.titulo, o.descripcion, o.salario, o.ubicacion,
                      o.fecha_publicacion, o.jornada, o.modalidad, o.estado_oferta,
                      e.nombre_e, e.foto_perfil AS foto_empresa')
            ->join('empresa e', 'e.id_empresa = o.empresa_id_empresa')
            ->where('o.estado_oferta', 'Activa')
            ->orderBy('o.fecha_publicacion', 'DESC')
            ->orderBy('o.id_oferta', 'DESC')
            ->limit($limite + 1);

        if ($cursorFecha !== null && $cursorId !== null) {
            $builder->groupStart()
                ->where('o.fecha_publicacion <', $cursorFecha)
                ->orGroupStart()
                    ->where('o.fecha_publicacion', $cursorFecha)
                    ->where('o.id_oferta <', $cursorId)
                ->groupEnd()
            ->groupEnd();
        }

        $resultados = $builder->get()->getResultArray();

        $hayMas = count($resultados) > $limite;
        if ($hayMas) {
            array_pop($resultados);
        }

        return [
            'ofertas' => $resultados,
            'hay_mas' => $hayMas,
        ];
    }
}