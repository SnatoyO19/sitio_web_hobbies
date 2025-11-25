<?php
$pageTitle = "Inicio - Sitio Web";
include 'includes/Header.php';
include 'includes/auth.php';
?>

<?php include 'includes/nav.php'; ?>

<main>
    <div class="container">
        <div class="welcome-section">
            <h2>Bienvenido al Sitio Web</h2>
            <p>Este es un sistema de autenticación que permite crear usuarios y el CRUD de hobbies.</p>
            
            <?php if (estaAutenticado()): ?>
                <div class="user-info">
                    <h3>¡Hola, <?php echo $_SESSION['usuario_nombre']; ?>!</h3>
                    <p>Has iniciado sesión correctamente. Puedes acceder a tu <a href="dashboard.php" class="btn">Dashboard</a>.</p>
                </div>
            <?php else: ?>
                <p>Para acceder a todas las funciones, por favor <a href="registro.php">regístrate</a> o <a href="login.php">inicia sesión</a>.</p>
            <?php endif; ?>
        </div>
        
        <div class="features">
            <h3>Características del sistema:</h3>
            <ul>
                <li>Registro seguro de usuarios</li>
                <li>Inicio de sesión con validación</li>
                <li>Gestión de sesiones</li>
                <li>Protección de contraseñas con hash</li>
                <li>Interfaz responsive</li>
                <li>CRUD de hobbies</li>
            </ul>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>