<?php
// Incluir la conexión a la base de datos
require_once "database.php";

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Función para verificar si el usuario está autenticado
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

// Función para redirigir si no está autenticado
function requerirAutenticacion() {
    if (!estaAutenticado()) {
        header('Location: login.php');
        exit();
    }
}

// Función para registrar un nuevo usuario
function registrarUsuario($nombre, $email, $password) {
    $conexion = conectarBD();
    
    // Verificar si el email ya existe
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conexion->close();
        return "El email ya está registrado";
    }
    $stmt->close();
    
    // Hash de la contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insertar nuevo usuario
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $passwordHash);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conexion->close();
        return true;
    } else {
        $error = $stmt->error;
        $stmt->close();
        $conexion->close();
        return "Error al registrar usuario: " . $error;
    }
}

// Función para autenticar usuario
function autenticarUsuario($email, $password) {
    $conexion = conectarBD();
    
    $stmt = $conexion->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $nombre, $passwordHash);
    
    if ($stmt->fetch() && password_verify($password, $passwordHash)) {
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_email'] = $email;
        $stmt->close();
        $conexion->close();
        return true;
    }
    
    $stmt->close();
    $conexion->close();
    return false;
}

// Función para obtener información del usuario actual
function obtenerUsuarioActual() {
    if (estaAutenticado()) {
        return [
            'id' => $_SESSION['usuario_id'],
            'nombre' => $_SESSION['usuario_nombre'],
            'email' => $_SESSION['usuario_email']
        ];
    }
    return null;
}
?>