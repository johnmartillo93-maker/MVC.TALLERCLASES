<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


</head>

<body class="bg-light">

    <div class="container container-login mt-5" style="max-width: 400px;">
        <h3 class="mb-4 text-center "><b>Inicio de Sección</b></h3>

        <form action="/index.php?accion=login" method="post">

            <div class="form-group">
                <label for="usuario"><b>Usuario:</b></label>
                <input type="text" class="form-control" name="usuario" required>
            </div>

            <div class="form-group">
                <label for="clave"><b>Clave:</b></label>
                <input type="password" class="form-control" name="clave" required>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary btn-block"><b>Ingresar</b></button>

        </form>
    </div>
    <?php require "vista/menu.php"; ?>
     <h3>Pantalla de Inicio</h3>


    <footer>
        <div class="text-center mt-4">

            <small>&copy; 2026 Sistema de Alumnos. Todos los derechos reservados.</small>
        </div>
    </footer>
</body>
</html>
