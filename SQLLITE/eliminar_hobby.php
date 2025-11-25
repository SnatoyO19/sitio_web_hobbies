<?php
require_once "includes/auth.php";
requerirAutenticacion();

if (!isset($_GET['id'])) {
    header("Location: hobbies.php");
    exit();
}

$id = $_GET['id'];
$conexion = conectarBD();

$sql = "DELETE FROM hobbies WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conexion->close();
    header("Location: hobbies.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>
