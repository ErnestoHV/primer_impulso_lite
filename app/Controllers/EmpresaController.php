<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
// use App\Models\UserModel;

class EmpresaController extends Controller
{
    public function index()
    {
        // echo 'Route= /EmpresaController::index || Controller=EmpresaController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        // helper(['form']);
        return view ('empresa/empresaInicio');
    }
}
?>