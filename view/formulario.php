<div class="wrapper">
  <div class="card">
    <?php $editing = isset($usuario); ?>
    <h2><?php echo $editing ? '✏️ Editar Usuario' : '➕ Nuevo Usuario'; ?></h2>
    
    <form method="POST" action="<?= BASE_URL ?>index.php?action=<?= $editing ? 'edit' : 'create' ?>">
      <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?php echo (int)$usuario['id']; ?>">
      <?php endif; ?>

      <label>Nombre:</label>
      <input name="nombre" value="<?php echo $editing ? htmlspecialchars($usuario['nombre']) : ''; ?>" required>

      <button type="submit"><?php echo $editing ? 'Actualizar' : 'Crear'; ?></button>
    </form>

    <a href="<?= BASE_URL ?>index.php?action=index" class="btn-secondary">⬅ Volver al Panel Principal</a>
    </div>
</div>

<style>
  body {
    background: #f7f6f3;
    color: #333;
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
  }

  .wrapper {
    max-width: 500px;
    margin: 60px auto;
    padding: 20px;
  }

  .card {
    background: #ffffff;
    border-radius: 20px;
    padding: 35px;
    border: 1px solid #d9c9a3;
    box-shadow: 0 6px 25px rgba(0,0,0,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.1);
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #bfa063;
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border-bottom: 2px solid #f0e8dc;
    padding-bottom: 12px;
  }

  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
    font-size: 0.95rem;
  }

  input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #d9c9a3;
    border-radius: 12px;
    background: #faf7f0;
    color: #333;
    font-size: 1rem;
    transition: 0.3s ease;
  }

  input:focus {
    border-color: #bfa063;
    outline: none;
    box-shadow: 0 0 10px rgba(191,160,99,0.2);
  }

  button {
    background: #bfa063;
    color: #ffffff;
    border: none;
    padding: 12px 15px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
    font-size: 1rem;
    text-transform: uppercase;
    box-shadow: 0 4px 15px rgba(191,160,99,0.3);
    transition: all 0.3s ease, transform 0.2s ease;
  }

  button:hover {
    background: #a88e5d;
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(168,142,93,0.4);
  }

  .btn.secondary {
    display: inline-block;
    background: #faf7f0;
    color: #bfa063;
    padding: 12px;
    border-radius: 50px;
    margin-top: 15px;
    text-decoration: none;
    text-align: center;
    font-weight: bold;
    width: 100%;
    border: 2px solid #bfa063;
    transition: background 0.3s ease, color 0.3s ease, transform 0.2s ease;
  }

  .btn.secondary:hover {
    background: #bfa063;
    color: #ffffff;
    transform: scale(1.05);
  }
</style>
