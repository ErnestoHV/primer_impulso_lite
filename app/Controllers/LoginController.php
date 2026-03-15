<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
// use App\Models\UserModel;

class LoginController extends Controller
{
    public function index()
    {
        echo 'Route= /LoginController::index || Controller=LoginController';
        echo "<h1>LoginController</h1>";
        // print_r($this->session);
        helper(['form']);
        return view ('login/login');
    }
}
?>