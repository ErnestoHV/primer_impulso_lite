<?php 
namespace App\Controllers;

use CodeIgniter\Controller;

use App\Models\EgresadoModel;
use App\Models\OfertaModel;

class EgresadoController extends Controller
{

    private function getEgresadoActual(): ?array
    {
        if (!session()->get('isLoggedIn') || session()->get('tipo_usuario') !== 'Egresado') {
            return null;
        }

        $egresado = (new \App\Models\EgresadoModel())
                        ->where('usuario_id_usuario', session()->get('id_usuario'))
                        ->first();

        return $egresado ?: null;
    }

    public function index()
    {
        return view ('egresado/egresadoInicio');
    }


    public function aterrizaje()
    {
            $model = new OfertaModel();

             $filtros = [
            'busqueda'      => $this->request->getGet('busqueda'),
            'salario_min'   => $this->request->getGet('salario_min'),
            'salario_max'   => $this->request->getGet('salario_max'),
            'ubicacion'     => $this->request->getGet('ubicacion'),
            'jornada'       => $this->request->getGet('jornada'),
            'modalidad'     => $this->request->getGet('modalidad'),
            'estado_oferta' => $this->request->getGet('estado_oferta'),
            ];
        
        // Limpiar filtros vacíos
        $filtros = array_filter($filtros, function($value) {
            return $value !== null && $value !== '';
        });
        
        // Paginación (offset para carga infinita)
        $page = (int)$this->request->getGet('page');
        $offset = $page > 0 ? ($page - 1) * 10 : 0;
        
        // Realizar búsqueda
        $resultado = $model->buscarConFiltros($filtros, 10, $offset);
        
        // Si es solicitud AJAX, devolver JSON
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ofertas' => $resultado['ofertas'],
                'hay_mas' => $resultado['hay_mas']
            ]);
        }
        
        $egresadoModel = new \App\Models\EgresadoModel();
        $egresado = $egresadoModel->where('usuario_id_usuario', session()->get('id_usuario'))->first();
      
        $data = [
            'ofertas'       => $resultado['ofertas'],
            'hay_mas'       => $resultado['hay_mas'],
            'filtros'       => $filtros,
            'egresado'      => $egresado,
            'jornadas'      => ['Tiempo Completo', 'Medio Tiempo', 'Por Proyecto'],
            'modalidades'   => ['Presencial', 'Remoto', 'Híbrido'],
            'ubicaciones'   => $model->getOpcionesFiltro('ubicacion')
        ];
        
        return view('egresado/aterrizaje', $data);
    }
    
    // Método para carga infinita (ya lo tienes)
    public function feed_cargar_mas()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }
        
        $model = new OfertaModel();
        
        $cursorId = $this->request->getPost('cursor_id');
        $cursorFecha = $this->request->getPost('cursor_fecha');
        
        // Construir filtros desde GET (mantener filtros activos)
        $filtros = [
            'busqueda'      => $this->request->getGet('busqueda'),
            'salario_min'   => $this->request->getGet('salario_min'),
            'salario_max'   => $this->request->getGet('salario_max'),
            'ubicacion'     => $this->request->getGet('ubicacion'),
            'jornada'       => $this->request->getGet('jornada'),
            'modalidad'     => $this->request->getGet('modalidad'),
        ];
        
        $filtros = array_filter($filtros);
        
        $builder = $this->db->table('oferta');
        $builder->select('oferta.*, empresa.nombre_e, empresa.foto_perfil');
        $builder->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa', 'left');
        
        if (!empty($filtros['busqueda'])) {
            $builder->groupStart()
                    ->like('oferta.titulo', $filtros['busqueda'])
                    ->orLike('oferta.descripcion', $filtros['busqueda'])
                    ->orLike('oferta.requisitos', $filtros['busqueda'])
                    ->orLike('oferta.beneficios', $filtros['busqueda'])
                    ->orLike('empresa.nombre_e', $filtros['busqueda'])
                    ->groupEnd();
        }
        
        if (!empty($filtros['salario_min'])) {
            $builder->where('oferta.salario >=', $filtros['salario_min']);
        }
        
        if (!empty($filtros['salario_max'])) {
            $builder->where('oferta.salario <=', $filtros['salario_max']);
        }
        
        if (!empty($filtros['ubicacion'])) {
            $builder->like('oferta.ubicacion', $filtros['ubicacion']);
        }
        
        if (!empty($filtros['jornada'])) {
            $builder->where('oferta.jornada', $filtros['jornada']);
        }
        
        if (!empty($filtros['modalidad'])) {
            $builder->where('oferta.modalidad', $filtros['modalidad']);
        }
        
        $builder->where('oferta.estado_oferta', 'activa');
        
        // Cursor-based pagination
        if ($cursorFecha && $cursorId) {
            $builder->groupStart()
                    ->where('oferta.fecha_publicacion <', $cursorFecha)
                    ->orGroupStart()
                        ->where('oferta.fecha_publicacion', $cursorFecha)
                        ->where('oferta.id_oferta <', $cursorId)
                    ->groupEnd()
                    ->groupEnd();
        }
        
        $builder->orderBy('oferta.fecha_publicacion', 'DESC')
                ->orderBy('oferta.id_oferta', 'DESC')
                ->limit(10);
        
        $ofertas = $builder->get()->getResultArray();
        
        // Verificar si hay más
        $hayMas = count($ofertas) >= 10;
        
        return $this->response->setJSON([
            'ofertas' => $ofertas,
            'hay_mas' => $hayMas
        
        ]);
    }

    public function cargarMasOfertas()
    {
        if (!$this->getEgresadoActual()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        $cursorFecha = $this->request->getPost('cursor_fecha');
        $cursorId    = (int) $this->request->getPost('cursor_id');

        $resultado = (new \App\Models\OfertaModel())->getFeedOfertas(5, $cursorFecha, $cursorId);

        return $this->response->setJSON([
            'ofertas' => $resultado['ofertas'],
            'hay_mas' => $resultado['hay_mas'],
        ]);
    }
    
    public function detalle($id)
    {
        $egresado = $this->getEgresadoActual();

        $oferta = (new OfertaModel())
            ->select('oferta.*, empresa.nombre_e, empresa.foto_perfil')
            ->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa')
            ->where('id_oferta', $id)
            ->first();

        if (!$oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $requisitos = !empty(trim($oferta['requisitos'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['requisitos']),
                fn($l) => trim($l) !== ''
            ))
            : [];

        $beneficios = !empty(trim($oferta['beneficios'] ?? ''))
            ? array_values(array_filter(
                explode("\n", $oferta['beneficios']),
                fn($l) => trim($l) !== ''
            ))
            : [];

        return view('egresado/detalle_oferta', [
            'egresado'   => $egresado,
            'oferta'     => $oferta,
            'requisitos' => $requisitos,
            'beneficios' => $beneficios,
        ]);
    }

    public function postulacion($id)
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        $oferta  = (new \App\Models\OfertaModel())->find($id);
        $usuario = (new \App\Models\UserModel())->find(session()->get('id_usuario'));

        return view('egresado/postulacion', [
            'oferta'   => $oferta,
            'egresado' => $egresado,
            'usuario'  => $usuario,
        ]);
    }
    public function guardarPostulacion()
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        $egresadoModel = new \App\Models\EgresadoModel();
        $ofertaId = $this->request->getPost('oferta_id_oferta');

        $postulacionModel  = new \App\Models\PostulacionModel();
        $postulacionPrevia = $postulacionModel
            ->where('egresado_id_egresado', $egresado['id_egresado'])
            ->where('oferta_id_oferta', $ofertaId)
            ->first();

        if ($postulacionPrevia) {
            // Única excepción: si fue cancelada por el propio egresado,
            // se permite reactivarla actualizando el registro existente.
            if ($postulacionPrevia['estado'] === 'Cancelado') {
                $postulacionModel->update($postulacionPrevia['id_postulaciones'], [
                    'fecha_postulacion' => date('Y-m-d'),
                    'estado'            => 'Enviado',
                ]);
                session()->setFlashdata('success', 'Postulación reenviada correctamente.');
                return redirect()->to(base_url('egresado/postulaciones'));
            }
            session()->setFlashdata('error', 'Ya has aplicado a esta oferta.');
            return redirect()->back();
        }

        // ── Procesar CV nuevo si el egresado subió uno en el formulario ──
        $cvNuevo = $this->request->getFile('cv_nuevo');
        if ($cvNuevo && $cvNuevo->isValid() && !$cvNuevo->hasMoved()) {

            $ext = strtolower($cvNuevo->getClientExtension());
            if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
                session()->setFlashdata('error', 'El CV debe ser PDF, DOC o DOCX.');
                return redirect()->back();
            }

            // Eliminar CV anterior del servidor si existía
            if (!empty($egresado['cv'])) {
                $rutaAnterior = WRITEPATH . 'uploads/cvs/' . $egresado['cv'];
                if (file_exists($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }

            // Crear el directorio si aún no existe
            $dirCV = WRITEPATH . 'uploads/cvs/';
            if (!is_dir($dirCV)) {
                mkdir($dirCV, 0755, true);
            }

            // Guardar el nuevo archivo y actualizar la BD
            $nuevoNombre = $cvNuevo->getRandomName();
            $cvNuevo->move($dirCV, $nuevoNombre);
            $egresadoModel->update($egresado['id_egresado'], ['cv' => $nuevoNombre]);
        }

        $carta = trim($this->request->getPost('carta_presentacion') ?? '');

        (new \App\Models\PostulacionModel())->insert([
            'fecha_postulacion'    => date('Y-m-d'),
            'estado'               => 'Enviado',
            'carta_presentacion'   => $carta !== '' ? $carta : null,
            'egresado_id_egresado' => $egresado['id_egresado'],
            'oferta_id_oferta'     => $ofertaId,
        ]);

        session()->setFlashdata('success', 'Postulación enviada correctamente.');
        return redirect()->to(base_url('egresado/postulaciones'));
    }


        public function postulaciones()
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $postulaciones = $db->table('postulaciones p')
            ->select('p.id_postulaciones, p.fecha_postulacion, p.estado,
                    p.retroalimentacion,
                    o.titulo, o.ubicacion, o.salario, o.jornada, o.modalidad,
                    e.nombre_e')
            ->join('oferta o',   'o.id_oferta   = p.oferta_id_oferta')
            ->join('empresa e',  'e.id_empresa  = o.empresa_id_empresa')
            ->where('p.egresado_id_egresado', $egresado['id_egresado'])
            ->orderBy('p.fecha_postulacion', 'DESC')
            ->get()
            ->getResultArray();

        return view('egresado/postulaciones', [
            'egresado'      => $egresado,
            'postulaciones' => $postulaciones,
        ]);
    }
    

    public function perfil()
    {
        // if (!session()->get('isLoggedIn')) {
        //     return redirect()->to(base_url('login'));
        // }

        $idUsuario = session()->get('id_usuario');

        $usuario  = (new \App\Models\UserModel())->find($idUsuario);
        // $egresado = (new \App\Models\EgresadoModel())
        //                 ->where('usuario_id_usuario', $idUsuario)
        //                 ->first();

        $egresado = $this->getEgresadoActual();
        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }                        

        // Pasar las carreras para el select
        $carreras = (new \App\Models\CarreraModel())->findAll();

        return view('egresado/perfil', [
            'usuario'  => $usuario,
            'egresado' => $egresado,
            'carreras' => $carreras,
        ]);
    }

    public function actualizarPerfil()
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        $session   = session();
        $idUsuario = $session->get('id_usuario');
        $accion    = $this->request->getPost('accion');

        // ── BORRAR CUENTA ────────────────────────────────────────────
        if ($accion === 'borrar') {
            $egresado = (new \App\Models\EgresadoModel())
                            ->where('usuario_id_usuario', $idUsuario)
                            ->first();

            if (!empty($egresado['foto_perfil'])) {
                $rutaFoto = FCPATH . 'uploads/fotos/' . $egresado['foto_perfil'];
                if (file_exists($rutaFoto)) unlink($rutaFoto);
            }
            if (!empty($egresado['cv'])) {
                $rutaCV = WRITEPATH . 'uploads/cvs/' . $egresado['cv'];
                if (file_exists($rutaCV)) unlink($rutaCV);
            }

            (new \App\Models\UserModel())->delete($idUsuario);
            $session->destroy();
            return redirect()->to(base_url('login'));
        }

        // ── DATOS ACTUALES EN BD ─────────────────────────────────────
        $usuarioActual  = (new \App\Models\UserModel())->find($idUsuario);
        $egresadoModel  = new \App\Models\EgresadoModel();
        $egresadoActual = $egresadoModel
                            ->where('usuario_id_usuario', $idUsuario)
                            ->first();

        if ($egresadoActual === null) {
            $egresadoModel->insert([
                'universidad'        => '',
                'anio_egreso'        => date('Y'),
                'cv'                 => null,
                'foto_perfil'        => null,
                'usuario_id_usuario' => $idUsuario,
                'carrera_id_carrera' => 1,
            ]);
            $egresadoActual = $egresadoModel
                                ->where('usuario_id_usuario', $idUsuario)
                                ->first();
        }

        // ── ACTUALIZACIÓN PARCIAL: tabla usuario ─────────────────────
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
            (new \App\Models\UserModel())->update($idUsuario, $camposUsuario);
            if (isset($camposUsuario['nombre_u'])) {
                $session->set('nombre_u', $camposUsuario['nombre_u']);
            }
        }

        // ── ACTUALIZACIÓN PARCIAL: tabla egresado ────────────────────
        // Los campos de texto editables van aquí, JUNTO a los archivos,
        // todos dentro del mismo array $camposEgresado.
        $camposEgresado = [];

        // Año de egreso
        if ($this->request->getPost('anio_egreso') != $egresadoActual['anio_egreso'])
            $camposEgresado['anio_egreso'] = $this->request->getPost('anio_egreso');

        // Carrera — se compara con != (no ===) porque uno viene como string y el otro como int
        if ($this->request->getPost('carrera_id_carrera') != $egresadoActual['carrera_id_carrera'])
            $camposEgresado['carrera_id_carrera'] = $this->request->getPost('carrera_id_carrera');

        // Foto de perfil
        $foto = $this->request->getFile('foto_perfil');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            if (!empty($egresadoActual['foto_perfil'])) {
                $rutaAnterior = FCPATH . 'uploads/fotos/' . $egresadoActual['foto_perfil'];
                if (file_exists($rutaAnterior)) unlink($rutaAnterior);
            }
            $nuevoNombre = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/fotos/', $nuevoNombre);
            $camposEgresado['foto_perfil'] = $nuevoNombre;
        }

        // CV
        $cv = $this->request->getFile('cv');
        if ($cv && $cv->isValid() && !$cv->hasMoved()) {
            $ext = strtolower($cv->getClientExtension());
            if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
                $session->setFlashdata('error', 'El CV debe ser PDF, DOC o DOCX.');
                return redirect()->back();
            }
            if (!empty($egresadoActual['cv'])) {
                $rutaAnterior = WRITEPATH . 'uploads/cvs/' . $egresadoActual['cv'];
                if (file_exists($rutaAnterior)) unlink($rutaAnterior);
            }
            $nuevoNombre = $cv->getRandomName();
            $cv->move(WRITEPATH . 'uploads/cvs/', $nuevoNombre);
            $camposEgresado['cv'] = $nuevoNombre;
        }

        // Ejecutar UPDATE de egresado solo si hay algo que cambiar
        if (!empty($camposEgresado)) {
            $egresadoModel->update($egresadoActual['id_egresado'], $camposEgresado);
        }

        // Si no cambió absolutamente nada en ninguna tabla
        if (empty($camposUsuario) && empty($camposEgresado)) {
            $session->setFlashdata('error', 'No se detectaron cambios.');
            return redirect()->back();
        }

        $session->setFlashdata('success', 'Perfil actualizado correctamente.');
        return redirect()->to(base_url('egresado/perfil'));
    }

