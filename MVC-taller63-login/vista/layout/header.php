<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Alumnos</title>

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php?accion=inicio">Sistema Alumnos</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#menuPrincipal">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav mr-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php?accion=inicio">Inicio</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#">Alumnos</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="#">Cursos</a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#"
                   id="reportesDropdown" role="button"
                   data-toggle="dropdown">
                    Reportes
                </a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#">Reporte de Alumnos</a>
                    <a class="dropdown-item" href="#">Reporte de Cursos</a>
                    <a class="dropdown-item" href="#">Reporte General</a>
                </div>
            </li>
        </ul>

        <a class="btn btn-outline-light"
           href="index.php?accion=logout">
            Cerrar Sesión
        </a>
    </div>
</nav>

