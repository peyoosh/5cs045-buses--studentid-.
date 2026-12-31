<?php
require 'connect.php';
$bus = $pdo->query('SELECT * FROM exam_buses')->fetchAll();
?>
<link rel="stylesheet" href="style.css">
<h1>Buses</h1>
<a href="add.php">Add routes</a>
<table>
  <tr><th>bus_id</th><th>bus_name</th><th>seats</th><th>city_id</th></tr>
  <?php foreach ($bus as $b): ?>
  <tr>
    <td><?= htmlspecialchars($b['bus_name']) ?></td>
    <td><?= htmlspecialchars($b['seats'] ?? '') ?></td>
    <td><?= htmlspecialchars($b['city_name']) ?></td>
    <td>
      <a href="edit.php?id=<?= $b['id'] ?>">Edit</a>
      <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= $b['id'] ?>">
        <button>Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>