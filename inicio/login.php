<?php
session_start(); // Inicia la sesión
include '../funciones/conex.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Recibe los datos por POST
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $miConsulta = $conn->prepare($sql); // Prepara la consulta
    $miConsulta->bind_param("s", $correo); //"s" significa parámetro string
    $miConsulta->execute(); // Ejecuta la consulta preparada
    $resultado = $miConsulta->get_result(); // Se guarda el resultado

    // Verifica si se encontró al menos un usuario con ese correo
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verifica que la contraseña ingresada coincida con la guardada en la BD
        if ($contraseña === $usuario["contraseña"]) {
            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["correo"] = $usuario["email"];
            $_SESSION["rol"] = $usuario["rol"];

            // Según el rol del usuario redirige
            switch ($usuario["rol"]) {
                case "estudiante":
                    header("Location: /estudiantes/panel_estudiante.php");
                    break;
                case "profesor":
                    header("Location: /profesor/panel_profesor.php");
                    break;
                case "administrador":
                    header("Location: /administrador/panel_administrador.php");
                    break;
                default:
                    echo "Rol desconocido";
                    break;
            }
        } else {
            echo "Contraseña incorrecta.";
        }
    } else {
        echo "Usuario no encontrado.";
    }

    $miConsulta->close();
    $conn->close();
}
?>

