<?php
session_start();

require_once __DIR__ . '/controlador/LoginControlador.php';

$accion = $_GET['accion'] ?? 'login';
$loginCTRL = new LoginControlador();

switch ($accion) {

    case 'login':
        $loginCTRL->login();
        break;

    case 'inicio':
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?accion=login");
            exit;
        }

        require_once __DIR__ . '/vista/layout/header.php';
        echo '
        <div class="container mt-5">
            <h2 class="text-center text-primary">
                <b>BIENVENIDO AL SISTEMA DE GESTIÓN DE ALUMNOS</b>
            </h2>
        </div>';
        require_once __DIR__ . '/vista/layout/footer.php';
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?accion=login");
        break;

    default:
        $loginCTRL->mostrarFormulario();
        break;
}
