<?php
include '../funciones/conex.php';

if ($_SERVER ["REQUEST_METHOD"] == "POST"){ //procesa el formulario enviado mediante el post
    $nombre= $conn->real_escape_string($_POST['nombre']);//el real_escape_string escapa caracteres especiales de una cadena evitando inyecciones SQL
    $email= $conn-> real_escape_string($_POST['email']);
    $contraseña= $conn-> real_escape_string($_POST['contraseña']); //esta linea tiene como funcionalidad encriptar las contraseñas anted de almacenarlas en una base de datos
    $rol= $conn-> real_escape_string($_POST['rol']);

    $sql = "INSERT INTO usuarios (nombre, email, contraseña, rol ) VALUES ('$nombre', '$email' , '$contraseña', '$rol')";//envia el registro a la base de datos "registros"

    if ($conn->query($sql) === TRUE){ //ejecuta la consulta, en este caso INSERT, TRUE verifica si la consulta fue exitosa
        echo "Registro exitoso";
    }
    else{
        echo $conn->connect_error;
    }
}
$conn->close();
?>
<br>
<br>
<a href="login.html">Iniciar secion</a>