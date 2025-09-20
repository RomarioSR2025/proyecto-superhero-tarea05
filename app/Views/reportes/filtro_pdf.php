<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Superhéroes de la casa: <?= esc($publisherName) ?></title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; margin: 30px; }
    h2 { text-align: center; font-weight: bold; margin-bottom: 20px; }
    table { border-collapse: collapse; width: 100%; margin: 0 auto; font-size: 1rem; }
    th, td { border: 1px solid green; padding: 8px 12px; text-align: left; }
    th { background-color: #e6ffe6; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Superhéroes de la casa: <?= esc($publisherName) ?></h2>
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
</body>
</html>
