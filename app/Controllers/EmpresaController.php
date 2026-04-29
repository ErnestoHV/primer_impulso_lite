<?php
 
namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\EmpresaModel;
use App\Models\OfertaModel;
use App\Models\BeneficioModel;
use App\Models\RequisitoModel;
 
class EmpresaController extends Controller
{

    /**
     * Verifica que la sesión activa sea de tipo Empresa y que tenga
     * un registro en la tabla empresa. Si no, redirige al login.
     * Retorna el array de empresa o null (el método llamador debe redirigir).
     */
    private function getEmpresaActual(): ?array
    {
        if (!session()->get('isLoggedIn') || session()->get('tipo_usuario') !== 'Empresa') {
            return null;
        }

        $empresa = (new EmpresaModel())
                        ->where('usuario_id_usuario2', session()->get('id_usuario'))
                        ->first();

        return $empresa ?: null;
    }

    // ─────────────────────────────────────────────────────────────
    // GET /empresa/empresaInicio
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        return view('empresa/empresaInicio');
    }
 
    // ─────────────────────────────────────────────────────────────
    // GET /empresa/aterrizaje
    // ─────────────────────────────────────────────────────────────
    // public function aterrizaje()
    // {
    //     if (!session()->get('isLoggedIn')) {
    //         return redirect()->to(base_url('login'));
    //     }
 
    //     $idUsuario = session()->get('id_usuario');
 
    //     $empresa = (new EmpresaModel())
    //                     ->where('usuario_id_usuario2', $idUsuario)
    //                     ->first();
 
    //     $ofertas = (new OfertaModel())
    //                     ->where('empresa_id_empresa', $empresa['id_empresa'])
    //                     ->findAll();

    //     return view('empresa/aterrizaje', [
    //         'empresa' => $empresa,
    //         'ofertas' => $ofertas,
    //     ]);
    // }

    public function aterrizaje()
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $ofertas = (new OfertaModel())
                        ->where('empresa_id_empresa', $empresa['id_empresa'])
                        ->findAll();

        return view('empresa/aterrizaje', [
            'empresa' => $empresa,
            'ofertas' => $ofertas,
        ]);
    }

 
    // ─────────────────────────────────────────────────────────────
    // GET /empresa/perfil
    // ─────────────────────────────────────────────────────────────
    public function perfil()
    {
        $idUsuario = session()->get('id_usuario');
        $usuario   = (new UserModel())->find($idUsuario);
        $empresa   = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        return view('empresa/perfil', [
            'usuario' => $usuario,
            'empresa' => $empresa,
        ]);
    }
 
    // ─────────────────────────────────────────────────────────────
    // POST /empresa/perfil/actualizar
    // ─────────────────────────────────────────────────────────────
    public function actualizarPerfil()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
 
        $session   = session();
        $idUsuario = $session->get('id_usuario');
        $accion    = $this->request->getPost('accion');
 
        // ── BORRAR CUENTA ─────────────────────────────────────────
        if ($accion === 'borrar') {
            $empresa = (new EmpresaModel())
                            ->where('usuario_id_usuario2', $idUsuario)
                            ->first();
 
            // Eliminar foto si existe
            if (!empty($empresa['foto_perfil'])) {
                $ruta = FCPATH . 'uploads/fotos/' . $empresa['foto_perfil'];
                if (file_exists($ruta)) unlink($ruta);
            }
 
            (new UserModel())->delete($idUsuario);
            $session->destroy();
            return redirect()->to(base_url('login'));
        }
 
        // ── DATOS ACTUALES EN BD ──────────────────────────────────
        $usuarioActual = (new UserModel())->find($idUsuario);
        $empresaModel  = new EmpresaModel();
        $empresaActual = $empresaModel
                            ->where('usuario_id_usuario2', $idUsuario)
                            ->first();
 
        // ── ACTUALIZACIÓN PARCIAL: tabla usuario ──────────────────
        $apellidos   = explode(' ', trim($this->request->getPost('apellidos')), 2);
        $apellido_pa = $apellidos[0] ?? '';
        $apellido_ma = $apellidos[1] ?? '';
 
        $camposUsuario = [];
 
        if ($this->request->getPost('nombre_u') !== $usuarioActual['nombre_u'])
            $camposUsuario['nombre_u']    = $this->request->getPost('nombre_u');
 
        if ($apellido_pa !== $usuarioActual['apellido_pa'])
            $camposUsuario['apellido_pa'] = $apellido_pa;
 
        if ($apellido_ma !== $usuarioActual['apellido_ma'])
            $camposUsuario['apellido_ma'] = $apellido_ma;
 
        if ($this->request->getPost('telefono_u') !== $usuarioActual['telefono_u'])
            $camposUsuario['telefono_u']  = $this->request->getPost('telefono_u');
 
        if ($this->request->getPost('correo') !== $usuarioActual['correo'])
            $camposUsuario['correo']      = $this->request->getPost('correo');
 
        if (!empty($camposUsuario)) {
            (new UserModel())->update($idUsuario, $camposUsuario);
            if (isset($camposUsuario['nombre_u'])) {
                $session->set('nombre_u', $camposUsuario['nombre_u']);
            }
        }
 
        // ── ACTUALIZACIÓN PARCIAL: tabla empresa ──────────────────
        $camposEmpresa = [];
 
        if ($this->request->getPost('nombre_e') !== $empresaActual['nombre_e'])
            $camposEmpresa['nombre_e']    = $this->request->getPost('nombre_e');
 
        if ($this->request->getPost('descripcion') !== $empresaActual['descripcion'])
            $camposEmpresa['descripcion'] = $this->request->getPost('descripcion');
 
        if ($this->request->getPost('sitio_web') !== $empresaActual['sitio_web'])
            $camposEmpresa['sitio_web']   = $this->request->getPost('sitio_web');
 
        if ($this->request->getPost('telefono_empresa') !== $empresaActual['telefono'])
            $camposEmpresa['telefono']    = $this->request->getPost('telefono_empresa');
 
        // ── FOTO DE PERFIL ────────────────────────────────────────
        // Las fotos de empresa también van a public/uploads/fotos/
        $foto = $this->request->getFile('foto_perfil');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
 
            // Eliminar foto anterior
            if (!empty($empresaActual['foto_perfil'])) {
                $rutaAnterior = FCPATH . 'uploads/fotos/' . $empresaActual['foto_perfil'];
                if (file_exists($rutaAnterior)) unlink($rutaAnterior);
            }
 
            $nuevoNombre = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/fotos/', $nuevoNombre);
            $camposEmpresa['foto_perfil'] = $nuevoNombre;
        }
 
        // Ejecutar UPDATE de empresa solo si hay cambios
        if (!empty($camposEmpresa)) {
            $empresaModel->update($empresaActual['id_empresa'], $camposEmpresa);
        }
 
        // Sin cambios en ninguna tabla
        if (empty($camposUsuario) && empty($camposEmpresa)) {
            $session->setFlashdata('error', 'No se detectaron cambios.');
            return redirect()->back();
        }
 
        $session->setFlashdata('success', 'Perfil actualizado correctamente.');
        return redirect()->to(base_url('empresa/perfil'));
    }

    // ─────────────────────────────────────────────────────────────
    // MÓDULO DE OFERTAS
    // ─────────────────────────────────────────────────────────────

    public function crearOferta()
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        // $idUsuario = session()->get('id_usuario');
        // $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();

        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        return view('empresa/crear_oferta', [
            'empresa' => $empresa
        ]);
    }

    public function guardarOferta()
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        // $idUsuario = session()->get('id_usuario');
        // $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        // Validaciones pueden ir aquí
        $datosOf = [
            'titulo'             => $this->request->getPost('titulo'),
            'descripcion'        => $this->request->getPost('descripcion'),
            'salario'            => $this->request->getPost('salario'),
            'ubicacion'          => $this->request->getPost('ubicacion'),
            'fecha_publicacion'  => date('Y-m-d H:i:s'),
            'estado_oferta'      => $this->request->getPost('estado_oferta'),
            'jornada'            => $this->request->getPost('jornada'),
            'modalidad'          => $this->request->getPost('modalidad'),
            'empresa_id_empresa' => $empresa['id_empresa']
        ];

        $ofertaModel = new OfertaModel();
        $ofertaModel->insert($datosOf);
        $idOferta = $ofertaModel->getInsertID();

        // ── Guardar Requisitos (se procesan por saltos de línea) ──
        $requisitosRaw = $this->request->getPost('requisitos');
        if (!empty($requisitosRaw)) {
            $modeloReq = new RequisitoModel();
            $lineasReq = explode("\n", $requisitosRaw);
            foreach ($lineasReq as $linea) {
                $linea = trim($linea);
                if ($linea !== '') {
                    $modeloReq->insert([
                        'descripcion_r' => $linea,
                        'oferta_id_oferta2' => $idOferta
                    ]);
                }
            }
        }

        // ── Guardar Beneficios (se procesan por saltos de línea) ──
        $beneficiosRaw = $this->request->getPost('beneficios');
        if (!empty($beneficiosRaw)) {
            $modeloBen = new BeneficioModel();
            $lineasBen = explode("\n", $beneficiosRaw);
            foreach ($lineasBen as $linea) {
                $linea = trim($linea);
                if ($linea !== '') {
                    $modeloBen->insert([
                        'descripcion_b' => $linea,
                        'oferta_id_oferta1' => $idOferta
                    ]);
                }
            }
        }

        session()->setFlashdata('success', 'Oferta creada correctamente.');
        return redirect()->to(base_url('empresa/aterrizaje'));
    }

    public function editarOferta($idOferta)
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        // $idUsuario = session()->get('id_usuario');
        // $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }
        
        $ofertaModel = new OfertaModel();
        $oferta = $ofertaModel->find($idOferta);

        // Validar que la oferta exista y que pertenezca a la empresa logueada
        if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
            session()->setFlashdata('error', 'Oferta no encontrada o acceso denegado.');
            return redirect()->to(base_url('empresa/aterrizaje'));
        }

        // ── Cargar Beneficios y Requisitos asociados ──
        $requisitos = (new RequisitoModel())->where('oferta_id_oferta2', $idOferta)->findAll();
        $beneficios = (new BeneficioModel())->where('oferta_id_oferta1', $idOferta)->findAll();

        return view('empresa/editar_oferta', [
            'empresa'    => $empresa,
            'oferta'     => $oferta,
            'requisitos' => $requisitos,
            'beneficios' => $beneficios
        ]);
    }

    public function actualizarOferta($idOferta)
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        // $idUsuario = session()->get('id_usuario');
        // $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();

        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $ofertaModel = new OfertaModel();
        $oferta = $ofertaModel->find($idOferta);

        if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
            session()->setFlashdata('error', 'Acceso denegado.');
            return redirect()->to(base_url('empresa/aterrizaje'));
        }

        $datosOf = [
            'titulo'        => $this->request->getPost('titulo'),
            'descripcion'   => $this->request->getPost('descripcion'),
            'salario'       => $this->request->getPost('salario'),
            'ubicacion'     => $this->request->getPost('ubicacion'),
            'estado_oferta' => $this->request->getPost('estado_oferta'),
            'jornada'       => $this->request->getPost('jornada'),
            'modalidad'     => $this->request->getPost('modalidad'),
        ];

        $ofertaModel->update($idOferta, $datosOf);
 
        // ── Actualizar Requisitos (Borrar viejos, insertar nuevos) ──
        $modeloReq = new RequisitoModel();
        $modeloReq->where('oferta_id_oferta2', $idOferta)->delete();
        $requisitosRaw = $this->request->getPost('requisitos');
        if (!empty($requisitosRaw)) {
            $lineas = explode("\n", $requisitosRaw);
            foreach ($lineas as $l) {
                $l = trim($l);
                if ($l !== '') $modeloReq->insert(['descripcion_r' => $l, 'oferta_id_oferta2' => $idOferta]);
            }
        }

        // ── Actualizar Beneficios (Borrar viejos, insertar nuevos) ──
        $modeloBen = new BeneficioModel();
        $modeloBen->where('oferta_id_oferta1', $idOferta)->delete();
        $beneficiosRaw = $this->request->getPost('beneficios');
        if (!empty($beneficiosRaw)) {
            $lineas = explode("\n", $beneficiosRaw);
            foreach ($lineas as $l) {
                $l = trim($l);
                if ($l !== '') $modeloBen->insert(['descripcion_b' => $l, 'oferta_id_oferta1' => $idOferta]);
            }
        }

        session()->setFlashdata('success', 'Oferta actualizada correctamente.');
        return redirect()->to(base_url('empresa/aterrizaje'));
    }

    public function eliminarOferta($idOferta)
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        // $idUsuario = session()->get('id_usuario');
        // $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();

        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $ofertaModel = new OfertaModel();
        $oferta = $ofertaModel->find($idOferta);

        if ($oferta && $oferta['empresa_id_empresa'] == $empresa['id_empresa']) {
            $ofertaModel->delete($idOferta);
            session()->setFlashdata('success', 'Oferta eliminada.');
        } else {
            session()->setFlashdata('error', 'No se pudo eliminar la oferta.');
        }

        return redirect()->to(base_url('empresa/aterrizaje'));
    }

    // public function verOferta($idOferta)
    // {
    //     if (!session()->get('isLoggedIn')) {
    //         return redirect()->to(base_url('login'));
    //     }

    //     $idUsuario = session()->get('id_usuario');
    //     $empresa = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();

    //     $ofertaModel = new OfertaModel();
    //     $oferta = $ofertaModel->find($idOferta);

    //     if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
    //         session()->setFlashdata('error', 'Oferta no encontrada.');
    //         return redirect()->to(base_url('empresa/aterrizaje'));
    //     }

    //     // Recuperar las postulaciones a esta oferta con los datos del egresado
    //     $db = \Config\Database::connect();
    //     $builder = $db->table('postulaciones');
    //     $builder->select('postulaciones.*, egresado.cv, usuario.nombre_u, usuario.apellido_pa, usuario.apellido_ma, usuario.telefono_u, usuario.correo, carrera.nombre as carrera_nombre');
    //     $builder->join('egresado', 'egresado.id_egresado = postulaciones.egresado_id_egresado');
    //     $builder->join('usuario', 'usuario.id_usuario = egresado.usuario_id_usuario');
    //     $builder->join('carrera', 'carrera.id_carrera = egresado.carrera_id_carrera');
    //     $builder->where('postulaciones.oferta_id_oferta', $idOferta);
    //     $postulaciones = $builder->get()->getResultArray();

    //     return view('empresa/ver_oferta', [
    //         'empresa'       => $empresa,
    //         'oferta'        => $oferta,
    //         'postulaciones' => $postulaciones
    //     ]);
    // }

    public function verOferta($idOferta)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $ofertaModel = new OfertaModel();
        $oferta      = $ofertaModel->find($idOferta);

        if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
            session()->setFlashdata('error', 'Oferta no encontrada.');
            return redirect()->to(base_url('empresa/aterrizaje'));
        }

        $db = \Config\Database::connect();
        $builder = $db->table('postulaciones');
        $builder->select('postulaciones.*, egresado.cv, usuario.nombre_u, usuario.apellido_pa,
                        usuario.apellido_ma, usuario.telefono_u, usuario.correo,
                        carrera.nombre as carrera_nombre');
        $builder->join('egresado', 'egresado.id_egresado = postulaciones.egresado_id_egresado');
        $builder->join('usuario',  'usuario.id_usuario   = egresado.usuario_id_usuario');
        $builder->join('carrera',  'carrera.id_carrera   = egresado.carrera_id_carrera');
        $builder->where('postulaciones.oferta_id_oferta', $idOferta);
        $postulaciones = $builder->get()->getResultArray();

        // ── Cargar Beneficios y Requisitos asociados ──
        $requisitos = (new RequisitoModel())->where('oferta_id_oferta2', $idOferta)->findAll();
        $beneficios = (new BeneficioModel())->where('oferta_id_oferta1', $idOferta)->findAll();

        return view('empresa/ver_oferta', [
            'empresa'       => $empresa,
            'oferta'        => $oferta,
            'postulaciones' => $postulaciones,
            'requisitos'    => $requisitos,
            'beneficios'    => $beneficios
        ]);
    }
}