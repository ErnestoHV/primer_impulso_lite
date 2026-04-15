<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
// use App\Models\UserModel;
use App\Models\EgresadoModel;
use App\Models\OfertaModel;
use App\Models\RequisitoModel;
use App\Models\BeneficioModel;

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
        // if (!session()->get('isLoggedIn')) 
        //     return redirect()->to(base_url('login'));


        // 🔹 Modelo de ofertas
        $ofertaModel = new \App\Models\OfertaModel();

        // 🔹 Obtener ofertas
        $ofertas = $ofertaModel->findAll();

        // // 🔹 Tu código original (egresado)
        // $egresado = (new \App\Models\EgresadoModel())
        //                 ->where('usuario_id_usuario', session()->get('id_usuario'))
        //                 ->first();

        $egresado = $this->getEgresadoActual();
        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }                

        // 🔹 Enviar TODO a la vista
        return view('egresado/aterrizaje', [
            'egresado' => $egresado,
            'ofertas' => $ofertas   // 👈 ESTA LÍNEA ES LA CLAVE
        ]);
    }
    
    public function detalle($id)
    {
        $ofertaModel = new OfertaModel();
        $requisitoModel = new RequisitoModel();
        $beneficioModel = new BeneficioModel();

        // Obtener oferta + empresa
        $oferta = $ofertaModel
            ->select('oferta.*, empresa.nombre_e, empresa.foto_perfil')
            ->join('empresa', 'empresa.id_empresa = oferta.empresa_id_empresa')
            ->where('id_oferta', $id)
            ->first();

        if (!$oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Requisitos
        $requisitos = $requisitoModel
            ->where('oferta_id_oferta2', $id)
            ->findAll();

        // Beneficios
        $beneficios = $beneficioModel
            ->where('oferta_id_oferta1', $id)
            ->findAll();

        return view('egresado/detalle_oferta', [
            'oferta' => $oferta,
            'requisitos' => $requisitos,
            'beneficios' => $beneficios
        ]);
    }
    public function postulacion($id)
    {
        $ofertaModel = new \App\Models\OfertaModel();
        $egresadoModel = new \App\Models\EgresadoModel();

        // Obtener oferta
        $oferta = $ofertaModel->where('id_oferta', $id)->first();

        // Obtener egresado + correo (JOIN)
        $egresado = $egresadoModel
            ->select('egresado.*, usuario.correo')
            ->join('usuario', 'usuario.id_usuario = egresado.usuario_id_usuario')
            ->where('egresado.usuario_id_usuario', session()->get('id_usuario'))
            ->first();

        return view('egresado/postulacion', [
            'oferta' => $oferta,
            'egresado' => $egresado
        ]);
    }
    public function postulaciones()
    {
        // if (!session()->get('isLoggedIn')) return redirect()->to(base_url('login'));

        // $egresado = (new \App\Models\EgresadoModel())
        //                 ->where('usuario_id_usuario', session()->get('id_usuario'))
        //                 ->first();

        $egresado = $this->getEgresadoActual();
        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        return view('egresado/postulaciones', ['egresado' => $egresado]);
    }

    public function configuracion()
    {
        // if (!session()->get('isLoggedIn')) return redirect()->to(base_url('login'));

        // $egresado = (new \App\Models\EgresadoModel())
        //                 ->where('usuario_id_usuario', session()->get('id_usuario'))
        //                 ->first();

        $egresado = $this->getEgresadoActual();
        if (!$egresado) {
            session()->setFlashdata('msg', 'Sesión inválida. Inicia sesión como egresado.');
            return redirect()->to(base_url('login'));
        }

        return view('egresado/configuracion', ['egresado' => $egresado]);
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
        if (!session()->get('isLoggedIn')) {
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
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $idUsuario = session()->get('id_usuario');
        $egresado  = (new \App\Models\EgresadoModel())
                        ->where('usuario_id_usuario', $idUsuario)
                        ->first();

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
}

?>