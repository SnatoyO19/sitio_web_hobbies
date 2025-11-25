<?php
require_once "includes/auth.php";
requerirAutenticacion();
include 'includes/header.php';

// Verificar si llegó el ID
if (!isset($_GET['id'])) {
    echo "<p>ID no válido.</p>";
    include 'includes/footer.php';
    exit();
}

$id = $_GET['id'];
$conexion = conectarBD();

// Obtener datos del hobby
$sql = "SELECT * FROM hobbies WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<p>No se encontró el hobby.</p>";
    include 'includes/footer.php';
    exit();
}

$hobby = $resultado->fetch_assoc();
$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Hobby</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        .form-container {
            max-width: 500px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        .btn-actualizar {
            background: #2980b9;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            margin-right: 8px;
        }
        .btn-actualizar:hover {
            background: #1f6391;
        }
        .btn-regresar {
            background: #7f8c8d;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 15px;
        }
        .btn-regresar:hover {
            background: #616a6b;
        }
    </style>
</head>
<body>

<h1>Editar Hobby</h1>

<div class="form-container">

<form action="actualizar_hobby.php" method="post">

    <input type="hidden" name="id" value="<?php echo $hobby['id']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $hobby['nombre']; ?>" required>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="4"><?php echo $hobby['descripcion']; ?></textarea>

    <div style="margin-top:15px;">
        <input type="submit" value="Actualizar" class="btn-actualizar">
        <a href="hobbies.php" class="btn-regresar">Regresar</a>
    </div>

</form>

</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>


