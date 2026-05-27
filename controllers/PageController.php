<?php
require_once __DIR__ . '/../models/MundialModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

class PageController
{
    private $mundialModel;
    private $usuarioModel;

    public function __construct()
    {
        $this->mundialModel = new MundialModel();
        $this->usuarioModel = new UsuarioModel();
    }

    public function inicio()
    {
        $this->render('inicio', [
            'title' => 'Inicio',
            'activeSection' => 'inicio',
            'mundialesDestacados' => $this->mundialModel->mundialesDestacados(),
            'selecciones' => $this->mundialModel->selecciones(),
        ]);
    }

    public function mundiales()
    {
        $mundiales = $this->mundialModel->obtenerMundiales();
        $anio = $_GET['anio'] ?? array_key_last($mundiales);

        if ($anio === null) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $mundialElegido = $this->mundialModel->buscarPorAnio($anio);

        if ($mundialElegido === null) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $this->render('mundiales', [
            'title' => 'Mundiales',
            'activeSection' => 'mundiales',
            'mundiales' => $mundiales,
            'anioSeleccionado' => $anio,
            'mundialElegido' => $mundialElegido,
        ]);
    }

    public function selecciones()
    {
        $country = $_GET['pais'] ?? 'argentina';
        $seleccionElegida = $this->mundialModel->buscarSeleccion($country);

        if ($seleccionElegida === null) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $this->render('selecciones', [
            'title' => 'Selecciones',
            'activeSection' => 'selecciones',
            'selecciones' => $this->mundialModel->selecciones(),
            'paisSeleccionado' => $country,
            'seleccionElegida' => $seleccionElegida,
        ]);
    }

    public function ranking()
    {
        $type = $_GET['tipo'] ?? 'campeones';

        if ($type !== 'campeones') {
            http_response_code(404);
            $this->notFound();
            return;
        }

        $this->render('ranking', [
            'title' => 'Ranking',
            'activeSection' => 'ranking',
            'type' => $type,
            'ranking' => $this->mundialModel->rankingCampeones(),
        ]);
    }

    public function notFound()
    {
        $this->render('404', [
            'title' => 'Página no encontrada',
            'activeSection' => '',
        ]);
    }

    public function login()
    {
        if ($this->usuarioLogueado()) {
            $this->redirigir('admin');
        }

        $this->render('login', [
            'title' => 'Login',
            'activeSection' => 'login',
            'error' => $_GET['error'] ?? '',
        ]);
    }

    public function autenticar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('login');
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $clave = trim($_POST['clave'] ?? '');
        $user = $this->usuarioModel->validarLogin($usuario, $clave);

        if ($user === null) {
            $this->redirigir('login&error=1');
        }

        $_SESSION['user'] = $user;
        $this->redirigir('admin');
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirigir('inicio');
    }

    public function admin()
    {
        $this->exigirLogin();

        $editId = isset($_GET['editar']) ? (int) $_GET['editar'] : 0;
        $mundialEditar = $editId > 0 ? $this->mundialModel->buscarPorId($editId) : null;

        $this->render('admin', [
            'title' => 'Administración',
            'activeSection' => 'admin',
            'mundiales' => $this->mundialModel->obtenerMundialesAdmin(),
            'mundialEditar' => $mundialEditar,
            'message' => $_GET['mensaje'] ?? '',
            'error' => $_GET['error'] ?? '',
        ]);
    }

    public function guardarMundial()
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin');
        }

        $data = $this->datosMundialDesdeFormulario();

        if (!$this->validarDatosMundial($data)) {
            $this->redirigir('admin&error=datos');
        }

        if ($this->mundialModel->crearMundial($data)) {
            $this->redirigir('admin&mensaje=creado');
        }

        $this->redirigir('admin&error=datos');
    }

    public function actualizarMundial()
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->datosMundialDesdeFormulario();

        if ($id <= 0 || !$this->validarDatosMundial($data)) {
            $this->redirigir('admin&error=datos');
        }

        if ($this->mundialModel->actualizarMundial($id, $data)) {
            $this->redirigir('admin&mensaje=actualizado');
        }

        $this->redirigir('admin&error=datos');
    }

    public function eliminarMundial()
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('admin');
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->redirigir('admin&error=datos');
        }

        if ($this->mundialModel->eliminarMundial($id)) {
            $this->redirigir('admin&mensaje=eliminado');
        }

        $this->redirigir('admin&error=datos');
    }

    public function datosJson()
    {
        $this->exigirAccesoTecnico();
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'mundiales' => array_values($this->mundialModel->obtenerMundiales()),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function datosXml()
    {
        $this->exigirAccesoTecnico();
        header('Content-Type: application/xml; charset=utf-8');

        $editions = $this->mundialModel->obtenerMundiales();
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<mundiales>\n";

        foreach ($editions as $edition) {
            $xml .= "  <mundial>\n";
            $xml .= '    <anio>' . $this->limpiarXml($edition['anio']) . "</anio>\n";
            $xml .= '    <sede>' . $this->limpiarXml($edition['sede']) . "</sede>\n";
            $xml .= '    <campeon>' . $this->limpiarXml($edition['campeon']) . "</campeon>\n";
            $xml .= '    <subcampeon>' . $this->limpiarXml($edition['subcampeon']) . "</subcampeon>\n";
            $xml .= '    <resultado>' . $this->limpiarXml($edition['resultado_final']) . "</resultado>\n";
            $xml .= '    <descripcion>' . $this->limpiarXml($edition['descripcion']) . "</descripcion>\n";
            $xml .= "  </mundial>\n";
        }

        $xml .= "</mundiales>";

        echo $xml;
        exit;
    }

    public function buscarMundiales()
    {
        if (!$this->esPedidoAjax()) {
            http_response_code(404);
            $this->notFound();
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        $term = trim($_GET['q'] ?? '');
        $results = $term === ''
            ? array_values($this->mundialModel->obtenerMundiales())
            : $this->mundialModel->buscarMundiales($term);

        echo json_encode([
            'busqueda' => $term,
            'cantidad' => count($results),
            'resultados' => $results,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function render($view, $data = [])
    {
        extract($data);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function datosMundialDesdeFormulario()
    {
        return [
            'anio' => trim($_POST['anio'] ?? ''),
            'sede' => trim($_POST['sede'] ?? ''),
            'campeon' => trim($_POST['campeon'] ?? ''),
            'subcampeon' => trim($_POST['subcampeon'] ?? ''),
            'resultado_final' => trim($_POST['resultado_final'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'destacado' => isset($_POST['destacado']) ? 1 : 0,
        ];
    }

    private function validarDatosMundial($data)
    {
        return $data['anio'] !== ''
            && $data['sede'] !== ''
            && $data['campeon'] !== ''
            && $data['subcampeon'] !== ''
            && $data['resultado_final'] !== ''
            && $data['descripcion'] !== '';
    }

    private function usuarioLogueado()
    {
        return isset($_SESSION['user']);
    }

    private function exigirLogin()
    {
        if (!$this->usuarioLogueado()) {
            $this->redirigir('login');
        }
    }

    private function exigirAccesoTecnico()
    {
        if (!$this->usuarioLogueado()) {
            http_response_code(404);
            $this->notFound();
            exit;
        }
    }

    private function esPedidoAjax()
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }

    private function redirigir($section)
    {
        header('Location: index.php?seccion=' . $section);
        exit;
    }

    private function limpiarXml($value)
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
