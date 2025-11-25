<?php
$pageTitle = "Registro - Sitio Web";
include 'includes/header.php';
include 'includes/auth.php';

// Procesar formulario de registro
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = '<div class="alert alert-danger">Todos los campos son obligatorios.</div>';
    } elseif ($password !== $confirm_password) {
        $mensaje = '<div class="alert alert-danger">Las contraseñas no coinciden.</div>';
    } elseif (strlen($password) < 6) {
        $mensaje = '<div class="alert alert-danger">La contraseña debe tener al menos 6 caracteres.</div>';
    } else {
        // Intentar registrar usuario
        $resultado = registrarUsuario($nombre, $email, $password);
        
        if ($resultado === true) {
            $mensaje = '<div class="alert alert-success">Usuario registrado correctamente. <a href="login.php">Inicia sesión aquí</a>.</div>';
        } else {
            $mensaje = '<div class="alert alert-danger">' . $resultado . '</div>';
        }
    }
}
?>

<?php include 'includes/nav.php'; ?>

<main>
    <div class="container">
        <div class="form-container">
            <h2>Crear una cuenta</h2>
            
            <?php echo $mensaje; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmar contraseña:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                
                <button type="submit" class="btn btn-success">Registrarse</button>
            </form>
            
            <p style="margin-top: 1rem;">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>