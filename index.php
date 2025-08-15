<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['login_username']);
    $password = $_POST['login_password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['username'] = $usuario['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html><html lang="es">
<head><meta charset="UTF-8"><title>Iniciar Sesión</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="auth-container">
  <h2>Iniciar Sesión</h2>
  <?php if (!empty($error)): ?>
    <div class="error-message"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <label>Usuario:</label>
    <input type="text" name="login_username" required>
    <label>Contraseña:</label>
    <input type="password" name="login_password" required>
    <button type="submit" class="btn-rosa">Entrar</button>
  </form>
  <p>¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
  <p><a href="recuperar.php">¿Olvidaste tu contraseña?</a></p>
</div>
</body></html>