// ─────────────────────────────────────────────────────────────────
    public function descargarCV()
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        $idUsuario = session()->get('id_usuario');

        if (empty($egresado['cv'])) {
            session()->setFlashdata('error', 'No tienes un CV cargado.');
            return redirect()->back();
        }

        $ruta = WRITEPATH . 'uploads/cvs/' . $egresado['cv'];

        if (!file_exists($ruta)) {
            session()->setFlashdata('error', 'El archivo no fue encontrado en el servidor.');
            return redirect()->back();
        }

        // Detectar extensión real para el Content-Type correcto
        $ext = pathinfo($egresado['cv'], PATHINFO_EXTENSION);
        $tipos = [
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        $contentType = $tipos[$ext] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Disposition', 'attachment; filename="cv_' . $idUsuario . '.' . $ext . '"')
            ->setContentType($contentType)
            ->setBody(file_get_contents($ruta));
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /egresado/cancelar_postulacion/:id
    // Marca la postulación como "Cancelado". Solo opera sobre registros
    // que pertenecen al egresado logueado y están en estado activo.
    // ─────────────────────────────────────────────────────────────────
    public function cancelarPostulacion(int $idPostulacion)
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            session()->setFlashdata('error', 'Sesión inválida.');
            return redirect()->to(base_url('login'));
        }

        $postulacionModel = new \App\Models\PostulacionModel();
        $postulacion      = $postulacionModel->find($idPostulacion);

        // Verificar que la postulación exista y pertenezca al egresado logueado
        if (!$postulacion || $postulacion['egresado_id_egresado'] != $egresado['id_egresado']) {
            session()->setFlashdata('error', 'Postulación no encontrada.');
            return redirect()->to(base_url('egresado/postulaciones'));
        }

        // No se puede cancelar si ya fue decidida o ya estaba cancelada
        if (in_array($postulacion['estado'], ['Aceptado', 'Rechazado', 'Cancelado'])) {
            session()->setFlashdata('error', 'Esta postulación ya no puede retirarse.');
            return redirect()->to(base_url('egresado/postulaciones'));
        }

        $postulacionModel->update($idPostulacion, ['estado' => 'Cancelado']);

        session()->setFlashdata('success', 'Postulación retirada correctamente.');
        return redirect()->to(base_url('egresado/postulaciones'));
    }

    public function semaforo(int $idOferta)
    {
        $egresado = $this->getEgresadoActual();

        if (!$egresado) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['error' => 'No autenticado']);
        }

        $idUsuario = session()->get('id_usuario');
        $usuario   = (new \App\Models\UserModel())->find($idUsuario);
        $carrera  = (new \App\Models\CarreraModel())
                        ->find($egresado['carrera_id_carrera'] ?? 0);

        $oferta = (new \App\Models\OfertaModel())
                    ->select('oferta.*, empresa.nombre_e')
                    ->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa')
                    ->where('id_oferta', $idOferta)
                    ->first();

        if (!$oferta) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['error' => 'Oferta no encontrada']);
        }

        $listaRequisitos = !empty($oferta['requisitos'])
            ? $oferta['requisitos']
            : 'No especificados';

    $listaBeneficios = !empty($oferta['beneficios'])
            ? $oferta['beneficios']
            : 'No especificados';

        $anioActual       = (int) date('Y');
        $aniosExperiencia = $anioActual - (int) ($egresado['anio_egreso'] ?? $anioActual);

        $perfilEgresado = "
    Nombre: {$usuario['nombre_u']} {$usuario['apellido_pa']}
    Carrera: " . ($carrera['nombre'] ?? 'No especificada') . "
    Universidad: {$egresado['universidad']}
    Año de egreso: {$egresado['anio_egreso']} (hace {$aniosExperiencia} años)
    CV disponible: " . (!empty($egresado['cv']) ? 'Sí' : 'No') . "
    ";

        // ── CAMBIO: ahora incluye jornada, modalidad y estado_oferta ──
        $datosOferta = "
    Empresa: {$oferta['nombre_e']}
    Puesto: {$oferta['titulo']}
    Descripción: {$oferta['descripcion']}
    Ubicación: {$oferta['ubicacion']}
    Salario: {$oferta['salario']}
    Jornada: " . ($oferta['jornada'] ?? 'No especificada') . "
    Modalidad: " . ($oferta['modalidad'] ?? 'No especificada') . "
    Estado de la oferta: " . ($oferta['estado_oferta'] ?? 'No especificado') . "
    Requisitos:
    - {$listaRequisitos}
    Beneficios:
    - {$listaBeneficios}
    ";

        $prompt = "
    Eres un evaluador de compatibilidad laboral para una bolsa de trabajo universitaria en México.
    Analiza estrictamente el perfil del egresado frente a la oferta de trabajo y devuelve ÚNICAMENTE un JSON válido,
    sin texto adicional, sin markdown, sin explicaciones fuera del JSON.

    PERFIL DEL EGRESADO:
    {$perfilEgresado}

    OFERTA DE TRABAJO:
    {$datosOferta}

    Devuelve exactamente este JSON:
    {
    \"porcentaje\": <número entero del 0 al 100>,
    \"nivel\": <\"verde\" | \"amarillo\" | \"rojo\">,
    \"titulo\": <string corto, máximo 8 palabras>,
    \"resumen\": <string de 1 a 2 oraciones explicando el resultado>,
    \"puntos_favor\": [<array de 2 a 3 strings, aspectos positivos del perfil para esta oferta>],
    \"puntos_mejorar\": [<array de 1 a 3 strings, aspectos a mejorar o que faltan>]
    }

    Reglas para asignar \"nivel\":
    - verde: porcentaje >= 70
    - amarillo: porcentaje >= 40 y < 70
    - rojo: porcentaje < 40
    ";

        try {
            $ch = curl_init('https://api.anthropic.com/v1/messages');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'x-api-key: ' . getenv('ANTHROPIC_API_KEY'),
                    'anthropic-version: 2023-06-01',
                ],
                CURLOPT_POSTFIELDS => json_encode([
                    'model'      => 'claude-sonnet-4-5',
                    'max_tokens' => 600,
                    'messages'   => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                ]),
                CURLOPT_TIMEOUT => 30,
            ]);

            $response  = curl_exec($ch);
            $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError || $httpCode !== 200) {
                throw new \Exception("Error al contactar la API: HTTP {$httpCode} - {$curlError}");
            }

            $apiData        = json_decode($response, true);
            $textoRespuesta = $apiData['content'][0]['text'] ?? '';
            $textoRespuesta = preg_replace('/```json|```/', '', $textoRespuesta);
            $textoRespuesta = trim($textoRespuesta);
            $resultado      = json_decode($textoRespuesta, true);

            if (!$resultado || !isset($resultado['porcentaje'])) {
                throw new \Exception('Respuesta JSON inválida de la API');
            }

            return $this->response->setJSON([
                'success'        => true,
                'porcentaje'     => (int) $resultado['porcentaje'],
                'nivel'          => $resultado['nivel'],
                'titulo'         => $resultado['titulo'],
                'resumen'        => $resultado['resumen'],
                'puntos_favor'   => $resultado['puntos_favor']   ?? [],
                'puntos_mejorar' => $resultado['puntos_mejorar'] ?? [],
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Semáforo API Error: ' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['error' => 'No se pudo calcular la compatibilidad. Inténtalo de nuevo.']);
        }
    }

}
?>