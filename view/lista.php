<div class="wrapper">
  <div class="panel">
    <h2>Usuarios Registrados</h2>

    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="alert">
        <?= htmlspecialchars($_SESSION['mensaje']); unset($_SESSION['mensaje']); ?>
      </div>
    <?php endif; ?>

    <div class="panel-actions">
      <a href="<?= BASE_URL ?>index.php?action=create" class="btn primary">➕ Nuevo Usuario</a>
      <a href="<?= BASE_URL ?>index.php?action=index" class="btn-secondary">⬅ Volver al Panel Principal</a>
      </div>

    <table class="user-table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['nombre']) ?></td>
          <td>
            <a class="action edit" href="<?= BASE_URL ?>index.php?action=edit&id=<?= (int)$u['id'] ?>">✏️ Editar</a>
            <a class="action delete" href="<?= BASE_URL ?>index.php?action=delete&id=<?= (int)$u['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">🗑 Eliminar</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>

<style>
body {
  background: #fdf9f2;
  font-family: 'Roboto', sans-serif;
  margin: 0;
  padding: 0;
  color: #333;
}

.wrapper {
  max-width: 1000px;
  margin: 50px auto;
  padding: 20px;
}

.panel {
  background: #fff;
  border-radius: 20px;
  padding: 35px;
  border: 1px solid #d9c9a3;
  box-shadow: 0 6px 25px rgba(0,0,0,0.06);
}

h2 {
  font-family: 'Playfair Display', serif;
  color: #bfa063;
  text-align: center;
  margin-bottom: 25px;
  font-size: 2rem;
  text-transform: uppercase;
  border-bottom: 2px solid #f0e8dc;
  padding-bottom: 12px;
}

.alert {
  background: #fff7e6;
  color: #bfa063;
  padding: 12px;
  border-radius: 12px;
  margin-bottom: 20px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(191,160,99,0.2);
}

.panel-actions {
  display: flex;
  justify-content: flex-end;
  gap: 15px;
  margin-bottom: 20px;
}

.btn {
  padding: 10px 18px;
  border-radius: 50px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn.primary {
  background: #bfa063;
  color: #fff;
}

.btn.primary:hover {
  background: #a88e5d;
}

.btn.secondary {
  background: #faf7f0;
  color: #bfa063;
  border: 2px solid #bfa063;
}

.btn.secondary:hover {
  background: #bfa063;
  color: #fff;
}

.user-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

.user-table th, .user-table td {
  padding: 15px;
  text-align: left;
  border-bottom: 1px solid #e0dccc;
}

.user-table th {
  color: #bfa063;
  font-weight: 600;
}

.user-table td {
  color: #555;
}

.user-table tr:hover {
  background: #fff7e6;
}

.action {
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 8px;
  margin-right: 5px;
  font-weight: 500;
  transition: background 0.2s ease;
}

.edit {
  color: #bfa063;
  border: 1px solid #bfa063;
}

.edit:hover {
  background: rgba(191,160,99,0.15);
}

.delete {
  color: #d46a6a;
  border: 1px solid #d46a6a;
}

.delete:hover {
  background: rgba(212,106,106,0.15);
}
</style>
