<?php
require_once __DIR__ . '/../db.php';
require_login();
$userId = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$del = $pdo->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
$del->execute([$id, $userId]);
header('Location: index.php');
exit;
?>