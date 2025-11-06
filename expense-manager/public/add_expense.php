<?php
require_once __DIR__ . '/../db.php';
require_login();
$userId = $_SESSION['user_id'];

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
        $ins = $pdo->prepare('INSERT INTO expenses (user_id, category_id, amount, type, note, expense_date) VALUES (?, ?, ?, ?, ?, ?)');
        $ins->execute([$userId, $category_id, $amount, $type, $note, $date]);
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/partials/header.php';
?>
<h2>Thêm giao dịch</h2>
<?php if ($errors): ?><div class="errors"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>
<form method="post">
  <label>Loại
    <select name="type">
      <option value="expense">Chi</option>
      <option value="income">Thu</option>
    </select>
  </label>
  <label>Danh mục
    <select name="category_id">
      <option value="">--Không--</option>
      <?php foreach ($categories as $c): ?>
      <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Số tiền<br><input name="amount" required></label>
  <label>Ngày giao dịch<br><input type="date" name="expense_date" value="<?php echo date('Y-m-d'); ?>"></label>
  <label>Ghi chú<br><textarea name="note"></textarea></label>
  <button type="submit">Lưu</button>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>