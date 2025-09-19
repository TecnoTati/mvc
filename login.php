<?php
require_once __DIR__ . '/model/conexion.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$conexion = Conexion::conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));

    $stmt = mysqli_prepare($conexion, "SELECT id, nombre FROM usuarios WHERE nombre = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $nombre);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($user) {
        $_SESSION['usuario'] = $user['nombre'];
        header('Location: mvc-app/index.php?action=index');
        exit;
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Nexus Control</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
  font-family: 'Orbitron', sans-serif;
  background: linear-gradient(135deg, #f5f5f5, #e6e0d4);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.login-container {
  background: #fff8f0;
  border: 2px solid #d4af37;
  padding: 3rem 2.5rem;
  border-radius: 16px;
  box-shadow: 0 6px 25px rgba(212,175,55,0.3);
  width: 380px;
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-container:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 35px rgba(212,175,55,0.5);
}

.login-container h2 {
  color: #b8860b;
  margin-bottom: 2rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  border-bottom: 2px solid rgba(212,175,55,0.3);
  padding-bottom: 10px;
}

.login-container form {
  display: flex;
  flex-direction: column;
  align-items: stretch;
}

.login-container label {
  margin-bottom: 0.5rem;
  text-align: left;
  color: #8b7500;
  font-weight: 600;
}

.login-container input {
  padding: 0.8rem;
  margin-bottom: 1.5rem;
  border: 1px solid #d4af37;
  border-radius: 8px;
  background: #fff8f0;
  color: #333;
  font-size: 1rem;
  transition: 0.3s ease;
}

.login-container input:focus {
  border-color: #b8860b;
  box-shadow: 0 0 10px rgba(212,175,55,0.4);
  outline: none;
}

.btn {
  background: #d4af37;
  color: #fff;
  padding: 0.9rem;
  border: none;
  border-radius: 50px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  margin-bottom: 1rem;
  transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
}

.btn:hover {
  background: #b8860b;
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(212,175,55,0.5);
}

.btn-secondary {
  background: #fff8f0;
  color: #d4af37;
  border: 2px solid #d4af37;
  border-radius: 50px;
  padding: 0.8rem;
  text-decoration: none;
  font-weight: 600;
  margin-bottom: 0.8rem;
  display: block;
  transition: all 0.3s ease;
}

.btn-secondary:hover {
  background: #d4af37;
  color: #fff;
  transform: scale(1.05);
  box-shadow: 0 6px 20px rgba(212,175,55,0.5);
}

.error {
  color: #ff4c4c;
  margin-bottom: 1rem;
  font-weight: bold;
}
</style>
</head>
<body>
  <div class="login-container">
    <h2>Iniciar sesión</h2>

    <?php if (!empty($error)) : ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php" aria-label="Formulario de login">
      <label for="nombre">Nombre</label>
      <input id="nombre" name="nombre" placeholder="Ingrese su nombre" required>

      <button type="submit" class="btn">Entrar</button>
    </form>

    <a href="<?= BASE_URL ?>index.php?action=create" class="btn-secondary">Registrarse</a>
    <a href="<?= BASE_URL ?>index.php?action=index" class="btn-secondary">⬅ Volver al Panel Principal</a>
  </div>
</body>
</html>
