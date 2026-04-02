<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\EgresadoModel;
use App\Models\EmpresaModel;
use App\Models\CarreraModel;

class RegistroController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // GET /registro  →  muestra el formulario
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        // Pasar la lista de carreras para el select del egresado
        $carreras = (new CarreraModel())->findAll();
        return view('login/registro', ['carreras' => $carreras]);
    }

    // ─────────────────────────────────────────────────────────────
    // POST /registro/guardar  →  valida y guarda
    // ─────────────────────────────────────────────────────────────
    public function guardar()
    {
        $session    = session();
        $tipo       = $this->request->getPost('tipo_usuario');

        // ── Reglas base (comunes a los dos tipos) ────────────────
        $rules = [
            'nombre_u'         => 'required|min_length[2]|max_length[45]',
            'apellido_pa'      => 'required|min_length[2]|max_length[45]',
            'apellido_ma'      => 'required|min_length[2]|max_length[45]',
            'telefono_u'       => 'permit_empty|max_length[25]',
            'correo'           => 'required|valid_email|max_length[255]|is_unique[usuario.correo]',
            'passwork'         => 'required|min_length[6]',
            'passwork_confirm' => 'required|matches[passwork]',
            'tipo_usuario'     => 'required|in_list[Egresado,Empresa]',
        ];

        $messages = [
            'correo'           => ['is_unique'   => 'Ese correo ya está registrado.'],
            'passwork'         => ['min_length'   => 'La contraseña debe tener al menos 6 caracteres.'],
            'passwork_confirm' => ['matches'      => 'Las contraseñas no coinciden.'],
            'tipo_usuario'     => ['in_list'      => 'Selecciona un tipo de usuario válido.'],
        ];

        // ── Reglas adicionales según el tipo ─────────────────────
        if ($tipo === 'Egresado') {
            $rules['universidad']        = 'required|max_length[250]';
            $rules['anio_egreso']        = 'required|integer|greater_than[1969]|less_than_equal_to[' . date('Y') . ']';
            $rules['carrera_id_carrera'] = 'required|integer';
        }

        if ($tipo === 'Empresa') {
            $rules['nombre_e']          = 'required|max_length[150]';
            $rules['descripcion']       = 'required';
            $rules['sitio_web']         = 'permit_empty|valid_url|max_length[250]';
            $rules['telefono_empresa']  = 'permit_empty|max_length[25]';
        }

        if (!$this->validate($rules, $messages)) {
            $session->setFlashdata(
                'error',
                implode('<br>', $this->validator->getErrors())
            );
            return redirect()->back()->withInput();
        }

        // ── 1. Insertar en tabla usuario ─────────────────────────
        $userModel = new UserModel();
        $userModel->insert([
            'nombre_u'    => $this->request->getPost('nombre_u'),
            'apellido_pa' => $this->request->getPost('apellido_pa'),
            'apellido_ma' => $this->request->getPost('apellido_ma'),
            'telefono_u'  => $this->request->getPost('telefono_u') ?? '',
            'correo'      => $this->request->getPost('correo'),
            'passwork'    => md5($this->request->getPost('passwork')),
            'tipo_usuario'=> $tipo,
        ]);

        $nuevoIdUsuario = $userModel->getInsertID();

        // ── 2a. Si es Egresado → insertar en tabla egresado ──────
        if ($tipo === 'Egresado') {
            (new EgresadoModel())->insert([
                'universidad'        => $this->request->getPost('universidad'),
                'anio_egreso'        => $this->request->getPost('anio_egreso'),
                'cv'                 => null,
                'foto_perfil'        => null,
                'usuario_id_usuario' => $nuevoIdUsuario,
                'carrera_id_carrera' => $this->request->getPost('carrera_id_carrera'),
            ]);
        }

        // ── 2b. Si es Empresa → insertar en tabla empresa ────────
        if ($tipo === 'Empresa') {
            (new EmpresaModel())->insert([
                'nombre_e'           => $this->request->getPost('nombre_e'),
                'descripcion'        => $this->request->getPost('descripcion'),
                'sitio_web'          => $this->request->getPost('sitio_web') ?? '',
                'telefono'           => $this->request->getPost('telefono_empresa') ?? '',
                'usuario_id_usuario2'=> $nuevoIdUsuario,
            ]);
        }

        $session->setFlashdata('msg', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
        return redirect()->to(base_url('login'));
    }
}