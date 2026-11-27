<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Pokemon</title>
  <style>
    .form-registro-producto {
      box-sizing: border-box;
      font-family: system-ui, -apple-system, sans-serif;
      max-width: 650px;
      margin: 0 auto;
      padding: 1.5rem;
    }
    .form-registro-producto *,
    .form-registro-producto *::before,
    .form-registro-producto *::after {
      box-sizing: inherit;
    }
    .form-registro-producto h2 {
      margin-top: 0;
      margin-bottom: 1.25rem;
    }
    .form-registro-producto .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    .form-registro-producto .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-registro-producto .form-group.full-width {
      grid-column: 1 / -1;
    }
    .form-registro-producto label {
      font-size: 0.875rem;
      font-weight: 600;
      margin-bottom: 0.35rem;
    }
    .form-registro-producto input[type="text"],
    .form-registro-producto input[type="number"],
    .form-registro-producto select {
      padding: 0.5rem 0.65rem;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-size: 0.95rem;
    }
    .form-registro-producto .checkbox-group {
      flex-direction: row;
      align-items: center;
      gap: 0.5rem;
      margin-top: 0.5rem;
    }
    .form-registro-producto .checkbox-group input {
      width: 1.1rem;
      height: 1.1rem;
      margin: 0;
    }
    .form-registro-producto .checkbox-group label {
      margin-bottom: 0;
    }
    .form-registro-producto button[type="submit"] {
      margin-top: 1.25rem;
      padding: 0.65rem 1.25rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
    }
    @media (max-width: 540px) {
      .form-registro-producto .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <?php require "menu.php" ?>

  <form class="form-registro-producto" action="guardar_pokemon.php" method="POST" enctype="multipart/form-data" >
    <h2>Registrar Nuevo Pokemon</h2>

    <div class="form-grid">

      <div class="form-group full-width">
        <label for="imagen">IMAGEN (jpg):</label>
        <input type="file" id="imagen" name="imagen" accept="image/jpeg">
      </div>

      <div class="form-group">
        <label for="sku">SKU</label>
        <input type="text" id="sku" name="sku" maxlength="20" required placeholder="Ej. PKM-SGL-031">
      </div>

      <div class="form-group full-width">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="150" required placeholder="Ej. Pikachu ex (238/191)">
      </div>

      <div class="form-group">
        <label for="expansion">Expansión</label>
        <input type="text" id="expansion" name="expansion" maxlength="100" placeholder="Ej. Chispas Fulgurantes">
      </div>

      <div class="form-group">
        <label for="rareza">Rareza</label>
        <input type="text" id="rareza" name="rareza" maxlength="50" placeholder="Ej. Special Illustration Rare">
      </div>

      <div class="form-group">
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
          <option value="Near Mint" selected>Near Mint</option>
          <option value="Lightly Played">Lightly Played</option>
          <option value="Moderately Played">Moderately Played</option>
          <option value="Graded PSA 10">Graded PSA 10</option>
        </select>
      </div>

      <div class="form-group">
        <label for="idioma">Idioma</label>
        <select id="idioma" name="idioma">
          <option value="Español" selected>Español</option>
          <option value="Inglés">Inglés</option>
          <option value="Japonés">Japonés</option>
        </select>
      </div>

      <div class="form-group">
        <label for="precio">Precio (€)</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0" max="99999999.99" required placeholder="0.00">
      </div>

      <div class="form-group">
        <label for="stock">Stock inicial</label>
        <input type="number" id="stock" name="stock" min="0" step="1" value="0">
      </div>
    </div>

    <button type="submit">Guardar pokemon</button>
  </form>

</body>
</html>
