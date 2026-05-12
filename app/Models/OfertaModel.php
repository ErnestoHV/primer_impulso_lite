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
     
    /**
     * @param array $filtros
     * @param int $porPagina
     * @param int $offset
     * @return array
     */
    public function buscarConFiltros($filtros = [], $porPagina = 10, $offset = 0)
    {
        $builder = $this->db->table($this->table);
        $builder->select('oferta.*, empresa.nombre_e, empresa.foto_perfil AS foto_empresa');
        $builder->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa', 'left');
        
        // 1. Búsqueda por texto (título, descripción, empresa)
        if (!empty($filtros['busqueda'])) {
            $builder->groupStart()
                    ->like('oferta.titulo', $filtros['busqueda'])
                    ->orLike('oferta.descripcion', $filtros['busqueda'])
                    ->orLike('oferta.requisitos', $filtros['busqueda'])
                    ->orLike('oferta.beneficios', $filtros['busqueda'])
                    ->orLike('empresa.nombre_e', $filtros['busqueda'])
                    ->groupEnd();
        }
        
        if (!empty($filtros['salario_min']) && is_numeric($filtros['salario_min'])) {
            $builder->where('oferta.salario >=', $filtros['salario_min']);
        }

        if (!empty($filtros['salario_max']) && is_numeric($filtros['salario_max'])) {
            $builder->where('oferta.salario <=', $filtros['salario_max']);
        }

        if (!empty($filtros['ubicacion'])) {
            $builder->like('oferta.ubicacion', $filtros['ubicacion']);
        }

        if (!empty($filtros['jornada'])) {
            $builder->where('oferta.jornada', $filtros['jornada']);
        }
        
        if (!empty($filtros['modalidad'])) {
            $builder->where('oferta.modalidad', $filtros['modalidad']);
        }
        
        // 7. Estado de la oferta (por defecto solo activas)
        if (!empty($filtros['estado_oferta'])) {
            $builder->where('oferta.estado_oferta', $filtros['estado_oferta']);
        } else {
            $builder->where('oferta.estado_oferta', 'activa');
        }
        
        $builder->orderBy('oferta.fecha_publicacion', 'DESC');
        $total = $builder->countAllResults(false);
        $builder->limit($porPagina, $offset);
        
        $ofertas = $builder->get()->getResultArray();
        
        return [
            'ofertas' => $ofertas,
            'total'   => $total,
            'hay_mas' => ($offset + $porPagina) < $total
        ];
    }
    
    /* Obtener valores únicos para filtros (útil para selects dinámicos)*/
    public function getOpcionesFiltro($campo)
    {
        return $this->select($campo)
                    ->distinct()
                    ->where($campo . ' !=', null)
                    ->where($campo . ' !=', '')
                    ->where('estado_oferta', 'activa')
                    ->orderBy($campo, 'ASC')
                    ->findAll();
    }

}