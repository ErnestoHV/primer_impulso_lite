<?php
namespace App\Models;

use CodeIgniter\Model;

class PostulacionModel extends Model
{
    protected $table = 'postulaciones';
    protected $primaryKey = 'id_postulaciones';

    protected $allowedFields = [
        'fecha_postulacion',
        'estado',
        'carta_presentacion',
        'retroalimentacion',
        'egresado_id_egresado',
        'oferta_id_oferta'
    ];

    protected $returnType = 'array';
}