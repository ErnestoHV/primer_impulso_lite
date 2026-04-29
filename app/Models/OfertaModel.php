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
        'empresa_id_empresa',
        'requisitos',
        'beneficios'
    ];

    protected $returnType = 'array';
}