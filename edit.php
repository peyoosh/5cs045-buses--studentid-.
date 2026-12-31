<?php
require 'connect.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE products SET name = ?, category = ?, price = ? WHERE id = ?');
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $id]);
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM exam_buses WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) exit('Product not found');
?>
<link rel="stylesheet" href="style.css">
<h1>Edit buses</h1>
<form method="post">
  <input name="bus_name" value="<?= htmlspecialchars($p['bus_name']) ?>" required>
  <input name="seats" value="<?= htmlspecialchars($p['seats'] ?? '') ?>" required>
  <input name="city_name" type="number" step="0.01" min="0" value="<?= htmlspecialchars($p['city_name']) ?>" required>
  <button>Save</button>
</form>
<a href="index.php">Back</a>
