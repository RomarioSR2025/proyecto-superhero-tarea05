<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Filtro por Casa</title>
</head>
<body>
  <?= view('reportes/estilos') ?>

  <h1>Filtrar Superhéroes por Casa</h1>
  <form method="get" action="">
    <div>
      <label for="publisher">Selecciona la casa:</label>
      <select name="publisher" id="publisher" onchange="this.form.submit()">
        <option value="">Todas las casas</option>
        <?php if (isset($publishers) && is_array($publishers)): ?>
          <?php foreach ($publishers as $pub): ?>
            <option value="<?= esc($pub) ?>" <?= (isset($publisherName) && $publisherName == $pub) ? 'selected' : '' ?>><?= esc($pub) ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>
  </form>

  <?php if (isset($rows) && count($rows) > 0 && !empty($publisherName)): ?>
    <h2>Superhéroes de la casa: <?= esc($publisherName) ?></h2>
    <form method="get" action="<?= site_url('reporte/pdfFiltro') ?>" target="_blank" style="margin-bottom:10px;">
      <input type="hidden" name="publisher" value="<?= esc($publisherName) ?>">
      <button type="submit">Exportar a PDF</button>
    </form>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Alias</th>
          <th>Casa</th>
          <th>Bando</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td><?= isset($row['id']) ? esc($row['id']) : 'Sin dato' ?></td>
            <td><?= isset($row['superhero_name']) ? esc($row['superhero_name']) : 'Sin dato' ?></td>
            <td><?= isset($row['full_name']) && $row['full_name'] !== '' ? esc($row['full_name']) : 'Sin alias' ?></td>
            <td><?= isset($row['publisher_name']) ? esc($row['publisher_name']) : 'Sin casa' ?></td>
            <td><?= isset($row['alignment']) ? esc($row['alignment']) : 'Sin bando' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif (!empty($publisherName)): ?>
    <p>No hay superhéroes para esta casa.</p>
  <?php endif; ?>
</body>
</html>