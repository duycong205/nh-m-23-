<?php
require_once __DIR__ . '/../db.php';
require_login();
$userId = $_SESSION['user_id'];

$action = $_POST['action'] ?? null;
if ($action === 'add') {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $ins = $pdo->prepare('INSERT INTO categories (user_id, name) VALUES (?, ?)');
        $ins->execute([$userId, $name]);
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $del = $pdo->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
    $del->execute([$id, $userId]);
}

$cats = $pdo->prepare('SELECT * FROM categories WHERE user_id = ?');
$cats->execute([$userId]);
$categories = $cats->fetchAll();

require __DIR__ . '/partials/header.php';
?>
<h2>Danh mục</h2>
<form method="post" class="inline-form">
  <input name="name" placeholder="Tên danh mục" required>
  <input type="hidden" name="action" value="add">
  <button type="submit">Thêm</button>
</form>
<ul>
  <?php foreach ($categories as $c): ?>
    <li><?php echo htmlspecialchars($c['name']); ?> <a href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('Xóa danh mục?')">Xóa</a></li>
  <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/partials/footer.php'; ?>