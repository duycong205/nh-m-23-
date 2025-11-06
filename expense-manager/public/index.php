<?php
require_once __DIR__ . '/../db.php';
require_login();

$userId = $_SESSION['user_id'];

$month = $_GET['month'] ?? date('Y-m');
$start = $month . '-01';
$end = date('Y-m-t', strtotime($start));

$stmt = $pdo->prepare('SELECT e.*, c.name AS category FROM expenses e LEFT JOIN categories c ON e.category_id = c.id WHERE e.user_id = ? AND e.expense_date BETWEEN ? AND ? ORDER BY e.expense_date DESC');
$stmt->execute([$userId, $start, $end]);
$expenses = $stmt->fetchAll();

$totStmt = $pdo->prepare("SELECT
  SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense,
  SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS total_income
  FROM expenses WHERE user_id = ? AND expense_date BETWEEN ? AND ?");
$totStmt->execute([$userId, $start, $end]);
$tot = $totStmt->fetch();

require __DIR__ . '/partials/header.php';
?>
<h2>Dashboard</h2>
<form method="get" class="inline-form">
  <label>Chọn tháng <input type="month" name="month" value="<?php echo htmlspecialchars($month); ?>"></label>
  <button type="submit">Xem</button>
</form>

<div class="grid">
  <div class="card">
    <h3>Tổng thu</h3>
    <p><?php echo number_format($tot['total_income'] ?? 0, 2); ?> VND</p>
  </div>
  <div class="card">
    <h3>Tổng chi</h3>
    <p><?php echo number_format($tot['total_expense'] ?? 0, 2); ?> VND</p>
  </div>
  <div class="card">
    <h3>Số dư</h3>
    <p><?php echo number_format(($tot['total_income'] ?? 0) - ($tot['total_expense'] ?? 0), 2); ?> VND</p>
  </div>
</div>

<h3>Danh sách giao dịch (<?php echo htmlspecialchars($month); ?>)</h3>
<table class="table">
  <thead><tr><th>Ngày</th><th>Loại</th><th>Danh mục</th><th>Số tiền</th><th>Ghi chú</th><th>Hành động</th></tr></thead>
  <tbody>
    <?php foreach ($expenses as $e): ?>
      <tr>
        <td><?php echo htmlspecialchars($e['expense_date']); ?></td>
        <td><?php echo htmlspecialchars($e['type']); ?></td>
        <td><?php echo htmlspecialchars($e['category'] ?? '-'); ?></td>
        <td><?php echo number_format($e['amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($e['note']); ?></td>
        <td>
          <a href="edit_expense.php?id=<?php echo $e['id']; ?>">Sửa</a> |
          <a href="delete_expense.php?id=<?php echo $e['id']; ?>" onclick="return confirm('Xác nhận xóa?')">Xóa</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . '/partials/footer.php'; ?>