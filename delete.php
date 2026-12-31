<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_buses WHERE id = ?');
    $stmt->execute([$_POST['id']]);
}
header('Location: index.php');
exit;