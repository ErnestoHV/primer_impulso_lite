<?php
namespace App\Models;

use CodeIgniter\Model;

class RequisitoModel extends Model
{
    protected $table      = 'requisitos';
    protected $primaryKey = 'id_requisitos';

    protected $allowedFields = [
        'descripcion_r',
        'oferta_id_oferta2'
    ];

    protected $returnType = 'array';
}