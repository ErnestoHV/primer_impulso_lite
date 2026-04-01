<?php
 
namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
 
class RegistroController extends Controller
{
    // GET /registro — muestra el formulario
    public function index()
    {
        return view('login/registro');
    }
 
    // POST /registro/guardar — procesa el formulario
    public function guardar()
    {
        $session = session();
 
        // ── Validación ──────────────────────────────────────────────
        $rules = [
            'nombre_u'        => 'required|min_length[2]|max_length[45]',
            'apellido_pa'     => 'required|min_length[2]|max_length[45]',
            'apellido_ma'     => 'required|min_length[2]|max_length[45]',
            'telefono_u'      => 'required|max_length[25]',
            'correo'          => 'required|valid_email|max_length[255]|is_unique[usuario.correo]',
            'passwork'        => 'required|min_length[6]',
            'passwork_confirm'=> 'required|matches[passwork]',
            'tipo_usuario'    => 'required|in_list[Egresado,Empresa]',
        ];
 
        $messages = [
            'correo'          => ['is_unique' => 'Ese correo ya está registrado.'],
            'passwork'        => ['min_length' => 'La contraseña debe tener al menos 6 caracteres.'],
            'passwork_confirm'=> ['matches'    => 'Las contraseñas no coinciden.'],
            'tipo_usuario'    => ['in_list'    => 'Tipo de usuario no válido.'],
        ];
 
        if (! $this->validate($rules, $messages)) {
            // Regresa al formulario con los errores
            $session->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->back()->withInput();
        }
 
        // ── Guardar en BD ────────────────────────────────────────────
        $userModel = new UserModel();
 
        $userModel->insert([
            'nombre_u'    => $this->request->getPost('nombre_u'),
            'apellido_pa' => $this->request->getPost('apellido_pa'),
            'apellido_ma' => $this->request->getPost('apellido_ma'),
            'telefono_u'  => $this->request->getPost('telefono_u'),
            'correo'      => $this->request->getPost('correo'),
            'passwork'    => md5($this->request->getPost('passwork')),  // mismo hash que usa LoginController
            'tipo_usuario'=> $this->request->getPost('tipo_usuario'),
        ]);
 
        $session->setFlashdata('msg', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
        return redirect()->to(base_url('login'));
    }
}