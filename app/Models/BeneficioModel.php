<?php
namespace App\Models;

use CodeIgniter\Model;

class BeneficioModel extends Model
{
    protected $table      = 'beneficios';
    protected $primaryKey = 'id_beneficios';

    protected $allowedFields = [
        'descripcion_b',
        'oferta_id_oferta1'
    ];

    protected $returnType = 'array';
}