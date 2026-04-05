<?php
namespace App\Models;
 
use CodeIgniter\Model;
 
class EmpresaModel extends Model
{
    protected $table      = 'empresa';
    protected $primaryKey = 'id_empresa';
 
    protected $allowedFields = ['nombre_e','descripcion','sitio_web','telefono', 'foto_perfil','usuario_id_usuario2'];
 
    protected $returnType = 'array';
}