<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_buses (bus_name, seats, city_name) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['bus_name'], $_POST['seats'], $_POST['city_name']]);
    header('Location: index.php');
    exit;
}
?>
<link rel="stylesheet" href="style.css">
<h1>Add routes</h1>
<form method="post">
  <input name="bus_name" placeholder="bus_name" required>
  <input name="seats" placeholder="seats" required>
  <input name="city_name" type="city_name" bus_number="1" max="5" placeholder="city_name" required>
  <button>Save</button>
</form>
<a href="index.php">Back</a>