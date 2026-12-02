<?php
session_start();
include 'conexion.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $res = $conexion->query("SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'");
    
    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['rol'];
        
        if ($fila['rol'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: cliente.php");
        }
        exit();
    } else {
        $error_login = "Usuario o contraseña incorrectos.";
    }
}

if (isset($_POST['registrar'])) {
    $rn = $_POST['reg_nombre']; 
    $ru = $_POST['reg_usuario']; 
    $rp = $_POST['reg_pass'];
    $conexion->query("INSERT INTO usuarios (nombre, correo, usuario, password, rol) VALUES ('$rn', 'correo@test.com', '$ru', '$rp', 'cliente')");
    $exito_registro = "Registro exitoso. Ahora puedes iniciar sesión.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papeleria Central - Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="logo">
            <img src="logo_papeleria.png" alt="Logo" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect width=%22120%22 height=%22120%22 fill=%22%232563eb%22/%3E%3Ctext x=%2260%22 y=%2260%22 text-anchor=%22middle%22 fill=%22white%22 font-size=%2220%22%3EPC%3C/text%3E%3C/svg%3E'">
        </div>
        <h1>PAPELERIA CENTRAL</h1>
        
        <div class="caja-login" style="max-width: 400px; margin: 0 auto;">
            <?php if(isset($error_login)) echo "<p style='color:red; text-align:center;'>$error_login</p>"; ?>
            <?php if(isset($exito_registro)) echo "<p style='color:green; text-align:center;'>$exito_registro</p>"; ?>

            <?php if (!isset($_GET['registro'])): ?>
                <h2>Iniciar Sesión</h2>
                <form method="POST" action="">
                    <label>Usuario:</label>
                    <input type="text" name="usuario" required>
                    <label>Contraseña:</label>
                    <input type="password" name="password" required>
                    <button type="submit" name="login" class="btn-ventas" style="width:100%; margin-top:15px;">Entrar</button>
                </form>
                <p style="text-align:center; margin-top:20px; font-size:14px;">
                    ¿No tienes cuenta? <a href="index.php?registro=1" style="color:#8b5cf6; font-weight:bold; text-decoration:none;">Regístrate aquí</a>
                </p>
            <?php else: ?>
                <h2>Crear Cuenta</h2>
                <form method="POST" action="">
                    <label>Nombre Completo:</label>
                    <input type="text" name="reg_nombre" required>
                    <label>Usuario:</label>
                    <input type="text" name="reg_usuario" required>
                    <label>Contraseña:</label>
                    <input type="password" name="reg_pass" required>
                    <button type="submit" name="registrar" class="btn-lila" style="width:100%; margin-top:15px;">Registrarme</button>
                </form>
                <p style="text-align:center; margin-top:20px; font-size:14px;">
                    ¿Ya tienes cuenta? <a href="index.php" style="color:#2563eb; font-weight:bold; text-decoration:none;">Inicia sesión aquí</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>