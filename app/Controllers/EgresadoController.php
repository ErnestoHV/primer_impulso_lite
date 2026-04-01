<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
// use App\Models\UserModel;

class EgresadoController extends Controller
{
    public function index()
    {
        // echo 'Route= /EgresadoController::index || Controller=EgresadoController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        // helper(['form']);
        return view ('egresado/egresadoInicio');
    }

    public function aterrizaje()
    {
        // echo 'Route= /EgresadoController::index || Controller=EgresadoController';
        // echo "<h1>LoginController</h1>";
        // print_r($this->session);
        // helper(['form']);
        return view ('egresado/aterrizaje');
    }
    
    public function detalle() {
        
            return view ('egresado/detalle_oferta');
    }
    public function postula() {
        
            return view ('egresado/postulacion');
    }
    public function perfil() {
        
            return view ('egresado/perfil');
    }
    public function postulaciones() {
        
            return view ('egresado/postulaciones');
    }
     public function configuracion() {
        
            return view ('egresado/configuracion');
    }

    public function actualizarPerfil()
{
    $session   = session();
    $idUsuario = $session->get('id_usuario');
    $accion    = $this->request->getPost('accion');

    if ($accion === 'borrar') {
        (new \App\Models\UserModel())->delete($idUsuario);
        $session->destroy();
        return redirect()->to(base_url('login'));
    }

    // ── Foto: va a public/uploads/fotos/ (URL pública) ──
    $fotoNombre = null;
    $foto = $this->request->getFile('foto_perfil');
    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        $fotoNombre = $foto->getRandomName();
        $foto->move(FCPATH . 'uploads/fotos/', $fotoNombre);
    }

    // ── CV: va a writable/uploads/cvs/ (fuera de public/) ──
    $cvNombre = null;
    $cv = $this->request->getFile('cv');
    if ($cv && $cv->isValid() && !$cv->hasMoved()) {
        $ext = strtolower($cv->getClientExtension());
        if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
            $session->setFlashdata('error', 'El CV debe ser PDF, DOC o DOCX.');
            return redirect()->back();
        }
        $cvNombre = $cv->getRandomName();
        $cv->move(WRITEPATH . 'uploads/cvs/', $cvNombre); // ← WRITEPATH, no FCPATH
    }

    $apellidos   = explode(' ', trim($this->request->getPost('apellidos')), 2);
    $apellido_pa = $apellidos[0] ?? '';
    $apellido_ma = $apellidos[1] ?? '';

    (new \App\Models\UserModel())->update($idUsuario, [
        'nombre_u'    => $this->request->getPost('nombre_u'),
        'apellido_pa' => $apellido_pa,
        'apellido_ma' => $apellido_ma,
        'telefono_u'  => $this->request->getPost('telefono_u'),
        'correo'      => $this->request->getPost('correo'),
    ]);

    $dataEgresado = [];
    if ($fotoNombre) $dataEgresado['foto_perfil'] = $fotoNombre;
    if ($cvNombre)   $dataEgresado['cv']          = $cvNombre;

    if (!empty($dataEgresado)) {
        $egresadoModel = new \App\Models\EgresadoModel();
        $egresado = $egresadoModel->where('usuario_id_usuario', $idUsuario)->first();
        $egresadoModel->update($egresado['id_egresado'], $dataEgresado);
    }

    $session->set('nombre_u', $this->request->getPost('nombre_u'));
    $session->setFlashdata('success', 'Perfil actualizado correctamente.');
    return redirect()->to(base_url('egresado/perfil'));
}

// ── Descarga segura del CV ──────────────────────────────────────
// El archivo está en writable/, sin URL pública.
// Este método verifica la sesión antes de servirlo.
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
        return redirect()->back();
    }

    $ruta = WRITEPATH . 'uploads/cvs/' . $egresado['cv'];

    if (!file_exists($ruta)) {
        session()->setFlashdata('error', 'El archivo no fue encontrado.');
        return redirect()->back();
    }

    return $this->response
        ->setHeader('Content-Disposition', 'attachment; filename="cv_' . $idUsuario . '.pdf"')
        ->setContentType('application/octet-stream')
        ->setBody(file_get_contents($ruta));
}
}

?>