<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
// use App\Models\UserModel;

class EgresadoController extends Controller
{
    public function index()
    {
        // echo 'Route= /EgresadoController::index || Controller=EgresadoController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        // helper(['form']);
        return view ('egresado/egresadoInicio');
    }

    public function aterrizaje()
    {
        // echo 'Route= /EgresadoController::index || Controller=EgresadoController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        // helper(['form']);
        return view ('egresado/aterrizaje');
    }
    
    public function detalle() {
        
            return view ('egresado/detalle_oferta');
    }
    public function postula() {
        
            return view ('egresado/postulacion');
    }
    public function perfil() {
        
            return view ('egresado/perfil');
    }
    public function postulaciones() {
        
            return view ('egresado/postulaciones');
    }
     public function configuracion() {
        
            return view ('egresado/configuracion');
    }
}

?>