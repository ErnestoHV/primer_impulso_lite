<?php 
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'usuario';
    protected $primaryKey = 'id_usuario';
    protected $allowedFields = ['nombre_u','apellido_pa','apellido_ma','telefono_u','correo','passwork','tipo_usuario',
    /*'fecha_creacion_usuario','fecha_modificacion_usuario','fecha_borrado_usuario'*/];

    protected $returnType = 'array';
    // protected $useSoftDeletes = true;

    // protected $useTimeStamps = true;
    // protected $dateFormat = 'datetime';
    // protected $createdField = 'fecha_creacion_usuario';
    // protected $updatedField = 'fecha_modificacion_usuario';
    // protected $deletedField = 'fecha_borrado_usuario';
    
}

