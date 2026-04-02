<?php 
namespace App\Models;

use CodeIgniter\Model;

class EgresadoModel extends Model
{
    protected $table      = 'egresado';
    protected $primaryKey = 'id_egresado';
        protected $allowedFields = ['universidad','anio_egreso','cv','foto_perfil','usuario_id_usuario','carrera_id_carrera'];

    protected $returnType = 'array';
    // protected $useSoftDeletes = true;

    // protected $useTimeStamps = true;
    // protected $dateFormat = 'datetime';
    // protected $createdField = 'fecha_creacion_usuario';
    // protected $updatedField = 'fecha_modificacion_usuario';
    // protected $deletedField = 'fecha_borrado_usuario';
    
}

