<?php
$pageTitle = "Dashboard - Sitio Web";
include 'includes/header.php';
include 'includes/auth.php';

// Verificar autenticación
requerirAutenticacion();

$usuario = obtenerUsuarioActual();
?>

<?php include 'includes/nav.php'; ?>

<main>
    <div class="container">
        <div class="welcome-section">
            <h2>Dashboard</h2>
            <p>Bienvenido a tu área personal, <?php echo $usuario['nombre']; ?>.</p>
            
            <div class="user-info">
                <h3>Tu información:</h3>
                <p><strong>ID:</strong> <?php echo $usuario['id']; ?></p>
                <p><strong>Nombre:</strong> <?php echo $usuario['nombre']; ?></p>
                <p><strong>Email:</strong> <?php echo $usuario['email']; ?></p>
            </div>
            
            <div style="margin-top: 1.5rem;">
                <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
            </div>
        </div>
        
        <div class="features">
            <h3>Funcionalidades disponibles:</h3>
            <ul>
                <li>Acceso a contenido exclusivo</li>
                <li>Gestión de perfil de usuario</li>
                <li>Configuración de preferencias</li>
                <li>Y mucho más...</li>
            </ul>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>