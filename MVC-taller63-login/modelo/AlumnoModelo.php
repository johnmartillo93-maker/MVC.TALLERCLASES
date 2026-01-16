<?php
require_once __DIR__ . '/../config/conexion.php';

class AlumnoModelo {

    public function obtenerTodos() {
        try {
            $conexion = new Conexion();
            $conn = $conexion->conectar();

            $sql = 'SELECT "id", "cedula", "Nombre", "Apellidos", "Correo", "Telefono", "Fechanacimiento"
                    FROM "Alumnos"
                    ORDER BY "Id"';

            $stm = $conn->query($sql);
            return $stm->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en AlumnoModelo->obtenerTodos: " . $e->getMessage());
            return false;
        }
    }
}
?>
