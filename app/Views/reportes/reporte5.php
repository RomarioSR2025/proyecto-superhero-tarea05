<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte 5 - Superhéroes por Publisher</title>
  <?php if (!empty($isPdf)): ?>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; margin:0; padding:0; }
    h1 { text-align:center; font-size:18px; margin-bottom:10px; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { border:1px solid #000; padding:5px; text-align:left; vertical-align:top; }
    th { background-color:#f0f0f0; }
    .no-results { text-align:center; font-style:italic; margin-top:10px; }
  </style>
  <?php else: ?>
    <?= $estilos ?? '' ?>
  <?php endif; ?>
</head>
<body>
  <h1>Superhéroes del Publisher <?= esc($publisher) ?></h1>

  <?php if (empty($isPdf)): ?>
    <div style="text-align:center; margin-bottom:15px;">
      <form method="get" action="<?= site_url('reportes/r5') ?>" style="display:inline;">
        <input type="text" name="nombre" placeholder="Nombre del superhéroe" value="<?= esc($publisher) ?>">
        <button type="submit">Filtrar</button>
      </form>

      <?php if (!empty($resultados)): ?>
        <form method="get" action="<?= site_url('reportes/r5/pdf') ?>" target="_blank" style="display:inline; margin-left:5px;">
          <input type="hidden" name="nombre" value="<?= esc($publisher) ?>">
          <button type="submit">Exportar a PDF</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($resultados)): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Nombre real</th>
          <th>Alineación</th>
          <th>Habilidades / Poderes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($resultados as $super): ?>
          <tr>
            <td><?= $super['id'] ?></td>
            <td><?= esc($super['superhero_name']) ?></td>
            <td><?= esc($super['full_name']) ?></td>
            <td><?= esc($super['alignment']) ?></td>
            <td>
              <?php if (!empty($super['attributes'])): ?>
                <?php foreach ($super['attributes'] as $name => $value): ?>
                  <strong><?= esc($name) ?>:</strong> <?= esc($value) ?><br>
                <?php endforeach; ?>
              <?php else: ?>
                Sin poderes
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif(!empty($publisher)): ?>
    <p class="no-results">No se encontraron superhéroes con ese nombre.</p>
  <?php endif; ?>
</body>
</html>
