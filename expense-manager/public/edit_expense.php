<?php
require_once __DIR__ . '/../db.php';
require_login();
$userId = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $userId]);
$expense = $stmt->fetch();
if (!$expense) { header('Location: index.php'); exit; }

$cats = $pdo->prepare('SELECT * FROM categories WHERE user_id = ?');
$cats->execute([$userId]);
$categories = $cats->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $type = $_POST['type'] ?? 'expense';
    $category_id = $_POST['category_id'] ?: null;
    $note = trim($_POST['note'] ?? '');
    $date = $_POST['expense_date'] ?? date('Y-m-d');

    if ($amount <= 0) $errors[] = 'Số tiền phải lớn hơn 0.';

    if (empty($errors)) {
        $upd = $pdo->prepare('UPDATE expenses SET category_id = ?, amount = ?, type = ?, note = ?, expense_date = ? WHERE id = ? AND user_id = ?');
        $upd->execute([$category_id, $amount, $type, $note, $date, $id, $userId]);
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/partials/header.php';
?>
<h2>Sửa giao dịch</h2>
<?php if ($errors): ?><div class="errors"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>
<form method="post">
  <label>Loại
    <select name="type">
      <option value="expense" <?php if ($expense['type']=='expense') echo 'selected'; ?>>Chi</option>
      <option value="income" <?php if ($expense['type']=='income') echo 'selected'; ?>>Thu</option>
    </select>
  </label>
  <label>Danh mục
    <select name="category_id">
      <option value="">--Không--</option>
      <?php foreach ($categories as $c): ?>
      <option value="<?php echo $c['id']; ?>" <?php if ($expense['category_id']==$c['id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Số tiền<br><input name="amount" value="<?php echo htmlspecialchars($expense['amount']); ?>" required></label>
  <label>Ngày giao dịch<br><input type="date" name="expense_date" value="<?php echo htmlspecialchars($expense['expense_date']); ?>"></label>
  <label>Ghi chú<br><textarea name="note"><?php echo htmlspecialchars($expense['note']); ?></textarea></label>
  <button type="submit">Lưu</button>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>