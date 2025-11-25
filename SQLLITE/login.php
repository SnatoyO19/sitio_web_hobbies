<?php
$pageTitle = "Iniciar Sesión - Sitio Web";
include 'includes/header.php';
include 'includes/auth.php';

// Si ya está autenticado, redirigir al dashboard
if (estaAutenticado()) {
    header('Location: dashboard.php');
    exit();
}

// Procesar formulario de login
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $mensaje = '<div class="alert alert-danger">Todos los campos son obligatorios.</div>';
    } else {
        if (autenticarUsuario($email, $password)) {
            header('Location: dashboard.php');
            exit();
        } else {
            $mensaje = '<div class="alert alert-danger">Credenciales incorrectas. Inténtalo de nuevo.</div>';
        }
    }
}
?>

<?php include 'includes/nav.php'; ?>

<main>
    <div class="container">
        <div class="form-container">
            <h2>Iniciar Sesión</h2>
            
            <?php echo $mensaje; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Iniciar Sesión</button>
            </form>
            
            <p style="margin-top: 1rem;">¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a>.</p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>