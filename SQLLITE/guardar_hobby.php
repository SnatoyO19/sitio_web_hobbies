<?php
require_once "includes/auth.php";
requerirAutenticacion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $conexion = conectarBD();

    $sql = "INSERT INTO hobbies (nombre, descripcion) VALUES (?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $nombre, $descripcion);

    if ($stmt->execute()) {
        $stmt->close();
        $conexion->close();
        header("Location: hobbies.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
