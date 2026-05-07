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

    // Recibir filtros desde GET
        $filtros = [
            'busqueda'      => $this->request->getGet('busqueda'),
            'estado_oferta' => $this->request->getGet('estado_oferta'),
            'jornada'       => $this->request->getGet('jornada'),
            'modalidad'     => $this->request->getGet('modalidad'),
            'ubicacion'     => $this->request->getGet('ubicacion'),
            'salario_min'   => $this->request->getGet('salario_min'),
            'salario_max'   => $this->request->getGet('salario_max'),
        ];

        // Limpiar filtros vacíos
        $filtros = array_filter($filtros, fn($v) => $v !== null && $v !== '');

        // Construir consulta
        $ofertaModel = new OfertaModel();
        $builder = $ofertaModel->where('empresa_id_empresa', $empresa['id_empresa']);

        // Aplicar filtros
        if (!empty($filtros['busqueda'])) {
            $builder->groupStart()
                    ->like('titulo', $filtros['busqueda'])
                    ->orLike('descripcion', $filtros['busqueda'])
                    ->orLike('requisitos', $filtros['busqueda'])
                    ->orLike('beneficios', $filtros['busqueda'])
                    ->groupEnd();
        }

        if (!empty($filtros['estado_oferta'])) {
            $builder->where('estado_oferta', $filtros['estado_oferta']);
        }

        if (!empty($filtros['jornada'])) {
            $builder->where('jornada', $filtros['jornada']);
        }

        if (!empty($filtros['modalidad'])) {
            $builder->where('modalidad', $filtros['modalidad']);
        }

        if (!empty($filtros['ubicacion'])) {
            $builder->like('ubicacion', $filtros['ubicacion']);
        }

        if (!empty($filtros['salario_min']) && is_numeric($filtros['salario_min'])) {
            $builder->where('salario >=', (float)$filtros['salario_min']);
        }

        if (!empty($filtros['salario_max']) && is_numeric($filtros['salario_max'])) {
            $builder->where('salario <=', (float)$filtros['salario_max']);
        }

        // Ordenar
        $builder->orderBy('fecha_publicacion', 'DESC');

        $ofertas = $builder->findAll();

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
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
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
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $idUsuario = session()->get('id_usuario');
        $empresa   = (new EmpresaModel())->where('usuario_id_usuario2', $idUsuario)->first();

        $datosOf = [
            'titulo'             => $this->request->getPost('titulo'),
            'descripcion'        => $this->request->getPost('descripcion'),
            'salario'            => $this->request->getPost('salario'),
            'ubicacion'          => $this->request->getPost('ubicacion'),
            'estado_oferta'      => $this->request->getPost('estado_oferta'), // ✅ agregado
            'jornada'            => $this->request->getPost('jornada'),        // ✅ agregado
            'modalidad'          => $this->request->getPost('modalidad'),      // ✅ agregado
            'requisitos'         => $this->request->getPost('requisitos'),     // ✅ agregado
            'beneficios'         => $this->request->getPost('beneficios'),     // ✅ agregado
            'fecha_publicacion'  => date('Y-m-d H:i:s'),
            'empresa_id_empresa' => $empresa['id_empresa']
        ];

        (new OfertaModel())->insert($datosOf);

        session()->setFlashdata('success', 'Oferta creada correctamente.');
        return redirect()->to(base_url('empresa/aterrizaje'));
    }

    public function editarOferta($id)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $oferta = (new OfertaModel())
            ->where('id_oferta', $id)
            ->first();

        if (!$oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('empresa/editar_oferta', [
            'oferta' => $oferta,
        ]);
    }

    public function actualizarOferta($idOferta)
    {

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
            'estado_oferta' => $this->request->getPost('estado_oferta'), // ✅ agregado
            'jornada'       => $this->request->getPost('jornada'),        // ✅ agregado
            'modalidad'     => $this->request->getPost('modalidad'),      // ✅ agregado
            'requisitos'    => $this->request->getPost('requisitos'),     // ✅ agregado
            'beneficios'    => $this->request->getPost('beneficios'),     // ✅ agregado
        ];

        $ofertaModel->update($idOferta, $datosOf);
 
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


    public function verOferta($id)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como empresa.');
            return redirect()->to(base_url('login'));
        }

        $oferta = (new OfertaModel())->find($id);

        if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
            session()->setFlashdata('error', 'Oferta no encontrada.');
            return redirect()->to(base_url('empresa/aterrizaje'));
        }

        $requisitos = !empty(trim($oferta['requisitos'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['requisitos']),
                fn($linea) => trim($linea) !== ''
            ))
            : [];

        $beneficios = !empty(trim($oferta['beneficios'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['beneficios']),
                fn($linea) => trim($linea) !== ''
            ))
            : [];

        $postulaciones = (new \App\Models\PostulacionModel())
            ->select('postulaciones.*,
                    usuario.nombre_u,
                    usuario.apellido_pa,
                    usuario.apellido_ma,
                    usuario.correo,
                    usuario.telefono_u,
                    egresado.cv,
                    egresado.anio_egreso,
                    egresado.universidad,
                    carrera.nombre AS carrera_nombre')
            ->join('egresado',  'egresado.id_egresado = postulaciones.egresado_id_egresado')
            ->join('usuario',   'usuario.id_usuario   = egresado.usuario_id_usuario')
            ->join('carrera',   'carrera.id_carrera   = egresado.carrera_id_carrera')
            ->where('postulaciones.oferta_id_oferta', $id)
            ->where('postulaciones.estado !=', 'Cancelado')
            ->orderBy('postulaciones.fecha_postulacion', 'DESC')
            ->findAll();

        return view('empresa/ver_oferta', [
            'empresa'       => $empresa,
            'oferta'        => $oferta,
            'requisitos'    => $requisitos,
            'beneficios'    => $beneficios,
            'postulaciones' => $postulaciones,
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // POST /empresa/postulacion/estado/:id
    // Cambia el estado de una postulación y guarda retroalimentación opcional.
    // Estados válidos desde empresa: En revision | Aceptado | Rechazado
    // ─────────────────────────────────────────────────────────────
    public function actualizarEstadoPostulacion(int $idPostulacion)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        $estadosValidos = ['En revision', 'Aceptado', 'Rechazado'];
        $nuevoEstado    = $this->request->getPost('estado');

        if (!in_array($nuevoEstado, $estadosValidos)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'Estado no válido']);
        }

        // Verificar que la postulación pertenece a una oferta de esta empresa
        $postulacion = \Config\Database::connect()
            ->table('postulaciones p')
            ->select('p.id_postulaciones, p.estado')
            ->join('oferta o', 'o.id_oferta = p.oferta_id_oferta')
            ->where('p.id_postulaciones', $idPostulacion)
            ->where('o.empresa_id_empresa', $empresa['id_empresa'])
            ->where('p.estado !=', 'Cancelado')
            ->get()
            ->getRowArray();

        if (!$postulacion) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Postulación no encontrada']);
        }

        // Estados terminales: no se permite ningún cambio posterior
        if (in_array($postulacion['estado'], ['Aceptado', 'Rechazado'])) {
            return $this->response
                ->setStatusCode(409)
                ->setJSON(['error' => 'Esta postulación ya tiene una decisión final y no puede modificarse.']);
        }

        $campos = ['estado' => $nuevoEstado];

        $retro = trim($this->request->getPost('retroalimentacion') ?? '');
        if ($retro !== '') {
            $campos['retroalimentacion'] = $retro;
        }

        (new \App\Models\PostulacionModel())->update($idPostulacion, $campos);

        return $this->response->setJSON(['success' => true, 'estado' => $nuevoEstado]);
    }

    // ─────────────────────────────────────────────────────────────
    // POST /empresa/oferta/cerrar/:id
    // Cambia estado_oferta a 'Cerrada' sin pasar por el formulario de edición.
    // ─────────────────────────────────────────────────────────────
    public function cerrarConvocatoria(int $idOferta)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        $ofertaModel = new OfertaModel();
        $oferta      = $ofertaModel->find($idOferta);

        if (!$oferta || $oferta['empresa_id_empresa'] != $empresa['id_empresa']) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Oferta no encontrada']);
        }

        if ($oferta['estado_oferta'] === 'Cerrada') {
            return $this->response->setJSON(['success' => true, 'ya_cerrada' => true]);
        }

        $ofertaModel->update($idOferta, ['estado_oferta' => 'Cerrada']);

        return $this->response->setJSON(['success' => true, 'ya_cerrada' => false]);
    }

    // ─────────────────────────────────────────────────────────────
    // GET /empresa/cv/:nombreArchivo
    // Sirve el CV de un postulante desde writable/uploads/cvs/
    // Solo accesible para empresas autenticadas.
    // ─────────────────────────────────────────────────────────────
    public function servirCV(string $nombreArchivo)
    {
        $empresa = $this->getEmpresaActual();

        if (!$empresa) {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Acceso denegado.');
        }

        // Sanitizar para evitar directory traversal
        $nombreArchivo = basename($nombreArchivo);

        // ── Verificar que exista una postulación ACTIVA (no cancelada)
        //    entre el egresado dueño de este CV y alguna oferta de esta empresa.
        //    Impide que la empresa acceda al CV de un egresado que retiró
        //    su postulación, incluso si tiene guardada la URL directa.
        $postulacionActiva = \Config\Database::connect()
            ->table('postulaciones p')
            ->select('p.id_postulaciones')
            ->join('egresado eg', 'eg.id_egresado = p.egresado_id_egresado')
            ->join('oferta o',    'o.id_oferta    = p.oferta_id_oferta')
            ->where('eg.cv', $nombreArchivo)
            ->where('o.empresa_id_empresa', $empresa['id_empresa'])
            ->whereNotIn('p.estado', ['Cancelado', 'Rechazado'])
            ->get()
            ->getRowArray();

        if (!$postulacionActiva) {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Acceso denegado.');
        }

        $ruta = WRITEPATH . 'uploads/cvs/' . $nombreArchivo;

        if (!file_exists($ruta)) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Archivo no encontrado.');
        }

        $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        $tipos = [
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $contentType = $tipos[$ext] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Disposition', 'inline; filename="' . $nombreArchivo . '"')
            ->setContentType($contentType)
            ->setBody(file_get_contents($ruta));
    }
}