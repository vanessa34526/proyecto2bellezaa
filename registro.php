<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (username, email, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $email, $password]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = "Usuario o correo ya registrado.";
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Registro</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="auth-container">
  <h2>Registrarse</h2>
  <?php if (!empty($error)): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <label>Usuario:</label><input type="text" name="username" required>
    <label>Correo:</label><input type="email" name="email" required>
    <label>Contraseña:</label><input type="password" name="password" required>
    <button type="submit" class="btn-rosa">Registrarse</button>
  </form>
  <p>¿Ya tienes cuenta? <a href="index.php">Iniciar sesión</a></p>
</div>
</body></html>
