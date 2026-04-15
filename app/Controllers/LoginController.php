<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class LoginController extends Controller
{
    public function index()
    {
        // echo 'Route= /LoginController::index || Controller=LoginController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        helper(['form']);
        return view ('login/login');
    }

    // public function logIn()
    // {
    //     $session = session();
    //     $userModel = new UserModel();
    //     $email = $this->request->getVar('uEmail');
    //     $password = md5($this->request->getVar('uPassword'));

    //     $data = $userModel->where('correo', $email)->first();
        
    //     if($data)
    //     {
    //         // $pass = md5($data['passwork']);
    //         $pass = $data['passwork'];
    //         if($pass == $password)
    //         {
    //             $ses_data = 
    //             [
    //                 'id_usuario' => $data['id_usuario'],
    //                 'nombre_u' => $data['nombre_u'],
    //                 'apellido_pa' => $data['apellido_pa'],
    //                 'apellido_ma' => $data['apellido_ma'],
    //                 'correo' => $data['correo'],
    //                 'tipo_usuario' => $data['tipo_usuario'],
    //                 'isLoggedIn' => TRUE
    //             ];
    //             $session->set($ses_data);

    //             if($data['tipo_usuario'] == 'Egresado')
    //             {
    //                 return redirect()->to(base_url('egresado/aterrizaje')); //Ya funciona
    //             }
    //             else
    //             {
    //                 if($data['tipo_usuario'] == 'Empresa')
    //                 {
    //                     return redirect()->to(base_url('empresa/aterrizaje')); //Ya funciona
    //                 }
    //             }
            
    //         }
    //         else
    //         {
    //             $session->setFlashdata('msg', 'La contraseña no es válida.');
    //             return redirect()->to(base_url('error_404'));
    //         }
    //     }
    //     else
    //     {
    //         $session->setFlashdata('msg', 'El email introducidos no son válidos.');
    //         return redirect()->to(base_url('view/error'));
    //     }

    // }

    public function logIn()
{
    $session   = session();
    $userModel = new UserModel();
    $email     = $this->request->getVar('uEmail');
    $password  = md5($this->request->getVar('uPassword'));

    $data = $userModel->where('correo', $email)->first();

    if ($data) {
        $pass = $data['passwork'];
        if ($pass == $password) {

            // ── NUEVO: limpiar sesión previa antes de grabar la nueva ──
            $session->destroy();
            $session = session(); // re-inicializar después del destroy

            $ses_data = [
                'id_usuario'   => $data['id_usuario'],
                'nombre_u'     => $data['nombre_u'],
                'apellido_pa'  => $data['apellido_pa'],
                'apellido_ma'  => $data['apellido_ma'],
                'correo'       => $data['correo'],
                'tipo_usuario' => $data['tipo_usuario'],
                'isLoggedIn'   => TRUE
            ];
            $session->set($ses_data);

            if ($data['tipo_usuario'] == 'Egresado') {
                return redirect()->to(base_url('egresado/aterrizaje'));
            } elseif ($data['tipo_usuario'] == 'Empresa') {
                return redirect()->to(base_url('empresa/aterrizaje'));
            }

        } else {
            $session->setFlashdata('msg', 'La contraseña no es válida.');
            return redirect()->to(base_url('login'));
        }
    } else {
        $session->setFlashdata('msg', 'El correo introducido no es válido.');
        return redirect()->to(base_url('login'));
    }
}

    public function logOut()
    {
        $session = session();
        $session->remove('nombre_u','apellido_pa','apellido_ma','correo','tipo_usuario');
        session_destroy();

        return redirect()->to(base_url('login'));
    }
}
?>