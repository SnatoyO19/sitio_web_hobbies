<?php
require_once "includes/auth.php";  // Ajusta la ruta si es necesario
include 'includes/header.php';
requerirAutenticacion();           // Solo usuarios logueados pueden entrar

$conexion = conectarBD();

// OBTENER TODOS LOS HOBBIES DE LA BASE DE DATOS
$sql = "SELECT * FROM hobbies";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Hobbies</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .hobby-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #3498db;
        }
        .btn {
            padding: 7px 12px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            font-size: 14px;
            margin-right: 5px;
        }
        .btn-agregar { background: #27ae60; }
        .btn-editar { background: #2980b9; }
        .btn-eliminar { background: #c0392b; }
        .btn-regresar { background: #7f8c8d; }
    </style>
</head>
<body>

<h1>Todos los Hobbies</h1>

<!-- BOTÓN PARA REGRESAR -->
<a class="btn btn-regresar" href="index.php">Regresar</a>

<!-- BOTÓN PARA AGREGAR -->
<a class="btn btn-agregar" href="agregar_hobby.php">Agregar Hobby</a>
<br><br>

<?php
if ($resultado->num_rows > 0):
    while ($fila = $resultado->fetch_assoc()):
?>
        <div class="hobby-box">
            <strong><?php echo $fila['nombre']; ?></strong><br>
            <small><?php echo $fila['descripcion']; ?></small>
            <br><br>

            <!-- BOTONES -->
            <a class="btn btn-editar" href="editar_hobby.php?id=<?php echo $fila['id']; ?>">Actualizar</a>
            <a class="btn btn-eliminar" href="eliminar_hobby.php?id=<?php echo $fila['id']; ?>">Eliminar</a>
        </div>
<?php
    endwhile;
else:
    echo "<p>No hay hobbies registrados aún.</p>";
endif;

$conexion->close();
?>

</body>
</html>
<?php include 'includes/footer.php'; ?>


