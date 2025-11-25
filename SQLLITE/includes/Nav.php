<nav>
    <div class="container">
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="hobbies.php">Hobbies</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            <?php else: ?>
                <li><a href="login.php">Iniciar Sesión</a></li>
                <li><a href="registro.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>