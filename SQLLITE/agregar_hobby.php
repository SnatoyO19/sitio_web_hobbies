<?php
require_once "includes/auth.php";
requerirAutenticacion();
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Hobby</title>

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

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        .btn-guardar {
            background: #27ae60;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            margin-right: 8px;
        }
        .btn-guardar:hover {
            background: #1e8449;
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

<h1>Agregar Hobby</h1>

<div class="form-container">

<form action="guardar_hobby.php" method="post">

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="4"></textarea>

    <div style="margin-top: 15px;">
        <input type="submit" value="Guardar" class="btn-guardar">
        <a href="hobbies.php" class="btn-regresar">Regresar</a>
    </div>

</form>

</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>

