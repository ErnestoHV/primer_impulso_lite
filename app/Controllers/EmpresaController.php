<?php
 
namespace App\Controllers;
 
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\EmpresaModel;
 
class EmpresaController extends Controller
{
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
    public function aterrizaje()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
 
        $idUsuario = session()->get('id_usuario');
 
        $empresa = (new EmpresaModel())
                        ->where('usuario_id_usuario2', $idUsuario)
                        ->first();
 
        return view('empresa/aterrizaje', [
            'empresa' => $empresa,
        ]);
    }
 
    // ─────────────────────────────────────────────────────────────
    // GET /empresa/perfil
    // ─────────────────────────────────────────────────────────────
    public function perfil()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
 
        $idUsuario = session()->get('id_usuario');
 
        $usuario = (new UserModel())->find($idUsuario);
        $empresa = (new EmpresaModel())
                        ->where('usuario_id_usuario2', $idUsuario)
                        ->first();
 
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
}